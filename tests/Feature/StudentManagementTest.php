<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create();

        $role = Role::Create([
            'name' => 'admin_sekolah',
            'display_name' => 'Admin Sekolah',
        ]);

        $permissions = [
            'students.view',
            'students.create',
            'students.update',
            'students.delete',
        ];

        foreach ($permissions as $permissionName) {
            $permission = Permission::create([
                'name' => $permissionName,
                'display_name' => $permissionName,
                'module' => 'students',
            ]);

           $role->permissions()->attach($permission);
        }

        $user->roles()->attach($role);

        return $user;
    }

    public function test_admin_can_create_student(): void
    {
        $this->withoutExceptionHandling();

        $user = $this->createAdmin();

        $response = $this->actingAs($user)->postJson('/api/students', [
            'student_number' => 'STD-001',
            'national_student_number' => '1234567890',
            'full_name' => 'Budi Santoso',
            'gender' => 'male',
            'birth_place' => 'Jakarta',
            'birth_date' => '2010-05-20',
            'religion' => 'Islam',
            'address' => 'Jakarta Selatan',
            'phone' => '08123456789',
            'admission_date' => '2026-07-01',
            'status' => 'active',
        ]);

        $this->assertSame(
    201,
    $response->status(),
    'HTTP Status: ' . $response->status() .
    ' | Response: ' . $response->getContent()
);

        $this->assertDatabaseHas('students', [
            'student_number' => 'STD-001',
            'full_name' => 'Budi Santoso',
        ]);
    }

    public function test_admin_can_view_student_detail(): void
{
    $user = $this->createAdmin();

    $student = \App\Models\Student::create([
        'student_number' => 'STD-002',
        'full_name' => 'Andi Saputra',
        'gender' => 'male',
        'birth_place' => 'Jakarta',
        'birth_date' => '2010-08-15',
        'religion' => 'Islam',
        'address' => 'Jakarta Timur',
        'phone' => '081234567890',
        'admission_date' => '2026-07-01',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)
        ->getJson('/api/students/' . $student->id);

    $response->assertOk();

    $response->assertJsonPath('data.full_name', 'Andi Saputra');
}

public function test_admin_can_update_student(): void
{
    $user = $this->createAdmin();

    $student = \App\Models\Student::create([
        'student_number' => 'STD-003',
        'full_name' => 'Budi Santoso',
        'gender' => 'male',
        'birth_place' => 'Jakarta',
        'birth_date' => '2010-05-20',
        'religion' => 'Islam',
        'address' => 'Jakarta Selatan',
        'phone' => '08123456789',
        'admission_date' => '2026-07-01',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)
        ->putJson('/api/students/' . $student->id, [
            'full_name' => 'Budi Santoso Updated',
            'address' => 'Jakarta Timur',
        ]);

    $response->assertOk();

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'full_name' => 'Budi Santoso Updated',
        'address' => 'Jakarta Timur',
    ]);
}

