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
    Schema::create('quizzes', function (Blueprint $table) {
        $table->id();

        $table->foreignId('class_subject_id')
            ->constrained('class_subjects')
            ->cascadeOnDelete();

        $table->foreignId('semester_id')
            ->constrained()
            ->restrictOnDelete();

        $table->foreignId('teacher_id')
            ->constrained()
            ->restrictOnDelete();

        $table->string('title');
        $table->text('description')->nullable();

        $table->unsignedSmallInteger('duration_minutes')->nullable();

        $table->dateTime('start_at')->nullable();
        $table->dateTime('end_at')->nullable();

        $table->decimal('max_score', 5, 2)->default(100);

        $table->boolean('is_published')->default(false);
        $table->timestamp('published_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};