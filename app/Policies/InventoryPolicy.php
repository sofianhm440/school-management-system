<?php

namespace App\Policies;

use App\Models\InventoryItem;
use App\Models\User;

class InventoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
            'kepala_sekolah',
        ]) && $user->hasPermission('inventory.view');
    }

    public function view(User $user, InventoryItem $inventoryItem): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]) && $user->hasPermission('inventory.create');
    }

    public function update(User $user, InventoryItem $inventoryItem): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]) && $user->hasPermission('inventory.update');
    }

    public function delete(User $user, InventoryItem $inventoryItem): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]) && $user->hasPermission('inventory.delete');
    }
}