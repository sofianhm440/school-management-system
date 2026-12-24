<?php

namespace App\Policies;

use App\Models\ClassLevel;
use App\Models\User;

class ClassLevelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('class_levels.view');
    }

    public function view(User $user, ClassLevel $classLevel): bool
    {
        return $user->hasPermission('class_levels.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('class_levels.create');
    }

    public function update(User $user, ClassLevel $classLevel): bool
    {
        return $user->hasPermission('class_levels.update');
    }

    public function delete(User $user, ClassLevel $classLevel): bool
    {
        return $user->hasPermission('class_levels.delete');
    }
}