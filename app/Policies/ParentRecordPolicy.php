<?php

namespace App\Policies;

use App\Models\ParentRecord;
use App\Models\User;

class ParentRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('parents.view');
    }

    public function view(User $user, ParentRecord $parent): bool
{
    // Admin dan Kepala Sekolah dapat melihat semua data orang tua
    if (
        $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
            'kepala_sekolah',
        ])
        && $user->hasPermission('parents.view')
    ) {
        return true;
    }

    // Orang tua hanya dapat melihat profil miliknya sendiri
    return $parent->user_id === $user->id;
}

    public function create(User $user): bool
    {
        return $user->hasPermission('parents.create');
    }

    public function update(User $user, ParentRecord $parent): bool
    {
        return $user->hasPermission('parents.update');
    }

    public function delete(User $user, ParentRecord $parent): bool
    {
        return $user->hasPermission('parents.delete');
    }
}