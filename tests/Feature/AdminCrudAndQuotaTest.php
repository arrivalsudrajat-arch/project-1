<?php

namespace Tests\Feature;

use App\Models\CrewSchedule;
use App\Models\User;
use App\Services\RotationScheduleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudAndQuotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_edit_toggle_status_and_delete_employee(): void
    {
        $admin = User::factory()->admin()->create();

        // Create employee with Start ON date and Shift 1 (06:00-18:00)
        $this->actingAs($admin)
            ->post('/admin/employees', [
                'name' => 'Crew Baru',
                'email' => 'crewbaru@crewrot.id',
                'role' => 'karyawan',
                'position' => 'Operator Lapangan',
                'shift_code' => 'shift_1',
                'crew_group' => 'Group A',
                'rotation_start_date' => '2026-02-01',
                'is_active' => '1',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect('/admin/employees');

        $employee = User::where('email', 'crewbaru@crewrot.id')->firstOrFail();
        $this->assertSame('2026-02-01', $employee->rotation_start_date->toDateString());
        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $employee->id,
            'schedule_date' => '2026-02-01',
            'status' => 'ON',
            'shift_number' => 1,
        ]);

        // Edit status & Start ON date
        $this->actingAs($admin)
            ->put("/admin/employees/{$employee->id}", [
                'name' => 'Crew Baru Edited',
                'email' => 'crewbaru@crewrot.id',
                'role' => 'karyawan',
                'position' => 'Senior Operator',
                'shift_code' => 'shift_2',
                'crew_group' => 'Group B',
                'rotation_start_date' => '2026-03-01',
                'is_active' => '1',
                'regenerate_schedule' => '1',
            ])
            ->assertRedirect('/admin/employees');

        $employee->refresh();
        $this->assertSame('Crew Baru Edited', $employee->name);
        $this->assertSame('shift_2', $employee->shift_code);
        $this->assertSame('2026-03-01', $employee->rotation_start_date->toDateString());
        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $employee->id,
            'schedule_date' => '2026-03-01',
            'status' => 'ON',
            'shift_number' => 2,
        ]);

        // Toggle status to inactive
        $this->actingAs($admin)
            ->patch("/admin/employees/{$employee->id}/toggle-status")
            ->assertRedirect();
        $this->assertFalse($employee->fresh()->is_active);

        // Delete employee
        $this->actingAs($admin)
            ->delete("/admin/employees/{$employee->id}")
            ->assertRedirect('/admin/employees');
        $this->assertDatabaseMissing('users', ['id' => $employee->id]);
    }

    public function test_quota_validation_blocks_fourth_person_on_same_shift(): void
    {
        $admin = User::factory()->admin()->create();
        $service = app(RotationScheduleService::class);

        // Fill Shift 1 (06:00-18:00) with 3 active crew starting 2026-01-01
        for ($i = 1; $i <= 3; $i++) {
            $crew = User::factory()->karyawan()->create([
                'shift_code' => 'shift_1',
                'rotation_start_date' => '2026-01-01',
                'is_active' => true,
            ]);
            $service->generateYearScheduleForUser($crew, 2026, false);
        }

        // Attempting to add a 4th active employee on Shift 1 with overlapping Start ON must fail
        $this->actingAs($admin)
            ->post('/admin/employees', [
                'name' => 'Keempat Shift Satu',
                'email' => 'keempat@crewrot.id',
                'role' => 'karyawan',
                'shift_code' => 'shift_1',
                'crew_group' => 'Group A',
                'rotation_start_date' => '2026-01-01',
                'is_active' => '1',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertSessionHasErrors('shift_code');

        $this->assertDatabaseMissing('users', ['email' => 'keempat@crewrot.id']);

        // Single-day override to Shift 1 on 2026-01-05 for a Shift 2 crew must also fail
        $shift2Crew = User::factory()->karyawan()->create([
            'shift_code' => 'shift_2',
            'rotation_start_date' => '2026-01-01',
            'is_active' => true,
        ]);
        $service->generateYearScheduleForUser($shift2Crew, 2026, false);

        $this->actingAs($admin)
            ->patch("/admin/employees/{$shift2Crew->id}/schedule-day", [
                'schedule_date' => '2026-01-05',
                'status' => CrewSchedule::STATUS_ON,
                'shift_number' => 1,
            ])
            ->assertSessionHasErrors('schedule_date');
    }

    public function test_admin_can_update_start_on_date_directly_from_schedule_page(): void
    {
        $admin = User::factory()->admin()->create();
        $crew = User::factory()->karyawan()->create([
            'shift_code' => 'shift_1',
            'rotation_start_date' => '2026-01-01',
        ]);

        $this->actingAs($admin)
            ->patch("/admin/employees/{$crew->id}/start-date", [
                'rotation_start_date' => '2026-04-01',
                'shift_code' => 'shift_1',
                'year' => 2026,
            ])
            ->assertRedirect("/admin/employees/{$crew->id}/schedule?year=2026");

        $this->assertSame('2026-04-01', $crew->fresh()->rotation_start_date->toDateString());
        $this->assertDatabaseHas('crew_schedules', [
            'user_id' => $crew->id,
            'schedule_date' => '2026-04-01',
            'status' => 'ON',
            'cycle_week' => 1,
        ]);
    }
}
