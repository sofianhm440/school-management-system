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
    Schema::create('schedules', function (Blueprint $table) {
        $table->id();

        $table->foreignId('class_subject_id')
            ->constrained('class_subjects')
            ->cascadeOnDelete();

        $table->foreignId('semester_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('period_id')
            ->constrained()
            ->restrictOnDelete();

        $table->enum('day', [
            'monday',
            'tuesday',
            'wednesday',
            'thursday',
            'friday',
            'saturday',
        ]);

        $table->timestamps();

        $table->unique([
            'semester_id',
            'period_id',
            'day',
            'class_subject_id',
        ]);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};