public function test_admin_can_delete_student(): void
{
    $user = $this->createAdmin();

    $student = \App\Models\Student::create([
        'student_number' => 'STD-004',
        'full_name' => 'Dewi Anggraini',
        'gender' => 'female',
        'birth_place' => 'Jakarta',
        'birth_date' => '2010-03-12',
        'religion' => 'Islam',
        'address' => 'Jakarta Barat',
        'phone' => '08123456789',
        'admission_date' => '2026-07-01',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)
        ->deleteJson('/api/students/' . $student->id);

    $response->assertOk();

    $this->assertDatabaseMissing('students', [
        'id' => $student->id,
    ]);
}


public function test_admin_can_create_student_with_parent(): void
{
    $user = $this->createAdmin();

    $parent = \App\Models\ParentRecord::create([
        'full_name' => 'Ahmad Santoso',
        'phone' => '081234567890',
        'email' => 'ahmad@example.com',
        'occupation' => 'Wiraswasta',
        'address' => 'Jakarta Selatan',
    ]);

    $response = $this->actingAs($user)->postJson('/api/students', [
        'student_number' => 'STD-005',
        'full_name' => 'Rizky Santoso',
        'gender' => 'male',
        'birth_place' => 'Jakarta',
        'birth_date' => '2010-06-15',
        'religion' => 'Islam',
        'address' => 'Jakarta Selatan',
        'phone' => '08123456789',
        'admission_date' => '2026-07-01',
        'status' => 'active',

        'parents' => [
            [
                'parent_id' => $parent->id,
                'relationship' => 'father',
                'is_primary' => true,
                'is_emergency_contact' => true,
            ],
        ],
    ]);

    $response->assertCreated();

    $student = \App\Models\Student::where(
        'student_number',
        'STD-005'
    )->firstOrFail();

    $this->assertDatabaseHas('student_parents', [
        'student_id' => $student->id,
        'parent_id' => $parent->id,
        'relationship' => 'father',
        'is_primary' => 1,
        'is_emergency_contact' => 1,
    ]);
}


public function test_admin_can_update_student_parents(): void
{
    $user = $this->createAdmin();

    $father = \App\Models\ParentRecord::create([
        'full_name' => 'Ahmad Santoso',
        'phone' => '081111111111',
    ]);

    $mother = \App\Models\ParentRecord::create([
        'full_name' => 'Siti Aminah',
        'phone' => '082222222222',
    ]);

    $student = \App\Models\Student::create([
        'student_number' => 'STD-006',
        'full_name' => 'Rizky Santoso',
        'gender' => 'male',
        'birth_place' => 'Jakarta',
        'birth_date' => '2010-06-15',
        'religion' => 'Islam',
        'address' => 'Jakarta Selatan',
        'phone' => '08123456789',
        'admission_date' => '2026-07-01',
        'status' => 'active',
    ]);

    // Hubungkan siswa dengan ayah terlebih dahulu.
    $student->parents()->attach($father->id, [
        'relationship' => 'father',
        'is_primary' => true,
        'is_emergency_contact' => true,
    ]);

    // Ganti relasi ayah menjadi ibu melalui API.
    $response = $this->actingAs($user)
        ->putJson('/api/students/' . $student->id, [
            'parents' => [
                [
                    'parent_id' => $mother->id,
                    'relationship' => 'mother',
                    'is_primary' => true,
                    'is_emergency_contact' => true,
                ],
            ],
        ]);

    $response->assertOk();

    // Pastikan relasi ayah sudah dilepas.
    $this->assertDatabaseMissing('student_parents', [
        'student_id' => $student->id,
        'parent_id' => $father->id,
    ]);

    // Pastikan relasi ibu sudah tersimpan.
    $this->assertDatabaseHas('student_parents', [
        'student_id' => $student->id,
        'parent_id' => $mother->id,
        'relationship' => 'mother',
        'is_primary' => 1,
        'is_emergency_contact' => 1,
    ]);
}


public function test_admin_can_remove_student_parents(): void
{
    $user = $this->createAdmin();

    $parent = \App\Models\ParentRecord::create([
        'full_name' => 'Ahmad Santoso',
        'phone' => '081111111111',
    ]);

    $student = \App\Models\Student::create([
        'student_number' => 'STD-007',
        'full_name' => 'Rizky Santoso',
        'gender' => 'male',
        'birth_place' => 'Jakarta',
        'birth_date' => '2010-06-15',
        'religion' => 'Islam',
        'address' => 'Jakarta Selatan',
        'phone' => '08123456789',
        'admission_date' => '2026-07-01',
        'status' => 'active',
    ]);

    $student->parents()->attach($parent->id, [
        'relationship' => 'father',
        'is_primary' => true,
        'is_emergency_contact' => true,
    ]);

    $response = $this->actingAs($user)
        ->putJson('/api/students/' . $student->id, [
            'parents' => [],
        ]);

    $response->assertOk();

    $this->assertDatabaseMissing('student_parents', [
        'student_id' => $student->id,
        'parent_id' => $parent->id,
    ]);
}


public function test_student_parents_remain_unchanged_when_parents_field_is_omitted(): void
{
    $user = $this->createAdmin();

    $parent = \App\Models\ParentRecord::create([
        'full_name' => 'Ahmad Santoso',
        'phone' => '081111111111',
    ]);

    $student = \App\Models\Student::create([
        'student_number' => 'STD-008',
        'full_name' => 'Rizky Santoso',
        'gender' => 'male',
        'birth_place' => 'Jakarta',
        'birth_date' => '2010-06-15',
        'religion' => 'Islam',
        'address' => 'Jakarta Selatan',
        'phone' => '08123456789',
        'admission_date' => '2026-07-01',
        'status' => 'active',
    ]);

    $student->parents()->attach($parent->id, [
        'relationship' => 'father',
        'is_primary' => true,
        'is_emergency_contact' => true,
    ]);

    $response = $this->actingAs($user)
        ->putJson('/api/students/' . $student->id, [
            'address' => 'Jakarta Timur',
        ]);

    $response->assertOk();

    $this->assertDatabaseHas('student_parents', [
        'student_id' => $student->id,
        'parent_id' => $parent->id,
        'relationship' => 'father',
    ]);

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'address' => 'Jakarta Timur',
    ]);
}


}
