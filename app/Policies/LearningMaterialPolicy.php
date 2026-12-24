<?php

namespace App\Policies;

use App\Models\LearningMaterial;
use App\Models\User;

class LearningMaterialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('learning_materials.view');
    }

    public function view(User $user, LearningMaterial $learningMaterial): bool
    {
        // Admin dan Kepala Sekolah
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah', 'kepala_sekolah'])
            && $user->hasPermission('learning_materials.view')
        ) {
            return true;
        }

        // Guru hanya melihat materi miliknya
        $teacher = $user->teacher;

        if (
            $teacher &&
            $user->hasPermission('learning_materials.view') &&
            $learningMaterial->teacher_id === $teacher->id
        ) {
            return true;
        }

        // Siswa hanya melihat materi terpublikasi di kelasnya
        if (
            $user->student &&
            $user->hasPermission('learning_materials.view') &&
            $learningMaterial->is_published
        ) {
            return $user->student->enrollments()
                ->where(
                    'class_section_id',
                    $learningMaterial->classSubject?->class_section_id
                )
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        $isAdmin = $user->hasAnyRole(['super_admin', 'admin_sekolah']);
        $isTeacher = $user->teacher !== null;

        return $user->hasPermission('learning_materials.create')
            && ($isAdmin || $isTeacher);
    }

    public function update(User $user, LearningMaterial $learningMaterial): bool
    {
        $isAdmin = $user->hasAnyRole(['super_admin', 'admin_sekolah']);
        $teacher = $user->teacher;

        return $user->hasPermission('learning_materials.update')
            && (
                $isAdmin ||
                ($teacher !== null && $learningMaterial->teacher_id === $teacher->id)
            );
    }

    public function delete(User $user, LearningMaterial $learningMaterial): bool
    {
        $isAdmin = $user->hasAnyRole(['super_admin', 'admin_sekolah']);
        $teacher = $user->teacher;

        return $user->hasPermission('learning_materials.delete')
            && (
                $isAdmin ||
                ($teacher !== null && $learningMaterial->teacher_id === $teacher->id)
            );
    }
}
