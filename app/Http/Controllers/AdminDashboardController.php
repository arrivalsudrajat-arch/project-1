<?php

namespace App\Http\Controllers;

use App\Exceptions\ShiftQuotaExceededException;
use App\Models\CrewSchedule;
use App\Models\User;
use App\Services\RotationScheduleService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly RotationScheduleService $rotationService
    ) {}

    public function index(Request $request): View
    {
        $year = max(2024, min(2030, (int) $request->integer('year', (int) now()->year)));
        $search = $request->string('search')->trim()->toString() ?: null;
        $shift = $request->string('shift')->trim()->toString() ?: null;

        $employees = $this->rotationService->getAllEmployeesYearlySummary($year, $search, $shift);
        $monthlyBreakdown = $this->rotationService->getMonthlyBreakdown($year);
        $todayCoverage = $this->rotationService->getDailyShiftCoverage(now()->toDateString());

        $allEmployees = ($search || $shift)
            ? $this->rotationService->getAllEmployeesYearlySummary($year)
            : $employees;

        $totalCrew = $allEmployees->count();
        $onToday = $allEmployees->where('today_status', 'ON')->count();
        $offToday = $allEmployees->where('today_status', 'OFF')->count();
        $shift1Today = $todayCoverage['shift_1_count'];
        $shift2Today = $todayCoverage['shift_2_count'];

        $avgOnPercent = $totalCrew > 0 ? round($allEmployees->avg('on_percent'), 1) : 0.0;
        $avgOffPercent = $totalCrew > 0 ? round($allEmployees->avg('off_percent'), 1) : 0.0;

        return view('admin.dashboard', [
            'year' => $year,
            'search' => $search,
            'shift' => $shift,
            'employees' => $employees,
            'monthlyBreakdown' => $monthlyBreakdown,
            'todayCoverage' => $todayCoverage,
            'kpis' => [
                'total_crew' => $totalCrew,
                'on_today' => $onToday,
                'off_today' => $offToday,
                'shift1_today' => $shift1Today,
                'shift2_today' => $shift2Today,
                'avg_on_percent' => $avgOnPercent,
                'avg_off_percent' => $avgOffPercent,
            ],
        ]);
    }

    public function generateYear(Request $request): RedirectResponse
    {
        $year = max(2024, min(2030, (int) $request->integer('year', (int) now()->year)));
        $count = $this->rotationService->generateYearScheduleForAllCrew($year);

        return redirect()
            ->route('admin.dashboard', ['year' => $year])
            ->with('status', "Jadwal rotasi 4W ON / 2W OFF tahun {$year} berhasil digenerate untuk {$count} karyawan aktif.");
    }

    public function showEmployeeSchedule(Request $request, User $user): View
    {
        $year = max(2024, min(2030, (int) $request->integer('year', (int) now()->year)));
        $summary = $this->rotationService->getYearlySummaryForUser($user, $year);
        $monthlyBreakdown = $this->rotationService->getMonthlyBreakdown($year, $user->id);
        $calendar = $this->rotationService->getEmployeeMonthlyCalendar($user, $year);

        return view('admin.employee-schedule', [
            'year' => $year,
            'employee' => $user,
            'summary' => $summary,
            'monthlyBreakdown' => $monthlyBreakdown,
            'calendar' => $calendar,
        ]);
    }

    public function updateEmployeeStartDate(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'rotation_start_date' => ['required', 'date'],
            'shift_code' => ['required', Rule::in(['shift_1', 'shift_2'])],
            'year' => ['nullable', 'integer', 'min:2024', 'max:2030'],
        ]);

        $year = (int) ($validated['year'] ?? Carbon::parse($validated['rotation_start_date'])->year);

        try {
            if ($user->isKaryawan() && $user->is_active) {
                $this->rotationService->validateYearQuotaForProposedSchedule(
                    $year,
                    $validated['shift_code'],
                    $validated['rotation_start_date'],
                    $user->id
                );
            }

            $user->update([
                'rotation_start_date' => $validated['rotation_start_date'],
                'shift_code' => $validated['shift_code'],
            ]);

            if ($user->isKaryawan()) {
                $this->rotationService->generateYearScheduleForUser($user, $year, false);
            }
        } catch (ShiftQuotaExceededException $e) {
            return back()->withInput()->withErrors(['rotation_start_date' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.employees.schedule', ['user' => $user->id, 'year' => $year])
            ->with('status', "Tanggal Start ON ({$validated['rotation_start_date']}) & shift {$user->name} berhasil diperbarui.");
    }

    public function updateScheduleDay(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'schedule_date' => ['required', 'date'],
            'status' => ['required', Rule::in([CrewSchedule::STATUS_ON, CrewSchedule::STATUS_OFF])],
            'shift_number' => ['nullable', Rule::in([1, 2])],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $date = Carbon::parse($validated['schedule_date'])->toDateString();
        $year = Carbon::parse($date)->year;
        $status = $validated['status'];
        $shiftNumber = $status === CrewSchedule::STATUS_ON
            ? (int) ($validated['shift_number'] ?? ($user->shift_code === 'shift_2' ? 2 : 1))
            : null;

        try {
            if ($status === CrewSchedule::STATUS_ON && $user->is_active && $user->isKaryawan()) {
                $this->rotationService->validateSingleDateQuota($date, $shiftNumber, $user->id);
            }

            CrewSchedule::updateOrCreate(
                ['user_id' => $user->id, 'schedule_date' => $date],
                [
                    'status' => $status,
                    'shift_number' => $shiftNumber,
                    'notes' => $validated['notes'] ?: ($status === CrewSchedule::STATUS_ON
                        ? "Manual Admin: ON Shift {$shiftNumber} (" . RotationScheduleService::shiftHours($shiftNumber) . ')'
                        : 'Manual Admin: OFF'),
                ]
            );
        } catch (ShiftQuotaExceededException $e) {
            return back()->withInput()->withErrors(['schedule_date' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.employees.schedule', ['user' => $user->id, 'year' => $year])
            ->with('status', "Jadwal tanggal {$date} untuk {$user->name} berhasil diperbarui.");
    }
}
