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
    Schema::create('students', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->nullable()
            ->unique()
            ->constrained()
            ->nullOnDelete();

        $table->string('student_number')->unique();
        $table->string('national_student_number')->nullable();

        $table->string('full_name');
        $table->enum('gender', ['male', 'female']);

        $table->string('birth_place')->nullable();
        $table->date('birth_date')->nullable();
        $table->string('religion')->nullable();

        $table->text('address')->nullable();
        $table->string('phone', 20)->nullable();
        $table->string('photo')->nullable();

        $table->date('admission_date');
        $table->enum('status', [
            'active',
            'graduated',
            'transferred',
            'withdrawn',
        ])->default('active');

        $table->timestamps();
    });
}

};
