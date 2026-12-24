<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('news.view');
    }

    public function view(User $user, News $news): bool
    {
        return $user->hasPermission('news.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('news.create');
    }

    public function update(User $user, News $news): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('news.update');
    }

    public function delete(User $user, News $news): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('news.delete');
    }
}
