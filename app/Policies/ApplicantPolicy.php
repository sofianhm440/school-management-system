<?php

namespace App\Policies;

use App\Models\Applicant;
use App\Models\User;

class ApplicantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('applicants.view');
    }

   public function view(User $user, Applicant $applicant): bool
{
    return $user->hasAnyRole([
        'super_admin',
        'admin_sekolah',
        'kepala_sekolah',
    ]) && $user->hasPermission('applicants.view');
}

    public function create(User $user): bool
    {
        return $user->hasPermission('applicants.create');
    }

    public function update(User $user, Applicant $applicant): bool
    {
        return $user->hasPermission('applicants.update');
    }

    public function delete(User $user, Applicant $applicant): bool
    {
        return $user->hasPermission('applicants.delete');
    }
}
