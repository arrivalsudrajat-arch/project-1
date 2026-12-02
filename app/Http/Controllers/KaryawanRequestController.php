<?php

namespace App\Http\Controllers;

use App\Models\CrewSchedule;
use App\Models\ScheduleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KaryawanRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $requests = ScheduleRequest::query()
            ->with(['targetUser', 'reviewer'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $coworkers = User::query()
            ->where('role', User::ROLE_KARYAWAN)
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->orderBy('name')
            ->get();

        return view('karyawan.requests', [
            'requests' => $requests,
            'coworkers' => $coworkers,
        ]);
    }

    public function storeShiftSwap(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'target_shift' => ['required', Rule::in([1, 2])],
            'target_user_id' => ['nullable', 'exists:users,id'],
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'start_date.required' => 'Tanggal tukar shift wajib diisi.',
            'target_shift.required' => 'Pilih shift tujuan.',
            'reason.required' => 'Alasan tukar shift wajib diisi.',
        ]);

        $schedule = CrewSchedule::query()
            ->where('user_id', $user->id)
            ->where('schedule_date', $validated['start_date'])
            ->first();

        if (! $schedule || $schedule->status !== CrewSchedule::STATUS_ON) {
            return back()->withInput()->withErrors([
                'start_date' => 'Anda tidak berstatus ON pada tanggal tersebut sehingga tidak dapat mengajukan tukar shift.',
            ]);
        }

        $targetShift = (int) $validated['target_shift'];
        if ((int) $schedule->shift_number === $targetShift) {
            return back()->withInput()->withErrors([
                'target_shift' => 'Shift tujuan tidak boleh sama dengan shift Anda saat ini pada tanggal tersebut.',
            ]);
        }

        if (! empty($validated['target_user_id'])) {
            $coworkerSchedule = CrewSchedule::query()
                ->where('user_id', $validated['target_user_id'])
                ->where('schedule_date', $validated['start_date'])
                ->first();

            if (! $coworkerSchedule || $coworkerSchedule->status !== CrewSchedule::STATUS_ON || (int) $coworkerSchedule->shift_number !== $targetShift) {
                return back()->withInput()->withErrors([
                    'target_user_id' => 'Rekan tukar shift yang dipilih tidak bertugas ON pada shift tujuan di tanggal tersebut.',
                ]);
            }
        }

        ScheduleRequest::create([
            'user_id' => $user->id,
            'request_type' => ScheduleRequest::TYPE_SHIFT_SWAP,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['start_date'],
            'current_shift' => $schedule->shift_number,
            'target_shift' => $targetShift,
            'target_user_id' => $validated['target_user_id'] ?? null,
            'reason' => $validated['reason'],
            'status' => ScheduleRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->route('karyawan.requests.index')
            ->with('status', 'Pengajuan tukar shift berhasil dikirim dan menunggu persetujuan Admin.');
    }

    public function storeLeave(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'leave_category' => ['required', Rule::in(['Cuti Tahunan', 'Izin Khusus', 'Sakit'])],
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'start_date.required' => 'Tanggal mulai cuti wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'reason.required' => 'Alasan cuti/izin wajib diisi.',
        ]);

        ScheduleRequest::create([
            'user_id' => $user->id,
            'request_type' => ScheduleRequest::TYPE_LEAVE,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'leave_category' => $validated['leave_category'],
            'reason' => $validated['reason'],
            'status' => ScheduleRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->route('karyawan.requests.index')
            ->with('status', 'Pengajuan cuti/izin berhasil dikirim dan menunggu persetujuan Admin.');
    }
}
