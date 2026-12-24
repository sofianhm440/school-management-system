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
    Schema::create('teachers', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->unique()
            ->constrained()
            ->cascadeOnDelete();

        $table->string('employee_number')->unique();
        $table->string('national_teacher_number')->nullable();

        $table->string('full_name');
        $table->enum('gender', ['male', 'female']);

        $table->date('birth_date')->nullable();
        $table->string('phone', 20)->nullable();
        $table->text('address')->nullable();

        $table->string('education')->nullable();

        $table->enum('employment_status', [
            'permanent',
            'contract',
            'honorary',
        ])->default('permanent');

        $table->date('hire_date');
        $table->string('photo')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
