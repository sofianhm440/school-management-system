<?php

namespace App\Policies;

use App\Models\StaffAttendance;
use App\Models\User;

class StaffAttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('staff_attendance.view');
    }

    public function view(User $user, StaffAttendance $attendance): bool
    {
        // Admin dan Kepala Sekolah dapat melihat semua absensi
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah', 'kepala_sekolah'])
            && $user->hasPermission('staff_attendance.view')
        ) {
            return true;
        }

        // Guru hanya melihat absensinya sendiri
        $teacher = $user->teacher;

        return $teacher !== null
            && $attendance->teacher_id === $teacher->id
            && $user->hasPermission('staff_attendance.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('staff_attendance.create');
    }

    public function update(User $user, StaffAttendance $attendance): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('staff_attendance.update');
    }

    public function delete(User $user, StaffAttendance $attendance): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('staff_attendance.delete');
    }
}