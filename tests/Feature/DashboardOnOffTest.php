<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\RotationScheduleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardOnOffTest extends TestCase
{
    use RefreshDatabase;

    public function test_rotation_service_generates_four_weeks_on_two_weeks_off_for_one_year(): void
    {
        $year = 2026;
        $user = User::factory()->karyawan()->create([
            'rotation_start_date' => "{$year}-01-01",
            'shift_code' => 'shift_1',
        ]);

        $service = app(RotationScheduleService::class);
        $service->generateYearScheduleForUser($user, $year);

        $summary = $service->getYearlySummaryForUser($user, $year);

        $this->assertSame(365, $summary['total_days']);
        $this->assertSame(252, $summary['on_days']);
        $this->assertSame(113, $summary['off_days']);
        $this->assertSame(69.0, $summary['on_percent']);
        $this->assertSame(31.0, $summary['off_percent']);
    }

    public function test_admin_dashboard_displays_all_employees_yearly_percentages_and_filters(): void
    {
        $year = (int) now()->year;
        $admin = User::factory()->admin()->create();
        $crew1 = User::factory()->karyawan()->create([
            'name' => 'Budi Lapangan',
            'employee_code' => 'CRW-101',
            'shift_code' => 'shift_1',
        ]);
        $crew2 = User::factory()->karyawan()->create([
            'name' => 'Andi Malam',
            'employee_code' => 'CRW-102',
            'shift_code' => 'shift_2',
        ]);

        $service = app(RotationScheduleService::class);
        $service->generateYearScheduleForUser($crew1, $year);
        $service->generateYearScheduleForUser($crew2, $year);

        $this->actingAs($admin)
            ->get("/admin/dashboard?year={$year}")
            ->assertOk()
            ->assertSee('Budi Lapangan')
            ->assertSee('Andi Malam')
            ->assertSee('% ON');

        $this->actingAs($admin)
            ->get("/admin/dashboard?year={$year}&shift=shift_2")
            ->assertOk()
            ->assertSee('Andi Malam')
            ->assertDontSee('Budi Lapangan');
    }

    public function test_admin_can_generate_year_schedule_and_inspect_employee_calendar(): void
    {
        $admin = User::factory()->admin()->create();
        $crew = User::factory()->karyawan()->create([
            'name' => 'Reza Crew',
            'employee_code' => 'CRW-201',
        ]);

        $this->actingAs($admin)
            ->post('/admin/schedules/generate', ['year' => 2027])
            ->assertRedirect('/admin/dashboard?year=2027');

        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $crew->id,
            'schedule_date' => '2027-01-01',
        ]);

        $this->actingAs($admin)
            ->get("/admin/employees/{$crew->id}/schedule?year=2027")
            ->assertOk()
            ->assertSee('Reza Crew')
            ->assertSee('Januari')
            ->assertSee('Desember');

        $this->actingAs($crew)
            ->get("/admin/employees/{$crew->id}/schedule?year=2027")
            ->assertForbidden();
    }

    public function test_karyawan_dashboard_displays_personal_and_team_yearly_percentages(): void
    {
        $year = (int) now()->year;
        $crew = User::factory()->karyawan()->create([
            'name' => 'Dimas Saputra',
            'employee_code' => 'CRW-301',
        ]);

        app(RotationScheduleService::class)->generateYearScheduleForUser($crew, $year);

        $this->actingAs($crew)
            ->get("/karyawan/dashboard?year={$year}")
            ->assertOk()
            ->assertSee('Dimas Saputra')
            ->assertSee('Kalender Jadwal ON & OFF Saya')
            ->assertSee('Persentase ON & OFF Setiap Karyawan dalam 1 Tahun');
    }
}
