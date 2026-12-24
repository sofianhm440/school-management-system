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
    Schema::create('quiz_attempts', function (Blueprint $table) {
        $table->id();

        $table->foreignId('quiz_id')
            ->constrained()
            ->restrictOnDelete();

        $table->foreignId('student_enrollment_id')
            ->constrained()
            ->restrictOnDelete();

        $table->timestamp('started_at')->nullable();
        $table->timestamp('submitted_at')->nullable();

        $table->decimal('score', 5, 2)->nullable();

        $table->enum('status', [
            'in_progress',
            'submitted',
            'graded',
            'expired',
        ])->default('in_progress');

        $table->timestamps();

        $table->unique(['quiz_id', 'student_enrollment_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};