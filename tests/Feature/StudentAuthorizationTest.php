<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithPermission(
        string $roleName,
        string $permissionName
    ): User {
        $user = User::factory()->create();

        $role = Role::create([
            'name' => $roleName,
            'display_name' => $roleName,
        ]);

        $permission = Permission::create([
            'name' => $permissionName,
            'display_name' => $permissionName,
            'module' => 'students',
        ]);

        $user->roles()->attach($role);
        $role->permissions()->attach($permission);

        return $user;
    }

    public function test_admin_sekolah_can_access_students(): void
    {
        $user = $this->createUserWithPermission(
            'admin_sekolah',
            'students.view'
        );

        $response = $this->actingAs($user)->get('/api/students');

        $response->assertOk();
    }

    public function test_guru_can_access_students(): void
    {
        $user = $this->createUserWithPermission(
            'guru',
            'students.view'
        );

        $user->teacher()->create([
            'employee_number' => 'GURU-001',
            'full_name' => 'Guru Percobaan',
            'gender' => 'male',
            'hire_date' => '2026-01-01',
        ]);

        $response = $this->actingAs($user)->getJson('/api/students');

        $response->assertOk();
    }

    public function test_student_cannot_access_students_list(): void
    {
        $user = $this->createUserWithPermission(
            'siswa',
            'students.view'
        );

        $response = $this->actingAs($user)->get('/api/students');

        $response->assertForbidden();
    }
}
