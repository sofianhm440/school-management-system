<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('quizzes.view');
    }

    public function view(User $user, Quiz $quiz): bool
    {
        // Admin dapat melihat semua kuis
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah', 'kepala_sekolah'])
            && $user->hasPermission('quizzes.view')
        ) {
            return true;
        }

        // Guru hanya melihat kuis miliknya
        $teacher = $user->teacher;

        if (
            $teacher &&
            $user->hasPermission('quizzes.view') &&
            $quiz->teacher_id === $teacher->id
        ) {
            return true;
        }

        // Siswa hanya melihat kuis terpublikasi di kelasnya
        if (
            $user->student &&
            $user->hasPermission('quizzes.view') &&
            $quiz->is_published
        ) {
            return $user->student->enrollments()
                ->where(
                    'class_section_id',
                    $quiz->classSubject?->class_section_id
                )
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        $isAdmin = $user->hasAnyRole(['super_admin', 'admin_sekolah']);
        $isTeacher = $user->teacher !== null;

        return $user->hasPermission('quizzes.create')
            && ($isAdmin || $isTeacher);
    }

    public function update(User $user, Quiz $quiz): bool
    {
        $isAdmin = $user->hasAnyRole(['super_admin', 'admin_sekolah']);
        $teacher = $user->teacher;

        return $user->hasPermission('quizzes.update')
            && (
                $isAdmin ||
                ($teacher !== null && $quiz->teacher_id === $teacher->id)
            );
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        $isAdmin = $user->hasAnyRole(['super_admin', 'admin_sekolah']);
        $teacher = $user->teacher;

        return $user->hasPermission('quizzes.delete')
            && (
                $isAdmin ||
                ($teacher !== null && $quiz->teacher_id === $teacher->id)
            );
    }
}