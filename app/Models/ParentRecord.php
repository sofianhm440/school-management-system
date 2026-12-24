<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ParentRecord extends Model
{
    protected $table = 'parents';

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'email',
        'occupation',
        'address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_parents', 'parent_id', 'student_id')
            ->withPivot([
                'relationship',
                'is_primary',
                'is_emergency_contact',
            ])
            ->withTimestamps();
    }
}
