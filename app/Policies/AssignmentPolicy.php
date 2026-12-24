<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('assignments.view');
    }

    public function view(User $user, Assignment $assignment): bool
    {
        // Admin dan Kepala Sekolah
        if (
            $user->hasAnyRole([
                'super_admin',
                'admin_sekolah',
                'kepala_sekolah',
            ]) && $user->hasPermission('assignments.view')
        ) {
            return true;
        }

        // Guru hanya melihat tugas miliknya sendiri
        $teacher = $user->teacher;

        if (
            $teacher &&
            $user->hasPermission('assignments.view') &&
            $assignment->teacher_id === $teacher->id
        ) {
            return true;
        }

        // Siswa hanya melihat tugas yang dipublikasikan
        // untuk kelas tempat dia terdaftar
        if (
            $user->student &&
            $user->hasPermission('assignments.view') &&
            $assignment->is_published
        ) {
            return $user->student->enrollments()
                ->where(
                    'class_section_id',
                    $assignment->classSubject?->class_section_id
                )
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        $isAdmin = $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]);

        $isTeacher = $user->teacher !== null;

        return $user->hasPermission('assignments.create')
            && ($isAdmin || $isTeacher);
    }

    public function update(User $user, Assignment $assignment): bool
    {
        $isAdmin = $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]);

        $teacher = $user->teacher;

        return $user->hasPermission('assignments.update')
            && (
                $isAdmin ||
                ($teacher !== null &&
                 $assignment->teacher_id === $teacher->id)
            );
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        $isAdmin = $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
        ]);

        $teacher = $user->teacher;

        return $user->hasPermission('assignments.delete')
            && (
                $isAdmin ||
                ($teacher !== null &&
                 $assignment->teacher_id === $teacher->id)
            );
    }
}