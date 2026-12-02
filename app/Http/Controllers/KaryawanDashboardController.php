<?php

namespace App\Http\Controllers;

use App\Services\RotationScheduleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KaryawanDashboardController extends Controller
{
    public function __construct(
        private readonly RotationScheduleService $rotationService
    ) {}

    public function index(Request $request): View
    {
        $year = (int) $request->integer('year', (int) now()->year);
        $user = $request->user();

        $mySummary = $this->rotationService->getYearlySummaryForUser($user, $year);
        $myMonthlyBreakdown = $this->rotationService->getMonthlyBreakdown($year, $user->id);
        $allEmployees = $this->rotationService->getAllEmployeesYearlySummary($year);

        return view('karyawan.dashboard', [
            'year' => $year,
            'mySummary' => $mySummary,
            'myMonthlyBreakdown' => $myMonthlyBreakdown,
            'allEmployees' => $allEmployees,
        ]);
    }
}
