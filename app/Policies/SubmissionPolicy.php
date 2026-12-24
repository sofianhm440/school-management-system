<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('submissions.view');
    }

    public function view(User $user, Submission $submission): bool
    {
        // Admin dapat melihat semua submission
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('submissions.view')
        ) {
            return true;
        }

        // Siswa hanya melihat submission miliknya sendiri
        if (
            $submission->studentEnrollment?->student?->user_id === $user->id
            && $user->hasPermission('submissions.view')
        ) {
            return true;
        }

        // Guru hanya melihat submission dari tugas yang dia buat
        $teacher = $user->teacher;

        if (
            $teacher &&
            $user->hasPermission('submissions.view') &&
            $submission->assignment?->teacher_id === $teacher->id
        ) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('siswa')
            && $user->hasPermission('submissions.create')
            && $user->student !== null;
    }

    public function update(User $user, Submission $submission): bool
    {
        // Guru hanya boleh mengubah submission dari tugasnya
        $teacher = $user->teacher;

        return $teacher !== null
            && $user->hasPermission('submissions.update')
            && $submission->assignment?->teacher_id === $teacher->id;
    }

    public function delete(User $user, Submission $submission): bool
    {
        // Penghapusan submission dibatasi untuk admin
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('submissions.delete');
    }
}
