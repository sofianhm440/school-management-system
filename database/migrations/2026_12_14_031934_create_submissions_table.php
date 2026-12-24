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
    Schema::create('submissions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('assignment_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('student_enrollment_id')
            ->constrained()
            ->restrictOnDelete();

        $table->text('content')->nullable();
        $table->string('file_path')->nullable();

        $table->timestamp('submitted_at')->nullable();

        $table->enum('status', [
            'draft',
            'submitted',
            'graded',
        ])->default('draft');

        $table->decimal('score', 5, 2)->nullable();
        $table->text('feedback')->nullable();

        $table->timestamps();

        $table->unique([
            'assignment_id',
            'student_enrollment_id',
        ]);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};