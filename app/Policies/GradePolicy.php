<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\User;

class GradePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('grades.view');
    }

    public function view(User $user, Grade $grade): bool
    {
        // Admin dan Kepala Sekolah dapat melihat semua nilai
        if (
            $user->hasAnyRole([
                'super_admin',
                'admin_sekolah',
                'kepala_sekolah',
            ]) && $user->hasPermission('grades.view')
        ) {
            return true;
        }

        // Siswa hanya dapat melihat nilai miliknya
        if (
            $grade->studentEnrollment?->student?->user_id === $user->id
        ) {
            return true;
        }

        // Orang tua hanya dapat melihat nilai anaknya
        if (
            $user->parentRecord()
                ->whereHas('students', function ($query) use ($grade) {
                    $query->where(
                        'students.id',
                        $grade->studentEnrollment?->student_id
                    );
                })
                ->exists()
        ) {
            return true;
        }

        // Guru hanya dapat melihat nilai dari penugasan mengajarnya
        $teacher = $user->teacher;

        if (
            $teacher &&
            $user->hasPermission('grades.view') &&
            $grade->classSubject?->teacher_id === $teacher->id
        ) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('grades.create');
    }

    public function update(User $user, Grade $grade): bool
    {
        $teacher = $user->teacher;

        return $user->hasPermission('grades.update')
            && $teacher !== null
            && $grade->classSubject?->teacher_id === $teacher->id;
    }

    public function delete(User $user, Grade $grade): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('grades.delete');
    }
}