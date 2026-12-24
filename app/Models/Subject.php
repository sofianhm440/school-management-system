<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function classSections(): BelongsToMany
    {
    return $this->belongsToMany(ClassSection::class, 'class_subjects')
        ->withPivot('teacher_id')
        ->withTimestamps();
    }

    public function classSubjects(): HasMany
    {
    return $this->hasMany(ClassSubject::class);
    }

    public function assignments(): HasMany
    {
    return $this->hasMany(Assignment::class);
    }
}
