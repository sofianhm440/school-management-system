<?php

namespace App\Policies;

use App\Models\SchoolSetting;
use App\Models\User;

class SchoolSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
            'kepala_sekolah',
        ]) && $user->hasPermission('school_settings.view');
    }

    public function view(User $user, SchoolSetting $schoolSetting): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
            'kepala_sekolah',
        ]) && $user->hasPermission('school_settings.view');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super_admin')
            && $user->hasPermission('school_settings.create');
    }

    public function update(User $user, SchoolSetting $schoolSetting): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]) && $user->hasPermission('school_settings.update');
    }

    public function delete(User $user, SchoolSetting $schoolSetting): bool
    {
        return $user->hasRole('super_admin')
            && $user->hasPermission('school_settings.delete');
    }
}