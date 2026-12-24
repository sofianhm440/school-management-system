<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuditLogAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_access_audit_logs(): void
    {
        $user = User::factory()->create();

        $role = Role::firstOrCreate(
            ['name' => 'super_admin'],
            ['display_name' => 'Super Admin']
        );

        $permission = Permission::firstOrCreate(
            ['name' => 'audit_logs.view'],
            [
                'display_name' => 'Melihat Audit Log',
                'module' => 'audit_logs',
            ]
        );

        $user->roles()->attach($role->id);

        $role->permissions()->attach($permission->id);

        $this->actingAs($user)
            ->get('/api/audit-logs')
            ->assertOk();
    }

    public function test_teacher_cannot_access_audit_logs(): void
{
    $user = User::factory()->create();

    $role = Role::firstOrCreate(
        ['name' => 'guru'],
        ['display_name' => 'Guru']
    );

    $user->roles()->attach($role->id);

    $this->actingAs($user)
        ->get('/api/audit-logs')
        ->assertForbidden();
}

public function test_school_admin_can_access_audit_logs(): void
{
    $user = User::factory()->create();

    $role = Role::firstOrCreate(
        ['name' => 'admin_sekolah'],
        ['display_name' => 'Admin Sekolah']
    );

    $permission = Permission::firstOrCreate(
        ['name' => 'audit_logs.view'],
        [
            'display_name' => 'Melihat Audit Log',
            'module' => 'audit_logs',
        ]
    );

    $user->roles()->attach($role->id);
    $role->permissions()->attach($permission->id);

    $this->actingAs($user)
        ->get('/api/audit-logs')
        ->assertOk();
}
}