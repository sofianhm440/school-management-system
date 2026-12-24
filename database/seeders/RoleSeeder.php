<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin',
                'description' => 'Memiliki akses penuh ke seluruh sistem.',
            ],
            [
                'name' => 'admin_sekolah',
                'display_name' => 'Admin Sekolah',
                'description' => 'Mengelola administrasi sekolah.',
            ],
            [
                'name' => 'kepala_sekolah',
                'display_name' => 'Kepala Sekolah',
                'description' => 'Memantau dan mengawasi kegiatan sekolah.',
            ],
            [
                'name' => 'guru',
                'display_name' => 'Guru',
                'description' => 'Mengelola kegiatan pembelajaran.',
            ],
            [
                'name' => 'siswa',
                'display_name' => 'Siswa',
                'description' => 'Mengakses kegiatan pembelajaran.',
            ],
            [
                'name' => 'orang_tua',
                'display_name' => 'Orang Tua',
                'description' => 'Memantau perkembangan anak.',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}