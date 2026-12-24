<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
{
    return $user->hasAnyRole([
        'super_admin',
        'admin_sekolah',
        'kepala_sekolah',
        'guru',
    ]) && $user->hasPermission('students.view');
}

    public function view(User $user, Student $student): bool
    {
        // Admin dan Kepala Sekolah dapat melihat seluruh data siswa
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah', 'kepala_sekolah'])
            && $user->hasPermission('students.view')
        ) {
            return true;
        }

        // Siswa hanya dapat melihat data dirinya sendiri
        if ($student->user_id === $user->id) {
            return true;
        }

        // Orang tua hanya dapat melihat data anaknya sendiri
        if (
            $user->parentRecord()
                ->whereHas('students', function ($query) use ($student) {
                    $query->where('students.id', $student->id);
                })
                ->exists()
        ) {
            return true;
        }

        // Guru hanya dapat melihat siswa dari kelas yang dia ajar
        $teacher = $user->teacher;

        if ($teacher && $user->hasPermission('students.view')) {
            return $student->enrollments()
                ->whereHas('classSection', function ($query) use ($teacher) {
                    $query->where('homeroom_teacher_id', $teacher->id)
                        ->orWhereHas('classSubjects', function ($subQuery) use ($teacher) {
                            $subQuery->where('teacher_id', $teacher->id);
                        });
                })
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('students.create');
    }

    public function update(User $user, Student $student): bool
{
    return $user->hasAnyRole([
        'super_admin',
        'admin_sekolah',
    ]) && $user->hasPermission('students.update');
}

public function delete(User $user, Student $student): bool
{
    return $user->hasAnyRole([
        'super_admin',
        'admin_sekolah',
    ]) && $user->hasPermission('students.delete');
}
}
