<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('request_type', 20)->index(); // shift_swap | leave
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->unsignedTinyInteger('current_shift')->nullable(); // 1 or 2
            $table->unsignedTinyInteger('target_shift')->nullable(); // 1 or 2
            $table->foreignId('target_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('leave_category', 50)->nullable();
            $table->text('reason');
            $table->string('status', 20)->default('pending')->index(); // pending | approved | rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_requests');
    }
};
