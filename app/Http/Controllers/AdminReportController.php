<?php

namespace App\Http\Controllers;

use App\Models\CrewSchedule;
use App\Models\User;
use App\Services\RotationScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function __construct(
        private readonly RotationScheduleService $rotationService
    ) {}

    public function index(Request $request): View
    {
        $year = max(2024, min(2030, (int) $request->integer('year', (int) now()->year)));
        $month = $request->filled('month') ? max(1, min(12, (int) $request->integer('month'))) : null;
        $userId = $request->filled('user_id') ? (int) $request->integer('user_id') : null;

        $employees = User::query()
            ->where('role', User::ROLE_KARYAWAN)
            ->orderBy('employee_code')
            ->orderBy('name')
            ->get();

        $previewRows = $this->querySchedules($year, $month, $userId)
            ->limit(60)
            ->get();

        $yearlySummaries = $this->rotationService->getAllEmployeesYearlySummary($year);

        return view('admin.reports.index', [
            'year' => $year,
            'month' => $month,
            'userId' => $userId,
            'employees' => $employees,
            'previewRows' => $previewRows,
            'yearlySummaries' => $yearlySummaries,
        ]);
    }

    public function exportDailyCsv(Request $request): StreamedResponse
    {
        $year = max(2024, min(2030, (int) $request->integer('year', (int) now()->year)));
        $month = $request->filled('month') ? max(1, min(12, (int) $request->integer('month'))) : null;
        $userId = $request->filled('user_id') ? (int) $request->integer('user_id') : null;

        // If employee exports their own schedule via karyawan route, restrict to their ID
        if ($request->routeIs('karyawan.reports.export-csv')) {
            $userId = $request->user()->id;
        }

        $filename = sprintf(
            'laporan-jadwal-crew-%d%s.csv',
            $year,
            $month ? sprintf('-bulan-%02d', $month) : ''
        );

        $rows = $this->querySchedules($year, $month, $userId)->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Karyawan',
                'Nama Karyawan',
                'Grup Rotasi',
                'Tanggal',
                'Status',
                'Shift',
                'Jam Kerja (12 Jam)',
                'Minggu Siklus',
                'Catatan',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->user?->employee_code ?? '-',
                    $row->user?->name ?? '-',
                    $row->user?->crew_group ?? '-',
                    $row->schedule_date->toDateString(),
                    $row->status,
                    $row->shift_number ? "Shift {$row->shift_number}" : '-',
                    $row->shift_number ? RotationScheduleService::shiftHours($row->shift_number) : '-',
                    $row->cycle_week ? "Minggu {$row->cycle_week}" : '-',
                    $row->notes ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportSummaryCsv(Request $request): StreamedResponse
    {
        $year = max(2024, min(2030, (int) $request->integer('year', (int) now()->year)));
        $summaries = $this->rotationService->getAllEmployeesYearlySummary($year);
        $filename = "rekap-persentase-on-off-{$year}.csv";

        return response()->streamDownload(function () use ($summaries, $year) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Tahun',
                'Kode Karyawan',
                'Nama Karyawan',
                'Jabatan',
                'Grup Rotasi',
                'Shift Utama',
                'Jam Kerja',
                'Tanggal Start ON',
                'Status Akun',
                'Total Hari ON',
                'Total Hari OFF',
                'Total Hari Terjadwal',
                'Persentase ON (%)',
                'Persentase OFF (%)',
            ]);

            foreach ($summaries as $item) {
                /** @var User $emp */
                $emp = $item['user'];
                fputcsv($handle, [
                    $year,
                    $emp->employee_code ?? '-',
                    $emp->name,
                    $emp->position ?? '-',
                    $emp->crew_group ?? '-',
                    $emp->shift_code === 'shift_2' ? 'Shift 2' : 'Shift 1',
                    RotationScheduleService::shiftHours($emp->shift_code),
                    $emp->rotation_start_date?->toDateString() ?? '-',
                    $emp->is_active ? 'Aktif' : 'Nonaktif',
                    $item['on_days'],
                    $item['off_days'],
                    $item['total_days'],
                    $item['on_percent'],
                    $item['off_percent'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printReport(Request $request): View
    {
        $year = max(2024, min(2030, (int) $request->integer('year', (int) now()->year)));
        $month = $request->filled('month') ? max(1, min(12, (int) $request->integer('month'))) : null;
        $userId = $request->filled('user_id') ? (int) $request->integer('user_id') : null;

        $summaries = $this->rotationService->getAllEmployeesYearlySummary($year);
        $schedules = $this->querySchedules($year, $month, $userId)->limit(250)->get();

        return view('admin.reports.print', [
            'year' => $year,
            'month' => $month,
            'summaries' => $summaries,
            'schedules' => $schedules,
        ]);
    }

    private function querySchedules(int $year, ?int $month, ?int $userId)
    {
        $start = $month
            ? Carbon::create($year, $month, 1)->startOfMonth()->toDateString()
            : Carbon::create($year, 1, 1)->toDateString();

        $end = $month
            ? Carbon::create($year, $month, 1)->endOfMonth()->toDateString()
            : Carbon::create($year, 12, 31)->toDateString();

        return CrewSchedule::query()
            ->with('user')
            ->whereBetween('schedule_date', [$start, $end])
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
            ->orderBy('schedule_date')
            ->orderBy('user_id');
    }
}
