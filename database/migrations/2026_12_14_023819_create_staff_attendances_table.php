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
    Schema::create('staff_attendances', function (Blueprint $table) {
        $table->id();

        $table->foreignId('teacher_id')
            ->constrained()
            ->restrictOnDelete();

        $table->date('attendance_date');

        $table->enum('status', [
            'present',
            'sick',
            'permission',
            'absent',
        ]);

        $table->time('check_in')->nullable();
        $table->time('check_out')->nullable();

        $table->text('notes')->nullable();

        $table->timestamps();

        $table->unique(['teacher_id', 'attendance_date']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_attendances');
    }
};