<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]) && $user->hasPermission('audit_logs.view');
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]) && $user->hasPermission('audit_logs.view');
    }
}
