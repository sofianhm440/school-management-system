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
    Schema::create('grades', function (Blueprint $table) {
        $table->id();

        $table->foreignId('student_enrollment_id')
            ->constrained()
            ->restrictOnDelete();

        $table->foreignId('class_subject_id')
            ->constrained('class_subjects')
            ->restrictOnDelete();

        $table->foreignId('semester_id')
            ->constrained()
            ->restrictOnDelete();

        $table->string('assessment_name');

        $table->enum('assessment_type', [
            'daily',
            'midterm',
            'final',
            'practice',
            'project',
        ]);

        $table->decimal('score', 5, 2);

        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};