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
    Schema::create('quiz_questions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('quiz_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->text('question');

        $table->enum('question_type', [
            'multiple_choice',
            'essay',
        ]);

        $table->decimal('score_weight', 5, 2)->default(1);

        $table->unsignedSmallInteger('question_order');

        $table->timestamps();

        $table->unique(['quiz_id', 'question_order']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};