<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassLevel extends Model
{
    protected $fillable = [
        'name',
        'level_number',
    ];

    public function classSections(): HasMany
    {
        return $this->hasMany(ClassSection::class);
    }
}
