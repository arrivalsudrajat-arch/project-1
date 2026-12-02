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
        Schema::create('crew_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('schedule_date')->index();
            $table->string('status', 10)->index(); // ON or OFF
            $table->unsignedTinyInteger('shift_number')->nullable(); // 1 or 2
            $table->unsignedTinyInteger('cycle_week')->nullable(); // 1..4 ON, 5..6 OFF
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'schedule_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crew_schedules');
    }
};
