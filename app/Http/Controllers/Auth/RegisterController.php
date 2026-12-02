<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\RotationScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function __construct(
        private readonly RotationScheduleService $rotationService
    ) {}

    public function show(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'employee_code' => ['nullable', 'string', 'max:32', 'unique:users,employee_code'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_KARYAWAN])],
            'position' => ['nullable', 'string', 'max:100'],
            'shift_code' => ['nullable', Rule::in(['shift_1', 'shift_2'])],
            'crew_group' => ['nullable', Rule::in(['Group A', 'Group B', 'Group C'])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'employee_code.unique' => 'Kode karyawan sudah digunakan.',
            'role.required' => 'Pilih role akun.',
            'role.in' => 'Role hanya boleh Admin atau Karyawan.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $role = $validated['role'];
        $prefix = $role === User::ROLE_ADMIN ? 'ADM' : 'CRW';
        $employeeCode = ($validated['employee_code'] ?? null) ?: $this->generateUniqueCode($prefix);

        $crewGroup = $validated['crew_group'] ?? ($role === User::ROLE_KARYAWAN ? 'Group A' : null);
        $shiftCode = $validated['shift_code'] ?? ($role === User::ROLE_KARYAWAN ? 'shift_1' : null);
        $year = (int) now()->year;
        $rotationStartDate = $this->resolveGroupStartDate($crewGroup, $year);

        $user = User::create([
            'employee_code' => $employeeCode,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $role,
            'position' => $validated['position'] ?? ($role === User::ROLE_ADMIN ? 'Field Operations Admin' : 'Crew Lapangan'),
            'shift_code' => $shiftCode,
            'crew_group' => $crewGroup,
            'rotation_start_date' => $rotationStartDate,
            'is_active' => true,
            'password' => $validated['password'],
        ]);

        if ($user->isKaryawan()) {
            $this->rotationService->generateYearScheduleForUser($user, $year);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $redirectRoute = $user->isAdmin() ? 'admin.dashboard' : 'karyawan.dashboard';

        return redirect()->route($redirectRoute)
            ->with('status', 'Registrasi berhasil! Akun ' . strtoupper($user->role) . ' Anda telah aktif.');
    }

    private function generateUniqueCode(string $prefix): string
    {
        $sequence = User::count() + 1;

        do {
            $code = sprintf('%s-%03d', $prefix, $sequence);
            $sequence++;
        } while (User::where('employee_code', $code)->exists());

        return $code;
    }

    private function resolveGroupStartDate(?string $group, int $year): string
    {
        return match ($group) {
            'Group B' => sprintf('%d-01-15', $year),
            'Group C' => sprintf('%d-01-29', $year),
            default => sprintf('%d-01-01', $year),
        };
    }
}
