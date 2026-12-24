<?php

namespace App\Policies;

use App\Models\GalleryAlbum;
use App\Models\User;

class GalleryAlbumPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('gallery.view');
    }

    public function view(User $user, GalleryAlbum $galleryAlbum): bool
    {
        return $user->hasPermission('gallery.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('gallery.create');
    }

    public function update(User $user, GalleryAlbum $galleryAlbum): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('gallery.update');
    }

    public function delete(User $user, GalleryAlbum $galleryAlbum): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('gallery.delete');
    }
}