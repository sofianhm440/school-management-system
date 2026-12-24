<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('announcements.view');
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $user->hasPermission('announcements.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('announcements.create');
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('announcements.update');
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('announcements.delete');
    }
}