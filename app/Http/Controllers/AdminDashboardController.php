<?php

namespace App\Http\Controllers;

use App\Services\RotationScheduleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly RotationScheduleService $rotationService
    ) {}

    public function index(Request $request): View
    {
        $year = (int) $request->integer('year', (int) now()->year);
        $search = $request->string('search')->toString() ?: null;
        $shift = $request->string('shift')->toString() ?: null;

        $employees = $this->rotationService->getAllEmployeesYearlySummary($year, $search, $shift);
        $monthlyBreakdown = $this->rotationService->getMonthlyBreakdown($year);

        return view('admin.dashboard', [
            'year' => $year,
            'search' => $search,
            'shift' => $shift,
            'employees' => $employees,
            'monthlyBreakdown' => $monthlyBreakdown,
        ]);
    }
}
