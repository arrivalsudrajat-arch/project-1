<?php

namespace Tests\Feature;

use App\Models\ScheduleRequest;
use App\Models\User;
use App\Services\RotationScheduleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SwapAndLeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_karyawan_can_submit_leave_and_admin_approval_marks_days_off(): void
    {
        $admin = User::factory()->admin()->create();
        $crew = User::factory()->karyawan()->create([
            'shift_code' => 'shift_1',
            'rotation_start_date' => '2026-01-01',
        ]);
        app(RotationScheduleService::class)->generateYearScheduleForUser($crew, 2026, false);

        $this->actingAs($crew)
            ->post('/karyawan/requests/leave', [
                'start_date' => '2026-01-10',
                'end_date' => '2026-01-12',
                'leave_category' => 'Cuti Tahunan',
                'reason' => 'Acara keluarga',
            ])
            ->assertRedirect('/karyawan/requests');

        $req = ScheduleRequest::firstOrFail();
        $this->assertSame('pending', $req->status);

        $this->actingAs($admin)
            ->post("/admin/requests/{$req->id}/approve")
            ->assertRedirect();

        $this->assertSame('approved', $req->fresh()->status);
        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $crew->id,
            'schedule_date' => '2026-01-10',
            'status' => 'OFF',
            'shift_number' => null,
        ]);
        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $crew->id,
            'schedule_date' => '2026-01-12',
            'status' => 'OFF',
        ]);
    }

    public function test_shift_swap_respects_three_crew_quota_and_allows_one_on_one_swap(): void
    {
        $admin = User::factory()->admin()->create();
        $service = app(RotationScheduleService::class);

        // 3 active crew on Shift 2 on 2026-01-05 (full quota 3/3)
        $shift2Users = [];
        for ($i = 0; $i < 3; $i++) {
            $u = User::factory()->karyawan()->create([
                'shift_code' => 'shift_2',
                'rotation_start_date' => '2026-01-01',
                'is_active' => true,
            ]);
            $service->generateYearScheduleForUser($u, 2026, false);
            $shift2Users[] = $u;
        }

        // 1 crew on Shift 1 wants solo swap to Shift 2 on 2026-01-05 -> must be blocked upon approval
        $shift1User = User::factory()->karyawan()->create([
            'shift_code' => 'shift_1',
            'rotation_start_date' => '2026-01-01',
            'is_active' => true,
        ]);
        $service->generateYearScheduleForUser($shift1User, 2026, false);

        $this->actingAs($shift1User)
            ->post('/karyawan/requests/shift-swap', [
                'start_date' => '2026-01-05',
                'target_shift' => 2,
                'reason' => 'Perlu pindah ke shift malam',
            ])
            ->assertRedirect('/karyawan/requests');

        $soloReq = ScheduleRequest::firstOrFail();
        $this->actingAs($admin)
            ->post("/admin/requests/{$soloReq->id}/approve")
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $soloReq->fresh()->status);

        // 1-on-1 swap with coworker from Shift 2 -> approved cleanly
        $coworker = $shift2Users[0];
        $this->actingAs($shift1User)
            ->post('/karyawan/requests/shift-swap', [
                'start_date' => '2026-01-05',
                'target_shift' => 2,
                'target_user_id' => $coworker->id,
                'reason' => 'Sudah sepakat tukar 1-on-1',
            ])
            ->assertRedirect('/karyawan/requests');

        $pairReq = ScheduleRequest::latest('id')->firstOrFail();
        $this->actingAs($admin)
            ->post("/admin/requests/{$pairReq->id}/approve")
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $pairReq->fresh()->status);
        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $shift1User->id,
            'schedule_date' => '2026-01-05',
            'shift_number' => 2,
        ]);
        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $coworker->id,
            'schedule_date' => '2026-01-05',
            'shift_number' => 1,
        ]);
    }
}
