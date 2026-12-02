<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\RotationScheduleService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $rotationService = app(RotationScheduleService::class);
        $year = (int) now()->year;
        $defaultPassword = Hash::make('password123');

        // 1. Seed Admin account
        User::updateOrCreate(
            ['email' => 'admin@crewrot.id'],
            [
                'employee_code' => 'ADM-001',
                'name' => 'Raka Pratama (Admin)',
                'role' => User::ROLE_ADMIN,
                'position' => 'Field Operations Coordinator',
                'shift_code' => null,
                'crew_group' => null,
                'rotation_start_date' => null,
                'is_active' => true,
                'password' => $defaultPassword,
            ]
        );

        // 2. Seed 9 Field Crew across 3 staggered 4-week ON / 2-week OFF groups
        // Every day: 2 groups ON (6 crew) -> 3 on Shift 1, 3 on Shift 2; 1 group OFF (3 crew)
        $crewRoster = [
            // Group A (Anchor Jan 1)
            [
                'employee_code' => 'CRW-001',
                'name' => 'Budi Santoso',
                'email' => 'karyawan@crewrot.id',
                'position' => 'Lead Operator Lapangan',
                'shift_code' => 'shift_1',
                'crew_group' => 'Group A',
                'rotation_start_date' => "{$year}-01-01",
            ],
            [
                'employee_code' => 'CRW-002',
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@crewrot.id',
                'position' => 'Teknisi Mekanik',
                'shift_code' => 'shift_1',
                'crew_group' => 'Group A',
                'rotation_start_date' => "{$year}-01-01",
            ],
            [
                'employee_code' => 'CRW-003',
                'name' => 'Dimas Saputra',
                'email' => 'dimas.saputra@crewrot.id',
                'position' => 'Operator Rig',
                'shift_code' => 'shift_2',
                'crew_group' => 'Group A',
                'rotation_start_date' => "{$year}-01-01",
            ],

            // Group B (Anchor Jan 15 — staggered +14 days)
            [
                'employee_code' => 'CRW-004',
                'name' => 'Reza Mahendra',
                'email' => 'reza.mahendra@crewrot.id',
                'position' => 'Operator Lapangan',
                'shift_code' => 'shift_1',
                'crew_group' => 'Group B',
                'rotation_start_date' => "{$year}-01-15",
            ],
            [
                'employee_code' => 'CRW-005',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@crewrot.id',
                'position' => 'Teknisi Elektrik',
                'shift_code' => 'shift_2',
                'crew_group' => 'Group B',
                'rotation_start_date' => "{$year}-01-15",
            ],
            [
                'employee_code' => 'CRW-006',
                'name' => 'Hendra Kusuma',
                'email' => 'hendra.kusuma@crewrot.id',
                'position' => 'Safety Officer',
                'shift_code' => 'shift_2',
                'crew_group' => 'Group B',
                'rotation_start_date' => "{$year}-01-15",
            ],

            // Group C (Anchor Jan 29 — staggered +28 days)
            [
                'employee_code' => 'CRW-007',
                'name' => 'Taufik Hidayat',
                'email' => 'taufik.hidayat@crewrot.id',
                'position' => 'Operator Lapangan',
                'shift_code' => 'shift_1',
                'crew_group' => 'Group C',
                'rotation_start_date' => "{$year}-01-29",
            ],
            [
                'employee_code' => 'CRW-008',
                'name' => 'Bagus Setiawan',
                'email' => 'bagus.setiawan@crewrot.id',
                'position' => 'Teknisi Instrumen',
                'shift_code' => 'shift_2',
                'crew_group' => 'Group C',
                'rotation_start_date' => "{$year}-01-29",
            ],
            [
                'employee_code' => 'CRW-009',
                'name' => 'Ilham Ramadhan',
                'email' => 'ilham.ramadhan@crewrot.id',
                'position' => 'Crew Logistik Lapangan',
                'shift_code' => 'shift_2',
                'crew_group' => 'Group C',
                'rotation_start_date' => "{$year}-01-29",
            ],
        ];

        foreach ($crewRoster as $crewData) {
            $user = User::updateOrCreate(
                ['email' => $crewData['email']],
                array_merge($crewData, [
                    'role' => User::ROLE_KARYAWAN,
                    'is_active' => true,
                    'password' => $defaultPassword,
                ])
            );

            $rotationService->generateYearScheduleForUser($user, $year);
        }
    }
}
