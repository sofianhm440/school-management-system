<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
    // Students
    ['name' => 'students.view', 'display_name' => 'Melihat Siswa', 'module' => 'students'],
    ['name' => 'students.create', 'display_name' => 'Menambah Siswa', 'module' => 'students'],
    ['name' => 'students.update', 'display_name' => 'Mengubah Siswa', 'module' => 'students'],
    ['name' => 'students.delete', 'display_name' => 'Menghapus Siswa', 'module' => 'students'],

    // Teachers
    ['name' => 'teachers.view', 'display_name' => 'Melihat Guru', 'module' => 'teachers'],
    ['name' => 'teachers.create', 'display_name' => 'Menambah Guru', 'module' => 'teachers'],
    ['name' => 'teachers.update', 'display_name' => 'Mengubah Guru', 'module' => 'teachers'],
    ['name' => 'teachers.delete', 'display_name' => 'Menghapus Guru', 'module' => 'teachers'],

    // Parents
    ['name' => 'parents.view', 'display_name' => 'Melihat Orang Tua', 'module' => 'parents'],
    ['name' => 'parents.create', 'display_name' => 'Menambah Orang Tua', 'module' => 'parents'],
    ['name' => 'parents.update', 'display_name' => 'Mengubah Orang Tua', 'module' => 'parents'],
    ['name' => 'parents.delete', 'display_name' => 'Menghapus Orang Tua', 'module' => 'parents'],

        // Academic Management
    ['name' => 'academic_years.view', 'display_name' => 'Melihat Tahun Ajaran', 'module' => 'academic_years'],
    ['name' => 'academic_years.create', 'display_name' => 'Menambah Tahun Ajaran', 'module' => 'academic_years'],
    ['name' => 'academic_years.update', 'display_name' => 'Mengubah Tahun Ajaran', 'module' => 'academic_years'],
    ['name' => 'academic_years.delete', 'display_name' => 'Menghapus Tahun Ajaran', 'module' => 'academic_years'],

    ['name' => 'semesters.view', 'display_name' => 'Melihat Semester', 'module' => 'semesters'],
    ['name' => 'semesters.create', 'display_name' => 'Menambah Semester', 'module' => 'semesters'],
    ['name' => 'semesters.update', 'display_name' => 'Mengubah Semester', 'module' => 'semesters'],
    ['name' => 'semesters.delete', 'display_name' => 'Menghapus Semester', 'module' => 'semesters'],

    ['name' => 'class_levels.view', 'display_name' => 'Melihat Tingkat Kelas', 'module' => 'class_levels'],
    ['name' => 'class_levels.create', 'display_name' => 'Menambah Tingkat Kelas', 'module' => 'class_levels'],
    ['name' => 'class_levels.update', 'display_name' => 'Mengubah Tingkat Kelas', 'module' => 'class_levels'],
    ['name' => 'class_levels.delete', 'display_name' => 'Menghapus Tingkat Kelas', 'module' => 'class_levels'],

    ['name' => 'class_sections.view', 'display_name' => 'Melihat Rombongan Kelas', 'module' => 'class_sections'],
    ['name' => 'class_sections.create', 'display_name' => 'Menambah Rombongan Kelas', 'module' => 'class_sections'],
    ['name' => 'class_sections.update', 'display_name' => 'Mengubah Rombongan Kelas', 'module' => 'class_sections'],
    ['name' => 'class_sections.delete', 'display_name' => 'Menghapus Rombongan Kelas', 'module' => 'class_sections'],

    // Attendance
    ['name' => 'attendance.view', 'display_name' => 'Melihat Absensi', 'module' => 'attendance'],
    ['name' => 'attendance.create', 'display_name' => 'Mencatat Absensi', 'module' => 'attendance'],
    ['name' => 'attendance.update', 'display_name' => 'Mengubah Absensi', 'module' => 'attendance'],
    ['name' => 'attendance.delete', 'display_name' => 'Menghapus Absensi', 'module' => 'attendance'],

    ['name' => 'staff_attendance.view', 'display_name' => 'Melihat Absensi Staf', 'module' => 'staff_attendance'],
    ['name' => 'staff_attendance.create', 'display_name' => 'Mencatat Absensi Staf', 'module' => 'staff_attendance'],
    ['name' => 'staff_attendance.update', 'display_name' => 'Mengubah Absensi Staf', 'module' => 'staff_attendance'],
    ['name' => 'staff_attendance.delete', 'display_name' => 'Menghapus Absensi Staf', 'module' => 'staff_attendance'],

    // Grades
    ['name' => 'grades.view', 'display_name' => 'Melihat Nilai', 'module' => 'grades'],
    ['name' => 'grades.create', 'display_name' => 'Menambah Nilai', 'module' => 'grades'],
    ['name' => 'grades.update', 'display_name' => 'Mengubah Nilai', 'module' => 'grades'],
    ['name' => 'grades.delete', 'display_name' => 'Menghapus Nilai', 'module' => 'grades'],

    // Assignments
    ['name' => 'assignments.view', 'display_name' => 'Melihat Tugas', 'module' => 'assignments'],
    ['name' => 'assignments.create', 'display_name' => 'Membuat Tugas', 'module' => 'assignments'],
    ['name' => 'assignments.update', 'display_name' => 'Mengubah Tugas', 'module' => 'assignments'],
    ['name' => 'assignments.delete', 'display_name' => 'Menghapus Tugas', 'module' => 'assignments'],

    // Submissions
    ['name' => 'submissions.view', 'display_name' => 'Melihat Pengumpulan', 'module' => 'submissions'],
    ['name' => 'submissions.create', 'display_name' => 'Mengumpulkan Tugas', 'module' => 'submissions'],
    ['name' => 'submissions.update', 'display_name' => 'Mengubah Pengumpulan', 'module' => 'submissions'],
    ['name' => 'submissions.delete', 'display_name' => 'Menghapus Pengumpulan', 'module' => 'submissions'],

    // Quizzes
    ['name' => 'quizzes.view', 'display_name' => 'Melihat Ujian', 'module' => 'quizzes'],
    ['name' => 'quizzes.create', 'display_name' => 'Membuat Ujian', 'module' => 'quizzes'],
    ['name' => 'quizzes.update', 'display_name' => 'Mengubah Ujian', 'module' => 'quizzes'],
    ['name' => 'quizzes.delete', 'display_name' => 'Menghapus Ujian', 'module' => 'quizzes'],

    // Learning Materials
    ['name' => 'learning_materials.view', 'display_name' => 'Melihat Materi', 'module' => 'learning_materials'],
    ['name' => 'learning_materials.create', 'display_name' => 'Menambah Materi', 'module' => 'learning_materials'],
    ['name' => 'learning_materials.update', 'display_name' => 'Mengubah Materi', 'module' => 'learning_materials'],
    ['name' => 'learning_materials.delete', 'display_name' => 'Menghapus Materi', 'module' => 'learning_materials'],

    // Schedules
    ['name' => 'schedules.view', 'display_name' => 'Melihat Jadwal', 'module' => 'schedules'],
    ['name' => 'schedules.create', 'display_name' => 'Membuat Jadwal', 'module' => 'schedules'],
    ['name' => 'schedules.update', 'display_name' => 'Mengubah Jadwal', 'module' => 'schedules'],
    ['name' => 'schedules.delete', 'display_name' => 'Menghapus Jadwal', 'module' => 'schedules'],

    // Invoices
    ['name' => 'invoices.view', 'display_name' => 'Melihat Tagihan', 'module' => 'invoices'],
    ['name' => 'invoices.create', 'display_name' => 'Membuat Tagihan', 'module' => 'invoices'],
    ['name' => 'invoices.update', 'display_name' => 'Mengubah Tagihan', 'module' => 'invoices'],
    ['name' => 'invoices.delete', 'display_name' => 'Menghapus Tagihan', 'module' => 'invoices'],

    // Applicants
    ['name' => 'applicants.view', 'display_name' => 'Melihat Pendaftar', 'module' => 'applicants'],
    ['name' => 'applicants.create', 'display_name' => 'Menambah Pendaftar', 'module' => 'applicants'],
    ['name' => 'applicants.update', 'display_name' => 'Mengubah Pendaftar', 'module' => 'applicants'],
    ['name' => 'applicants.delete', 'display_name' => 'Menghapus Pendaftar', 'module' => 'applicants'],

    // Inventory
    ['name' => 'inventory.view', 'display_name' => 'Melihat Inventaris', 'module' => 'inventory'],
    ['name' => 'inventory.create', 'display_name' => 'Menambah Inventaris', 'module' => 'inventory'],
    ['name' => 'inventory.update', 'display_name' => 'Mengubah Inventaris', 'module' => 'inventory'],
    ['name' => 'inventory.delete', 'display_name' => 'Menghapus Inventaris', 'module' => 'inventory'],

    // School Documents
    ['name' => 'school_documents.view', 'display_name' => 'Melihat Dokumen', 'module' => 'school_documents'],
    ['name' => 'school_documents.create', 'display_name' => 'Menambah Dokumen', 'module' => 'school_documents'],
    ['name' => 'school_documents.update', 'display_name' => 'Mengubah Dokumen', 'module' => 'school_documents'],
    ['name' => 'school_documents.delete', 'display_name' => 'Menghapus Dokumen', 'module' => 'school_documents'],

    // Announcements
    ['name' => 'announcements.view', 'display_name' => 'Melihat Pengumuman', 'module' => 'announcements'],
    ['name' => 'announcements.create', 'display_name' => 'Membuat Pengumuman', 'module' => 'announcements'],
    ['name' => 'announcements.update', 'display_name' => 'Mengubah Pengumuman', 'module' => 'announcements'],
    ['name' => 'announcements.delete', 'display_name' => 'Menghapus Pengumuman', 'module' => 'announcements'],

    // News
    ['name' => 'news.view', 'display_name' => 'Melihat Berita', 'module' => 'news'],
    ['name' => 'news.create', 'display_name' => 'Membuat Berita', 'module' => 'news'],
    ['name' => 'news.update', 'display_name' => 'Mengubah Berita', 'module' => 'news'],
    ['name' => 'news.delete', 'display_name' => 'Menghapus Berita', 'module' => 'news'],

    // Gallery
    ['name' => 'gallery.view', 'display_name' => 'Melihat Galeri', 'module' => 'gallery'],
    ['name' => 'gallery.create', 'display_name' => 'Membuat Album', 'module' => 'gallery'],
    ['name' => 'gallery.update', 'display_name' => 'Mengubah Album', 'module' => 'gallery'],
    ['name' => 'gallery.delete', 'display_name' => 'Menghapus Album', 'module' => 'gallery'],

    // School Settings
    ['name' => 'school_settings.view', 'display_name' => 'Melihat Pengaturan Sekolah', 'module' => 'school_settings'],
    ['name' => 'school_settings.create', 'display_name' => 'Membuat Pengaturan Sekolah', 'module' => 'school_settings'],
    ['name' => 'school_settings.update', 'display_name' => 'Mengubah Pengaturan Sekolah', 'module' => 'school_settings'],
    ['name' => 'school_settings.delete', 'display_name' => 'Menghapus Pengaturan Sekolah', 'module' => 'school_settings'],

    // Audit Logs
    ['name' => 'audit_logs.view', 'display_name' => 'Melihat Audit Log', 'module' => 'audit_logs'],
];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }
    }
}