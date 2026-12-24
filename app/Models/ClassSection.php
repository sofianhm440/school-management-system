<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ClassSection extends Model
{
    protected $fillable = [
        'class_level_id',
        'academic_year_id',
        'homeroom_teacher_id',
        'section_name',
        'room',
        'capacity',
    ];

    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    public function studentEnrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function subjects(): BelongsToMany
    {
    return $this->belongsToMany(Subject::class, 'class_subjects')
        ->withPivot('teacher_id')
        ->withTimestamps();
    }

    public function classSubjects(): HasMany
    {
    return $this->hasMany(ClassSubject::class);
    }
}
