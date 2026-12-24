<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\User;

class SchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('schedules.view');
    }

    public function view(User $user, Schedule $schedule): bool
    {
        // Admin dan Kepala Sekolah dapat melihat semua jadwal
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah', 'kepala_sekolah'])
            && $user->hasPermission('schedules.view')
        ) {
            return true;
        }

        // Guru hanya melihat jadwal mata pelajaran yang dia ajar
        $teacher = $user->teacher;

        if (
            $teacher &&
            $user->hasPermission('schedules.view') &&
            $schedule->classSubject?->teacher_id === $teacher->id
        ) {
            return true;
        }

        // Siswa hanya melihat jadwal kelasnya
        if (
            $user->student &&
            $user->hasPermission('schedules.view')
        ) {
            return $user->student->enrollments()
                ->where(
                    'class_section_id',
                    $schedule->classSubject?->class_section_id
                )
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('schedules.create');
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('schedules.update');
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('schedules.delete');
    }
}
