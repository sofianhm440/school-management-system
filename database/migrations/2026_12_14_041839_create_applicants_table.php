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
    Schema::create('applicants', function (Blueprint $table) {
        $table->id();

        $table->string('registration_number')->unique();

        $table->string('full_name');
        $table->enum('gender', ['male', 'female']);

        $table->string('birth_place')->nullable();
        $table->date('birth_date')->nullable();

        $table->string('religion')->nullable();
        $table->text('address')->nullable();

        $table->string('previous_school')->nullable();

        $table->string('father_name')->nullable();
        $table->string('mother_name')->nullable();
        $table->string('parent_phone', 20);

        $table->enum('status', [
            'pending',
            'verified',
            'accepted',
            'rejected',
        ])->default('pending');

        $table->text('notes')->nullable();

        $table->foreignId('student_id')
            ->nullable()
            ->unique()
            ->constrained()
            ->nullOnDelete();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};