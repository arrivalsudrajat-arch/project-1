<?php

namespace App\Http\Controllers;

use App\Exceptions\ShiftQuotaExceededException;
use App\Models\CrewSchedule;
use App\Models\ScheduleRequest;
use App\Services\RotationScheduleService;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminRequestController extends Controller
{
    public function __construct(
        private readonly RotationScheduleService $rotationService
    ) {}

    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->trim()->toString() ?: null;
        $typeFilter = $request->string('type')->trim()->toString() ?: null;

        $requests = ScheduleRequest::query()
            ->with(['user', 'targetUser', 'reviewer'])
            ->when($statusFilter && in_array($statusFilter, ['pending', 'approved', 'rejected'], true), fn ($q) => $q->where('status', $statusFilter))
            ->when($typeFilter && in_array($typeFilter, ['shift_swap', 'leave'], true), fn ($q) => $q->where('request_type', $typeFilter))
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        $counts = [
            'pending' => ScheduleRequest::where('status', ScheduleRequest::STATUS_PENDING)->count(),
            'approved' => ScheduleRequest::where('status', ScheduleRequest::STATUS_APPROVED)->count(),
            'rejected' => ScheduleRequest::where('status', ScheduleRequest::STATUS_REJECTED)->count(),
        ];

        return view('admin.requests.index', [
            'requests' => $requests,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
            'typeFilter' => $typeFilter,
        ]);
    }

    public function approve(Request $request, ScheduleRequest $scheduleRequest): RedirectResponse
    {
        if (! $scheduleRequest->isPending()) {
            return back()->withErrors(['status' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($request, $scheduleRequest, $validated) {
                if ($scheduleRequest->request_type === ScheduleRequest::TYPE_LEAVE) {
                    $this->applyApprovedLeave($scheduleRequest);
                } else {
                    $this->applyApprovedShiftSwap($scheduleRequest);
                }

                $scheduleRequest->update([
                    'status' => ScheduleRequest::STATUS_APPROVED,
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                    'admin_notes' => $validated['admin_notes'] ?? 'Disetujui oleh Admin.',
                ]);
            });
        } catch (ShiftQuotaExceededException $e) {
            return back()->withErrors(['status' => 'Gagal menyetujui tukar shift: ' . $e->getMessage()]);
        }

        return back()->with('status', "Pengajuan {$scheduleRequest->typeLabel()} dari {$scheduleRequest->user->name} berhasil DISETUJUI dan jadwal telah diperbarui.");
    }

    public function reject(Request $request, ScheduleRequest $scheduleRequest): RedirectResponse
    {
        if (! $scheduleRequest->isPending()) {
            return back()->withErrors(['status' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:255'],
        ]);

        $scheduleRequest->update([
            'status' => ScheduleRequest::STATUS_REJECTED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_notes' => $validated['admin_notes'] ?? 'Ditolak oleh Admin.',
        ]);

        return back()->with('status', "Pengajuan {$scheduleRequest->typeLabel()} dari {$scheduleRequest->user->name} telah DITOLAK.");
    }

    private function applyApprovedLeave(ScheduleRequest $scheduleRequest): void
    {
        $period = CarbonPeriod::create($scheduleRequest->start_date, $scheduleRequest->end_date);
        $note = "Cuti Disetujui ({$scheduleRequest->leave_category}): {$scheduleRequest->reason}";

        foreach ($period as $date) {
            CrewSchedule::updateOrCreate(
                [
                    'user_id' => $scheduleRequest->user_id,
                    'schedule_date' => $date->toDateString(),
                ],
                [
                    'status' => CrewSchedule::STATUS_OFF,
                    'shift_number' => null,
                    'notes' => mb_substr($note, 0, 255),
                ]
            );
        }
    }

    private function applyApprovedShiftSwap(ScheduleRequest $scheduleRequest): void
    {
        $date = $scheduleRequest->start_date->toDateString();
        $targetShift = (int) $scheduleRequest->target_shift;
        $currentShift = (int) $scheduleRequest->current_shift;

        if ($scheduleRequest->target_user_id) {
            // 1-on-1 swap keeps shift quota unchanged
            CrewSchedule::updateOrCreate(
                ['user_id' => $scheduleRequest->user_id, 'schedule_date' => $date],
                [
                    'status' => CrewSchedule::STATUS_ON,
                    'shift_number' => $targetShift,
                    'notes' => "Tukar Shift Disetujui (ke Shift {$targetShift})",
                ]
            );

            CrewSchedule::updateOrCreate(
                ['user_id' => $scheduleRequest->target_user_id, 'schedule_date' => $date],
                [
                    'status' => CrewSchedule::STATUS_ON,
                    'shift_number' => $currentShift,
                    'notes' => "Tukar Shift Disetujui (ke Shift {$currentShift})",
                ]
            );

            return;
        }

        // Solo shift change must pass 3-crew/shift quota validation
        $this->rotationService->validateSingleDateQuota($date, $targetShift, $scheduleRequest->user_id);

        CrewSchedule::updateOrCreate(
            ['user_id' => $scheduleRequest->user_id, 'schedule_date' => $date],
            [
                'status' => CrewSchedule::STATUS_ON,
                'shift_number' => $targetShift,
                'notes' => "Pindah Shift Disetujui (Shift {$targetShift} • " . RotationScheduleService::shiftHours($targetShift) . ')',
            ]
        );
    }
}
