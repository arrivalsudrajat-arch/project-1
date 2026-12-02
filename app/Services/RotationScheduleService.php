<?php

namespace App\Services;

use App\Exceptions\ShiftQuotaExceededException;
use App\Models\CrewSchedule;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RotationScheduleService
{
    public const ON_DAYS = 28; // 4 weeks ON

    public const OFF_DAYS = 14; // 2 weeks OFF

    public const CYCLE_DAYS = 42; // 6 weeks total cycle

    public const SHIFTS_PER_DAY = 2;

    public const CREW_PER_SHIFT = 3;

    public const SHIFT_1_HOURS = '06:00 - 18:00';

    public const SHIFT_2_HOURS = '18:00 - 06:00';

    public static function shiftLabel(string|int|null $shift): string
    {
        return match ($shift) {
            1, '1', 'shift_1' => 'Shift 1 (' . self::SHIFT_1_HOURS . ')',
            2, '2', 'shift_2' => 'Shift 2 (' . self::SHIFT_2_HOURS . ')',
            default => 'Non-Shift',
        };
    }

    public static function shiftHours(string|int|null $shift): string
    {
        return match ($shift) {
            1, '1', 'shift_1' => self::SHIFT_1_HOURS,
            2, '2', 'shift_2' => self::SHIFT_2_HOURS,
            default => '-',
        };
    }

    /**
     * Build 1-year schedule rows for a user without persisting.
     *
     * @return array<int, array<string, mixed>>
     */
    public function buildYearScheduleRows(User $user, int $year): array
    {
        $anchorDate = $user->rotation_start_date
            ? Carbon::parse($user->rotation_start_date)->startOfDay()
            : Carbon::create($year, 1, 1)->startOfDay();

        $shiftNumber = $user->shift_code === 'shift_2' ? 2 : 1;
        $startOfYear = Carbon::create($year, 1, 1)->startOfDay();
        $endOfYear = Carbon::create($year, 12, 31)->startOfDay();
        $now = now();

        $rows = [];
        foreach (CarbonPeriod::create($startOfYear, $endOfYear) as $date) {
            $diffDays = $anchorDate->diffInDays($date, false);
            $cycleDay = (($diffDays % self::CYCLE_DAYS) + self::CYCLE_DAYS) % self::CYCLE_DAYS;
            $isOn = $cycleDay < self::ON_DAYS;
            $cycleWeek = (int) floor($cycleDay / 7) + 1;

            $rows[] = [
                'user_id' => $user->id,
                'schedule_date' => $date->toDateString(),
                'status' => $isOn ? CrewSchedule::STATUS_ON : CrewSchedule::STATUS_OFF,
                'shift_number' => $isOn ? $shiftNumber : null,
                'cycle_week' => $cycleWeek,
                'notes' => $isOn
                    ? "Week {$cycleWeek} ON (Shift {$shiftNumber} • " . self::shiftHours($shiftNumber) . ')'
                    : "Week {$cycleWeek} OFF (Rest)",
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    /**
     * Validate that a proposed 1-year schedule does not exceed 3 active crew per shift per day.
     *
     * @throws ShiftQuotaExceededException
     */
    public function validateYearQuotaForProposedSchedule(
        int $year,
        string $shiftCode,
        string $rotationStartDate,
        ?int $excludeUserId = null
    ): void {
        $shiftNumber = $shiftCode === 'shift_2' ? 2 : 1;
        $anchorDate = Carbon::parse($rotationStartDate)->startOfDay();
        $startOfYear = Carbon::create($year, 1, 1)->startOfDay();
        $endOfYear = Carbon::create($year, 12, 31)->startOfDay();

        $existingCounts = CrewSchedule::query()
            ->whereBetween('schedule_date', [$startOfYear->toDateString(), $endOfYear->toDateString()])
            ->where('status', CrewSchedule::STATUS_ON)
            ->where('shift_number', $shiftNumber)
            ->when($excludeUserId !== null, fn ($q) => $q->where('user_id', '!=', $excludeUserId))
            ->whereHas('user', fn ($q) => $q->where('is_active', true)->where('role', User::ROLE_KARYAWAN))
            ->groupBy('schedule_date')
            ->selectRaw('schedule_date, COUNT(*) as total')
            ->pluck('total', 'schedule_date');

        $conflicts = [];
        foreach (CarbonPeriod::create($startOfYear, $endOfYear) as $date) {
            $diffDays = $anchorDate->diffInDays($date, false);
            $cycleDay = (($diffDays % self::CYCLE_DAYS) + self::CYCLE_DAYS) % self::CYCLE_DAYS;
            if ($cycleDay >= self::ON_DAYS) {
                continue;
            }

            $dateStr = $date->toDateString();
            $currentCount = (int) ($existingCounts[$dateStr] ?? 0);
            if ($currentCount >= self::CREW_PER_SHIFT) {
                $conflicts[] = "{$dateStr} ({$currentCount}/" . self::CREW_PER_SHIFT . ' terisi)';
                if (count($conflicts) >= 5) {
                    break;
                }
            }
        }

        if ($conflicts !== []) {
            $shiftText = self::shiftLabel($shiftNumber);
            $preview = implode(', ', $conflicts);
            throw new ShiftQuotaExceededException(
                "Kuota {$shiftText} maksimal " . self::CREW_PER_SHIFT . " orang/shift sudah penuh pada tanggal: {$preview}. Silakan pilih shift lain atau ubah tanggal Start ON.",
                $conflicts
            );
        }
    }

    /**
     * Validate single-date shift quota (max 3 active crew per shift).
     *
     * @throws ShiftQuotaExceededException
     */
    public function validateSingleDateQuota(string $date, int $shiftNumber, ?int $excludeUserId = null): void
    {
        $currentCount = CrewSchedule::query()
            ->where('schedule_date', $date)
            ->where('status', CrewSchedule::STATUS_ON)
            ->where('shift_number', $shiftNumber)
            ->when($excludeUserId !== null, fn ($q) => $q->where('user_id', '!=', $excludeUserId))
            ->whereHas('user', fn ($q) => $q->where('is_active', true)->where('role', User::ROLE_KARYAWAN))
            ->count();

        if ($currentCount >= self::CREW_PER_SHIFT) {
            $shiftText = self::shiftLabel($shiftNumber);
            throw new ShiftQuotaExceededException(
                "Kuota {$shiftText} pada tanggal {$date} sudah penuh ({$currentCount}/" . self::CREW_PER_SHIFT . ' orang).',
                ["{$date} ({$currentCount}/" . self::CREW_PER_SHIFT . ')']
            );
        }
    }

    /**
     * Generate 1 year of 4-week ON / 2-week OFF schedule records for a user.
     *
     * @throws ShiftQuotaExceededException
     */
    public function generateYearScheduleForUser(User $user, int $year, bool $enforceQuota = false): void
    {
        if ($enforceQuota && $user->is_active && $user->isKaryawan()) {
            $this->validateYearQuotaForProposedSchedule(
                $year,
                $user->shift_code ?? 'shift_1',
                $user->rotation_start_date?->toDateString() ?? Carbon::create($year, 1, 1)->toDateString(),
                $user->id
            );
        }

        $rows = $this->buildYearScheduleRows($user, $year);

        DB::transaction(function () use ($rows) {
            foreach (array_chunk($rows, 150) as $chunk) {
                CrewSchedule::upsert(
                    $chunk,
                    ['user_id', 'schedule_date'],
                    ['status', 'shift_number', 'cycle_week', 'notes', 'updated_at']
                );
            }
        });
    }

    /**
     * Get shift quota coverage for a specific date.
     *
     * @return array<string, mixed>
     */
    public function getDailyShiftCoverage(string $date): array
    {
        $records = CrewSchedule::query()
            ->with('user')
            ->where('schedule_date', $date)
            ->whereHas('user', fn ($q) => $q->where('is_active', true)->where('role', User::ROLE_KARYAWAN))
            ->get();

        $shift1 = $records->where('status', CrewSchedule::STATUS_ON)->where('shift_number', 1)->values();
        $shift2 = $records->where('status', CrewSchedule::STATUS_ON)->where('shift_number', 2)->values();
        $off = $records->where('status', CrewSchedule::STATUS_OFF)->values();

        return [
            'date' => $date,
            'max_per_shift' => self::CREW_PER_SHIFT,
            'shift_1_count' => $shift1->count(),
            'shift_2_count' => $shift2->count(),
            'off_count' => $off->count(),
            'shift_1_crew' => $shift1,
            'shift_2_crew' => $shift2,
            'off_crew' => $off,
        ];
    }

    /**
     * Calculate 1-year ON and OFF counts & percentages for a single employee.
     *
     * @return array<string, mixed>
     */
    public function getYearlySummaryForUser(User $user, int $year): array
    {
        $start = Carbon::create($year, 1, 1)->toDateString();
        $end = Carbon::create($year, 12, 31)->toDateString();

        $counts = CrewSchedule::query()
            ->where('user_id', $user->id)
            ->whereBetween('schedule_date', [$start, $end])
            ->selectRaw("
                SUM(CASE WHEN status = 'ON' THEN 1 ELSE 0 END) as on_days,
                SUM(CASE WHEN status = 'OFF' THEN 1 ELSE 0 END) as off_days,
                COUNT(*) as total_days
            ")
            ->first();

        $onDays = (int) ($counts->on_days ?? 0);
        $offDays = (int) ($counts->off_days ?? 0);
        $totalDays = (int) ($counts->total_days ?? 0);

        $onPercent = $totalDays > 0 ? round(($onDays / $totalDays) * 100, 1) : 0.0;
        $offPercent = $totalDays > 0 ? round(($offDays / $totalDays) * 100, 1) : 0.0;

        $todaySchedule = CrewSchedule::query()
            ->where('user_id', $user->id)
            ->where('schedule_date', now()->toDateString())
            ->first();

        return [
            'user' => $user,
            'year' => $year,
            'on_days' => $onDays,
            'off_days' => $offDays,
            'total_days' => $totalDays,
            'on_percent' => $onPercent,
            'off_percent' => $offPercent,
            'today_status' => $todaySchedule?->status ?? 'N/A',
            'today_shift' => $todaySchedule?->shift_number,
            'today_cycle_week' => $todaySchedule?->cycle_week,
        ];
    }

    /**
     * Get 1-year ON/OFF percentage summaries for all field crew (role = karyawan).
     */
    public function getAllEmployeesYearlySummary(int $year, ?string $search = null, ?string $shift = null): Collection
    {
        $query = User::query()
            ->where('role', User::ROLE_KARYAWAN)
            ->orderBy('employee_code')
            ->orderBy('name');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('crew_group', 'like', "%{$search}%");
            });
        }

        if ($shift && in_array($shift, ['shift_1', 'shift_2'], true)) {
            $query->where('shift_code', $shift);
        }

        $users = $query->get();
        if ($users->isEmpty()) {
            return collect();
        }

        $start = Carbon::create($year, 1, 1)->toDateString();
        $end = Carbon::create($year, 12, 31)->toDateString();
        $today = now()->toDateString();

        $aggregates = CrewSchedule::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->whereBetween('schedule_date', [$start, $end])
            ->groupBy('user_id')
            ->selectRaw("
                user_id,
                SUM(CASE WHEN status = 'ON' THEN 1 ELSE 0 END) as on_days,
                SUM(CASE WHEN status = 'OFF' THEN 1 ELSE 0 END) as off_days,
                COUNT(*) as total_days
            ")
            ->get()
            ->keyBy('user_id');

        $todayStatuses = CrewSchedule::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->where('schedule_date', $today)
            ->get()
            ->keyBy('user_id');

        return $users->map(function (User $user) use ($aggregates, $todayStatuses, $year) {
            $agg = $aggregates->get($user->id);
            $onDays = (int) ($agg->on_days ?? 0);
            $offDays = (int) ($agg->off_days ?? 0);
            $totalDays = (int) ($agg->total_days ?? 0);

            $onPercent = $totalDays > 0 ? round(($onDays / $totalDays) * 100, 1) : 0.0;
            $offPercent = $totalDays > 0 ? round(($offDays / $totalDays) * 100, 1) : 0.0;
            $todayRow = $todayStatuses->get($user->id);

            return [
                'user' => $user,
                'year' => $year,
                'on_days' => $onDays,
                'off_days' => $offDays,
                'total_days' => $totalDays,
                'on_percent' => $onPercent,
                'off_percent' => $offPercent,
                'today_status' => $todayRow?->status ?? 'N/A',
                'today_shift' => $todayRow?->shift_number,
                'today_cycle_week' => $todayRow?->cycle_week,
            ];
        });
    }

    /**
     * Monthly breakdown (Jan - Dec) of ON vs OFF days for charts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMonthlyBreakdown(int $year, ?int $userId = null): array
    {
        $start = Carbon::create($year, 1, 1)->toDateString();
        $end = Carbon::create($year, 12, 31)->toDateString();

        $query = CrewSchedule::query()
            ->whereBetween('schedule_date', [$start, $end]);

        if ($userId !== null) {
            $query->where('user_id', $userId);
        } else {
            $query->whereHas('user', fn ($q) => $q->where('role', User::ROLE_KARYAWAN));
        }

        $rows = $query->selectRaw("
            CAST(strftime('%m', schedule_date) AS INTEGER) as month_num,
            SUM(CASE WHEN status = 'ON' THEN 1 ELSE 0 END) as on_days,
            SUM(CASE WHEN status = 'OFF' THEN 1 ELSE 0 END) as off_days
        ")
            ->groupBy('month_num')
            ->get()
            ->keyBy('month_num');

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $result = [];
        foreach ($monthNames as $num => $label) {
            $row = $rows->get($num);
            $on = (int) ($row->on_days ?? 0);
            $off = (int) ($row->off_days ?? 0);
            $total = $on + $off;
            $result[] = [
                'month' => $num,
                'label' => $label,
                'on_days' => $on,
                'off_days' => $off,
                'on_percent' => $total > 0 ? round(($on / $total) * 100, 1) : 0.0,
                'off_percent' => $total > 0 ? round(($off / $total) * 100, 1) : 0.0,
            ];
        }

        return $result;
    }

    /**
     * Generate 1-year 4-week ON / 2-week OFF schedule for all active karyawan.
     */
    public function generateYearScheduleForAllCrew(int $year): int
    {
        $crew = User::query()
            ->where('role', User::ROLE_KARYAWAN)
            ->where('is_active', true)
            ->get();

        foreach ($crew as $user) {
            $this->generateYearScheduleForUser($user, $year, false);
        }

        return $crew->count();
    }

    /**
     * Get 12-month daily ON/OFF schedule calendar for a user.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEmployeeMonthlyCalendar(User $user, int $year): array
    {
        $start = Carbon::create($year, 1, 1)->toDateString();
        $end = Carbon::create($year, 12, 31)->toDateString();

        $schedules = CrewSchedule::query()
            ->where('user_id', $user->id)
            ->whereBetween('schedule_date', [$start, $end])
            ->orderBy('schedule_date')
            ->get()
            ->groupBy(fn (CrewSchedule $item) => (int) $item->schedule_date->month);

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $calendar = [];
        foreach ($monthNames as $monthNum => $monthName) {
            $days = $schedules->get($monthNum, collect());
            $onCount = $days->where('status', CrewSchedule::STATUS_ON)->count();
            $offCount = $days->where('status', CrewSchedule::STATUS_OFF)->count();

            $calendar[] = [
                'month' => $monthNum,
                'name' => $monthName,
                'on_days' => $onCount,
                'off_days' => $offCount,
                'days' => $days->map(fn (CrewSchedule $d) => [
                    'date' => $d->schedule_date->toDateString(),
                    'day' => $d->schedule_date->day,
                    'status' => $d->status,
                    'shift_number' => $d->shift_number,
                    'cycle_week' => $d->cycle_week,
                ])->values()->all(),
            ];
        }

        return $calendar;
    }
}
