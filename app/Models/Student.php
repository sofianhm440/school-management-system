<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'student_number',
        'national_student_number',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'religion',
        'address',
        'phone',
        'photo',
        'admission_date',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parents(): BelongsToMany
    {
    return $this->belongsToMany(ParentRecord::class, 'student_parents', 'student_id', 'parent_id')
        ->withPivot([
            'relationship',
            'is_primary',
            'is_emergency_contact',
        ])
        ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
    return $this->hasMany(StudentEnrollment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function schoolDocuments(): HasMany
    {
        return $this->hasMany(SchoolDocument::class);
    }
}
