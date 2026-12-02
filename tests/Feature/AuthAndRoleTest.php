<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_dashboards(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/karyawan/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_register_as_karyawan_and_redirected_to_karyawan_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Crew Test Satu',
            'email' => 'crew1@crewrot.id',
            'role' => 'karyawan',
            'shift_code' => 'shift_1',
            'crew_group' => 'Group A',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/karyawan/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'crew1@crewrot.id',
            'role' => 'karyawan',
        ]);
        $this->assertDatabaseCount('crew_schedules', now()->isLeapYear() ? 366 : 365);
    }

    public function test_user_can_register_as_admin_and_redirected_to_admin_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Admin Test',
            'email' => 'admin.test@crewrot.id',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'admin.test@crewrot.id',
            'role' => 'admin',
        ]);
    }

    public function test_login_redirects_each_role_to_its_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'secret1234',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'secret1234',
        ])->assertRedirect('/admin/dashboard');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $karyawan = User::factory()->karyawan()->create([
            'password' => 'secret1234',
        ]);

        $this->post('/login', [
            'email' => $karyawan->email,
            'password' => 'secret1234',
        ])->assertRedirect('/karyawan/dashboard');
    }

    public function test_karyawan_cannot_access_admin_dashboard(): void
    {
        $karyawan = User::factory()->karyawan()->create();

        $this->actingAs($karyawan)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_and_karyawan_dashboards(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/karyawan/dashboard')->assertOk();
    }

    public function test_auth_pages_and_ui_mockup_render_successfully(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun Anda');
        $this->get('/register')->assertOk()->assertSee('Buat Akun CrewRot');
        $this->get('/mockup')->assertOk()->assertSee('Palet Warna Resmi Aplikasi');
    }
}
