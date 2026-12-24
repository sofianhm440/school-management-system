<?php

namespace App\Policies;

use App\Models\StudentAttedance;
use App\Models\User;

class StudentAttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('attendance.view');
    }

    public function view(User $user, StudentAttedance $attendance): bool
    {
        // Admin dan Kepala Sekolah dapat melihat semua absensi
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah', 'kepala_sekolah'])
            && $user->hasPermission('attendance.view')
        ) {
            return true;
        }

        // Siswa hanya melihat absensinya sendiri
        if (
            $attendance->studentEnrollment?->student?->user_id === $user->id
            && $user->hasPermission('attendance.view')
        ) {
            return true;
        }

        // Orang tua hanya melihat absensi anaknya
        if (
            $user->parentRecord()
                ->whereHas('students', function ($query) use ($attendance) {
                    $query->where(
                        'students.id',
                        $attendance->studentEnrollment?->student_id
                    );
                })
                ->exists()
            && $user->hasPermission('attendance.view')
        ) {
            return true;
        }

        // Guru hanya melihat absensi siswa di kelas tanggung jawabnya
        $teacher = $user->teacher;

        if ($teacher && $user->hasPermission('attendance.view')) {
            return $attendance->studentEnrollment?->classSection()
                ->where(function ($query) use ($teacher) {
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
        return $user->hasAnyRole(['super_admin', 'admin_sekolah', 'guru'])
            && $user->hasPermission('attendance.create');
    }

    public function update(User $user, StudentAttedance $attendance): bool
    {
        $teacher = $user->teacher;

        return $user->hasPermission('attendance.update')
            && (
                $user->hasAnyRole(['super_admin', 'admin_sekolah'])
                || (
                    $teacher !== null &&
                    $attendance->studentEnrollment?->classSection()
                        ->where('homeroom_teacher_id', $teacher->id)
                        ->exists()
                )
            );
    }

    public function delete(User $user, StudentAttedance $attendance): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('attendance.delete');
    }
}
