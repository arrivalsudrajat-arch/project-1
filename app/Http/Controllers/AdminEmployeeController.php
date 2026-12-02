<?php

namespace App\Http\Controllers;

use App\Exceptions\ShiftQuotaExceededException;
use App\Models\User;
use App\Services\RotationScheduleService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminEmployeeController extends Controller
{
    public function __construct(
        private readonly RotationScheduleService $rotationService
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString() ?: null;
        $roleFilter = $request->string('role')->trim()->toString() ?: null;
        $statusFilter = $request->string('status')->trim()->toString() ?: null;
        $shiftFilter = $request->string('shift')->trim()->toString() ?: null;

        $employees = User::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter && in_array($roleFilter, [User::ROLE_ADMIN, User::ROLE_KARYAWAN], true), fn ($q) => $q->where('role', $roleFilter))
            ->when($statusFilter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($statusFilter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($shiftFilter && in_array($shiftFilter, ['shift_1', 'shift_2'], true), fn ($q) => $q->where('shift_code', $shiftFilter))
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('employee_code')
            ->orderBy('name')
            ->get();

        $todayCoverage = $this->rotationService->getDailyShiftCoverage(now()->toDateString());

        return view('admin.employees.index', [
            'employees' => $employees,
            'todayCoverage' => $todayCoverage,
            'filters' => [
                'search' => $search,
                'role' => $roleFilter,
                'status' => $statusFilter,
                'shift' => $shiftFilter,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.employees.form', [
            'employee' => null,
            'isEdit' => false,
        ]);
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
            'rotation_start_date' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $role = $validated['role'];
        $isActive = (bool) $validated['is_active'];
        $shiftCode = $role === User::ROLE_KARYAWAN ? ($validated['shift_code'] ?? 'shift_1') : null;
        $crewGroup = $role === User::ROLE_KARYAWAN ? ($validated['crew_group'] ?? 'Group A') : null;
        $startDate = $role === User::ROLE_KARYAWAN
            ? ($validated['rotation_start_date'] ?? now()->startOfYear()->toDateString())
            : null;

        $year = $startDate ? (int) Carbon::parse($startDate)->year : (int) now()->year;

        try {
            if ($role === User::ROLE_KARYAWAN && $isActive && $shiftCode && $startDate) {
                $this->rotationService->validateYearQuotaForProposedSchedule($year, $shiftCode, $startDate);
            }

            $user = DB::transaction(function () use ($validated, $role, $isActive, $shiftCode, $crewGroup, $startDate, $year) {
                $prefix = $role === User::ROLE_ADMIN ? 'ADM' : 'CRW';
                $code = ($validated['employee_code'] ?? null) ?: $this->generateUniqueCode($prefix);

                $created = User::create([
                    'employee_code' => $code,
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'role' => $role,
                    'position' => $validated['position'] ?? ($role === User::ROLE_ADMIN ? 'Field Operations Admin' : 'Crew Lapangan'),
                    'shift_code' => $shiftCode,
                    'crew_group' => $crewGroup,
                    'rotation_start_date' => $startDate,
                    'is_active' => $isActive,
                    'password' => $validated['password'],
                ]);

                if ($created->isKaryawan()) {
                    $this->rotationService->generateYearScheduleForUser($created, $year, false);
                }

                return $created;
            });
        } catch (ShiftQuotaExceededException $e) {
            return back()->withInput()->withErrors(['shift_code' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Karyawan {$user->name} ({$user->employee_code}) berhasil ditambahkan.");
    }

    public function edit(User $user): View
    {
        return view('admin.employees.form', [
            'employee' => $user,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'employee_code' => ['nullable', 'string', 'max:32', Rule::unique('users', 'employee_code')->ignore($user->id)],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_KARYAWAN])],
            'position' => ['nullable', 'string', 'max:100'],
            'shift_code' => ['nullable', Rule::in(['shift_1', 'shift_2'])],
            'crew_group' => ['nullable', Rule::in(['Group A', 'Group B', 'Group C'])],
            'rotation_start_date' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if ($user->id === $request->user()?->id && ! (bool) $validated['is_active']) {
            return back()->withInput()->withErrors(['is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $role = $validated['role'];
        $isActive = (bool) $validated['is_active'];
        $shiftCode = $role === User::ROLE_KARYAWAN ? ($validated['shift_code'] ?? 'shift_1') : null;
        $crewGroup = $role === User::ROLE_KARYAWAN ? ($validated['crew_group'] ?? 'Group A') : null;
        $startDate = $role === User::ROLE_KARYAWAN
            ? ($validated['rotation_start_date'] ?? $user->rotation_start_date?->toDateString() ?? now()->startOfYear()->toDateString())
            : null;

        $targetYear = $startDate ? (int) Carbon::parse($startDate)->year : (int) now()->year;
        $regenerateSchedule = $request->boolean('regenerate_schedule', true);

        try {
            if ($role === User::ROLE_KARYAWAN && $isActive && $shiftCode && $startDate && $regenerateSchedule) {
                $this->rotationService->validateYearQuotaForProposedSchedule($targetYear, $shiftCode, $startDate, $user->id);
            }

            DB::transaction(function () use ($user, $validated, $role, $isActive, $shiftCode, $crewGroup, $startDate, $targetYear, $regenerateSchedule) {
                $payload = [
                    'employee_code' => ($validated['employee_code'] ?? null) ?: $user->employee_code,
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'role' => $role,
                    'position' => $validated['position'] ?? $user->position,
                    'shift_code' => $shiftCode,
                    'crew_group' => $crewGroup,
                    'rotation_start_date' => $startDate,
                    'is_active' => $isActive,
                ];

                if (! empty($validated['password'])) {
                    $payload['password'] = $validated['password'];
                }

                $user->update($payload);

                if ($user->isKaryawan() && $regenerateSchedule) {
                    $this->rotationService->generateYearScheduleForUser($user, $targetYear, false);
                    if ($targetYear !== (int) now()->year) {
                        $this->rotationService->generateYearScheduleForUser($user, (int) now()->year, false);
                    }
                }
            });
        } catch (ShiftQuotaExceededException $e) {
            return back()->withInput()->withErrors(['rotation_start_date' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Data & status karyawan {$user->name} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return back()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.']);
        }

        $nextStatus = ! $user->is_active;

        try {
            if ($nextStatus && $user->isKaryawan() && $user->shift_code && $user->rotation_start_date) {
                $year = (int) now()->year;
                $this->rotationService->validateYearQuotaForProposedSchedule(
                    $year,
                    $user->shift_code,
                    $user->rotation_start_date->toDateString(),
                    $user->id
                );
            }

            $user->update(['is_active' => $nextStatus]);
        } catch (ShiftQuotaExceededException $e) {
            return back()->withErrors(['status' => 'Gagal mengaktifkan kembali: ' . $e->getMessage()]);
        }

        $label = $nextStatus ? 'AKTIF' : 'NONAKTIF';

        return back()->with('status', "Status {$user->name} berhasil diubah menjadi {$label}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return back()->withErrors(['status' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Akun karyawan {$name} berhasil dihapus.");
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
}
