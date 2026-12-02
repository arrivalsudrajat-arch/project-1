<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\RotationScheduleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_export_schedule_and_yearly_summary_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $crew = User::factory()->karyawan()->create([
            'name' => 'Crew Export Test',
            'employee_code' => 'CRW-901',
            'shift_code' => 'shift_1',
            'rotation_start_date' => '2026-01-01',
        ]);
        app(RotationScheduleService::class)->generateYearScheduleForUser($crew, 2026, false);

        $this->actingAs($admin)
            ->get('/admin/reports?year=2026')
            ->assertOk()
            ->assertSee('Crew Export Test');

        $dailyCsv = $this->actingAs($admin)
            ->get('/admin/reports/export-csv?year=2026&month=1');
        $dailyCsv->assertOk();
        $dailyCsv->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('06:00 - 18:00', $dailyCsv->streamedContent());

        $summaryCsv = $this->actingAs($admin)
            ->get('/admin/reports/export-summary-csv?year=2026');
        $summaryCsv->assertOk();
        $this->assertStringContainsString('CRW-901', $summaryCsv->streamedContent());

        $this->actingAs($admin)
            ->get('/admin/reports/print?year=2026')
            ->assertOk()
            ->assertSee('Rekap Persentase ON');
    }

    public function test_karyawan_can_export_own_schedule_csv_but_cannot_access_admin_reports(): void
    {
        $crew = User::factory()->karyawan()->create([
            'name' => 'Self Export',
            'employee_code' => 'CRW-902',
            'shift_code' => 'shift_2',
            'rotation_start_date' => '2026-01-01',
        ]);
        app(RotationScheduleService::class)->generateYearScheduleForUser($crew, 2026, false);

        $this->actingAs($crew)->get('/admin/reports')->assertForbidden();

        $res = $this->actingAs($crew)->get('/karyawan/export-csv?year=2026');
        $res->assertOk();
        $this->assertStringContainsString('18:00 - 06:00', $res->streamedContent());
    }
}
