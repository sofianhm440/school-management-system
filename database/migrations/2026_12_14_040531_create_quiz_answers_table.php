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
    Schema::create('quiz_answers', function (Blueprint $table) {
        $table->id();

        $table->foreignId('quiz_attempt_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('quiz_question_id')
            ->constrained()
            ->restrictOnDelete();

        $table->foreignId('quiz_option_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();

        $table->text('answer_text')->nullable();

        $table->boolean('is_correct')->nullable();

        $table->decimal('score', 5, 2)->nullable();

        $table->timestamps();

        $table->unique([
            'quiz_attempt_id',
            'quiz_question_id',
        ]);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
    }
};