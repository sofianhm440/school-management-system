<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil seluruh permission
        $allPermissions = Permission::pluck('id');

        // Super Admin: seluruh akses
        Role::where('name', 'super_admin')
            ->firstOrFail()
            ->permissions()
            ->syncWithoutDetaching($allPermissions);

        // Admin Sekolah: seluruh akses operasional
        Role::where('name', 'admin_sekolah')
            ->firstOrFail()
            ->permissions()
            ->syncWithoutDetaching($allPermissions);

        // Kepala Sekolah: monitoring dan laporan
        $principalPermissions = [
            'students.view',
            'teachers.view',
            'parents.view',
            'attendance.view',
            'staff_attendance.view',
            'grades.view',
            'assignments.view',
            'submissions.view',
            'quizzes.view',
            'learning_materials.view',
            'schedules.view',
            'invoices.view',
            'applicants.view',
            'inventory.view',
            'school_documents.view',
            'announcements.view',
            'news.view',
            'gallery.view',
            'school_settings.view',
            'academic_years.view',
            'semesters.view',
            'class_levels.view',
            'class_sections.view',
        ];

        Role::where('name', 'kepala_sekolah')
            ->firstOrFail()
            ->permissions()
            ->syncWithoutDetaching(
                Permission::whereIn('name', $principalPermissions)->pluck('id')
            );

        // Guru: pembelajaran dan kegiatan akademik
        $teacherPermissions = [
            'students.view',
            'attendance.view',
            'academic_years.view',
            'semesters.view',
            'class_levels.view',
            'class_sections.view',
            'attendance.create',
            'attendance.update',
            'grades.view',
            'grades.create',
            'grades.update',
            'assignments.view',
            'assignments.create',
            'assignments.update',
            'assignments.delete',
            'submissions.view',
            'submissions.update',
            'quizzes.view',
            'quizzes.create',
            'quizzes.update',
            'learning_materials.view',
            'learning_materials.create',
            'learning_materials.update',
            'learning_materials.delete',
            'schedules.view',
            'announcements.view',
            'news.view',
            'gallery.view',
        ];

        Role::where('name', 'guru')
            ->firstOrFail()
            ->permissions()
            ->syncWithoutDetaching(
                Permission::whereIn('name', $teacherPermissions)->pluck('id')
            );

        // Siswa: mengakses kegiatan pembelajaran
        $studentPermissions = [
            'grades.view',
            'attendance.view',
            'assignments.view',
            'submissions.view',
            'submissions.create',
            'quizzes.view',
            'learning_materials.view',
            'schedules.view',
            'announcements.view',
            'news.view',
            'gallery.view',
        ];

        Role::where('name', 'siswa')
            ->firstOrFail()
            ->permissions()
            ->syncWithoutDetaching(
                Permission::whereIn('name', $studentPermissions)->pluck('id')
            );

        // Orang Tua: memantau perkembangan anak
        $parentPermissions = [
            'grades.view',
            'attendance.view',
            'schedules.view',
            'invoices.view',
            'announcements.view',
            'news.view',
            'gallery.view',
        ];

        Role::where('name', 'orang_tua')
            ->firstOrFail()
            ->permissions()
            ->syncWithoutDetaching(
                Permission::whereIn('name', $parentPermissions)->pluck('id')
            );
    }
}
