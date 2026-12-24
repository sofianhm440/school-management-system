<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Student;

class StudentAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdmin(): User
    {
        $user = User::factory()->create();

        $role = Role::create([
            'name' => 'admin_sekolah',
            'display_name' => 'Admin Sekolah',
        ]);

        $permissions = [
            'attendance.view',
            'attendance.create',
            'attendance.update',
            'attendance.delete',
        ];

        foreach ($permissions as $permissionName) {
            $permission = Permission::create([
                'name' => $permissionName,
                'display_name' => $permissionName,
                'module' => 'attendance',
            ]);

            $role->permissions()->attach($permission);
        }

        $user->roles()->attach($role);

        return $user;
    }

    public function test_admin_can_view_student_attendances(): void
{
    $user = $this->createAdmin();

    $response = $this->actingAs($user)
        ->getJson('/api/student-attendances');

    $response->assertOk();
}

public function test_admin_can_create_student_attendance(): void
{
    $user = $this->createAdmin();

    $response = $this->actingAs($user)
        ->postJson('/api/student-attendances', [
            // Data akan kita lengkapi setelah membuat relasinya.
        ]);
}
}
