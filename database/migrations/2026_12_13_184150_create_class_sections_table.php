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
    Schema::create('class_sections', function (Blueprint $table) {
        $table->id();

        $table->foreignId('class_level_id')
            ->constrained()
            ->restrictOnDelete();

        $table->foreignId('academic_year_id')
            ->constrained()
            ->restrictOnDelete();

        $table->foreignId('homeroom_teacher_id')
            ->nullable()
            ->constrained('teachers')
            ->nullOnDelete();

        $table->string('section_name');
        $table->string('room')->nullable();
        $table->unsignedSmallInteger('capacity')->nullable();

        $table->timestamps();

        $table->unique(
        ['class_level_id', 'academic_year_id', 'section_name'],
            'class_sections_level_year_section_unique'
        );
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_sections');
    }
};
