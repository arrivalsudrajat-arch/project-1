<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RotationScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $allEmployees = ($search || $shift)
            ? $this->rotationService->getAllEmployeesYearlySummary($year)
            : $employees;

        $totalCrew = $allEmployees->count();
        $onToday = $allEmployees->where('today_status', 'ON')->count();
        $offToday = $allEmployees->where('today_status', 'OFF')->count();
        $shift1Today = $allEmployees->where('today_status', 'ON')->where('today_shift', 1)->count();
        $shift2Today = $allEmployees->where('today_status', 'ON')->where('today_shift', 2)->count();

        $avgOnPercent = $totalCrew > 0 ? round($allEmployees->avg('on_percent'), 1) : 0.0;
        $avgOffPercent = $totalCrew > 0 ? round($allEmployees->avg('off_percent'), 1) : 0.0;

        return view('admin.dashboard', [
            'year' => $year,
            'search' => $search,
            'shift' => $shift,
            'employees' => $employees,
            'monthlyBreakdown' => $monthlyBreakdown,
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
            ->with('status', "Jadwal rotasi 4W ON / 2W OFF tahun {$year} berhasil digenerate untuk {$count} karyawan.");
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
}
