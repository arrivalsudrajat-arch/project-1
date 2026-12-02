<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_code')->nullable()->unique()->after('id');
            $table->string('role')->default('karyawan')->index()->after('email');
            $table->string('position')->nullable()->after('role');
            $table->string('shift_code')->nullable()->after('position');
            $table->string('crew_group')->nullable()->after('shift_code');
            $table->date('rotation_start_date')->nullable()->after('crew_group');
            $table->boolean('is_active')->default(true)->after('rotation_start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'employee_code',
                'role',
                'position',
                'shift_code',
                'crew_group',
                'rotation_start_date',
                'is_active',
            ]);
        });
    }
};
