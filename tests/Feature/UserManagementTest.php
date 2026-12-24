<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\User;
use App\Models\Role;
use Database\Factories\UserFactory;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_user_management(): void
    {
        $response = $this->getJson('/api/users');

        $response->assertUnauthorized();
    }

    public function test_teacher_cannot_access_user_management(): void
{
    $teacherRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $user = User::factory()->create();

    $user->roles()->attach($teacherRole->id);

    $response = $this->actingAs($user)
        ->getJson('/api/users');

    $response->assertForbidden();
}

public function test_school_admin_can_access_user_management(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $user = User::factory()->create();

    $user->roles()->attach($adminRole->id);

    $response = $this->actingAs($user)
        ->getJson('/api/users');

    $response->assertOk();
}

public function test_school_admin_can_create_user(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $teacherRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin)
        ->postJson('/api/users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'role_id' => $teacherRole->id,
        ]);

    $response->assertCreated();

    $this->assertDatabaseHas('users', [
        'name' => 'Budi',
        'email' => 'budi@example.com',
    ]);

    $createdUser = User::where('email', 'budi@example.com')->first();

    $this->assertTrue($createdUser->hasRole('guru'));
}
    public function test_school_admin_cannot_create_super_admin(): void
    {
         $adminRole = Role::create([
            'name' => 'admin_sekolah',
            'display_name' => 'Admin Sekolah',
        ]);

        $superAdminRole = Role::create([
            'name' => 'super_admin',
            'display_name' => 'Super Admin',
        ]);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        $response = $this-> actingAs($admin)
            ->postJson('api/users', [
                'name' => 'Super User',
                'email' => 'superuser@gmail.com',
                'password' => 'password123',
                'role_id' => $superAdminRole->id,
            ]);

            $response->assertForbidden();

            $this->assertDatabaseMissing('users', [
                'email' => 'superuser@gmail.com',
            ]);
    }

    public function test_school_admin_can_update_user(): void
    {
        $adminRole = Role::create([
            'name' => 'admin_sekolah',
            'display_name' => 'Admin Sekolah',
        ]);

        $teacherRole = Role::create([
            'name' => 'guru',
            'display_name' => 'Guru',
        ]);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        $teacher = User::factory()->create([
            'name' => 'Budi',
            'email' => 'budi@gmail.com',
        ]);

        $teacher->roles()->attach($teacherRole->id);

        $response = $this->actingAs($admin)
        ->putJson('api/users/' . $teacher->id, [
            'name' => 'Budi Santoso',
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('users', [
            'id' => $teacher->id,
            'name' => 'Budi Santoso',
        ]);
    }

    public function test_school_admin_cannot_update_super_admin(): void
    {
        $adminRole = Role::create([
            'name' => 'admin_sekolah',
            'display_name' => 'Admin Sekolah',
        ]);

        $superAdminRole = Role::create([
            'name' => 'super_admin',
            'display_name' => 'Super Admin',
        ]);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
        ]);

        $superAdmin->roles()->attach($superAdminRole->id);

        $response = $this->actingAs($admin)
        ->putJson('/api/users/' . $superAdmin->id, [
            'name' => 'Nama Diubah',
        ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('users', [
        'id' => $superAdmin->id,
        'name' => 'Super Admin',
        ]);
    }

    public function test_school_admin_cannot_change_own_role(): void
    {
        $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $superAdminRole = Role::create([
        'name' => 'super_admin',
        'display_name' => 'Super Admin',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin)
        ->putJson('/api/users/' . $admin->id, [
            'role_id' => $superAdminRole->id,
        ]);

    $response->assertForbidden();

    $this->assertTrue($admin->fresh()->hasRole('admin_sekolah'));
    $this->assertFalse($admin->fresh()->hasRole('super_admin'));
    }

    public function test_school_admin_cannot_delete_own_account(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin)
        ->deleteJson('/api/users/' . $admin->id);

    $response->assertStatus(422);

    $this->assertDatabaseHas('users', [
        'id' => $admin->id,
    ]);
}

public function test_school_admin_cannot_delete_super_admin(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $superAdminRole = Role::create([
        'name' => 'super_admin',
        'display_name' => 'Super Admin',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $superAdmin = User::factory()->create();
    $superAdmin->roles()->attach($superAdminRole->id);

    $response = $this->actingAs($admin)
        ->deleteJson('/api/users/' . $superAdmin->id);

    $response->assertForbidden();

    $this->assertDatabaseHas('users', [
        'id' => $superAdmin->id,
    ]);
}

public function test_school_admin_can_delete_regular_user(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->deleteJson('/api/users/' . $guru->id);

    $response->assertOk();

    $this->assertDatabaseMissing('users', [
        'id' => $guru->id,
    ]);
}

public function test_school_admin_can_view_user_detail(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create([
        'name' => 'Budi Santoso',
    ]);
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->getJson('/api/users/' . $guru->id);

    $response->assertOk()
        ->assertJsonPath('name', 'Budi Santoso')
        ->assertJsonPath('roles.0.name', 'guru');
}

public function test_school_admin_cannot_create_user_with_duplicate_email(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    User::factory()->create([
        'email' => 'existing@test.com',
    ]);

    $response = $this->actingAs($admin)
        ->postJson('/api/users', [
            'name' => 'User Baru',
            'email' => 'existing@test.com',
            'password' => 'password123',
            'role_id' => $adminRole->id,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('email');
}

public function test_school_admin_cannot_create_user_with_empty_required_fields(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin)
        ->postJson('/api/users', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([
            'name',
            'email',
            'password',
            'role_id',
        ]);
}

public function test_school_admin_cannot_create_user_with_invalid_role(): void
{
        $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/users', [
            'name' => 'User Percobaan',
            'email' => 'percobaan@test.com',
            'password' => 'password123',
            'role_id' => 9999,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('role_id');
}

public function test_school_admin_cannot_create_user_with_short_password(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin)
        ->postJson('/api/users', [
            'name' => 'Guru Baru',
            'email' => 'guru@example.com',
            'password' => '123',
            'role_id' => $guruRole->id,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('password');
}

public function test_school_admin_cannot_create_user_with_invalid_email(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin)
        ->postJson('/api/users', [
            'name' => 'Guru Baru',
            'email' => 'email-tidak-valid',
            'password' => 'password123',
            'role_id' => $guruRole->id,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('email');
}

public function test_school_admin_cannot_update_user_with_duplicate_email(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $user1 = User::factory()->create([
        'email' => 'guru1@example.com',
    ]);
    $user1->roles()->attach($guruRole->id);

    $user2 = User::factory()->create([
        'email' => 'guru2@example.com',
    ]);
    $user2->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->putJson("/api/users/{$user2->id}", [
            'email' => 'guru1@example.com',
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('email');
}

public function test_school_admin_cannot_update_user_with_invalid_email(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create([
        'email' => 'guru@example.com',
    ]);
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->putJson("/api/users/{$guru->id}", [
            'email' => 'email-tidak-valid',
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('email');
}

public function test_school_admin_can_update_user_without_changing_password(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create([
        'email' => 'guru@example.com',
        'password' => 'password-lama',
    ]);
    $guru->roles()->attach($guruRole->id);

    $oldPassword = $guru->password;

    $response = $this->actingAs($admin)
        ->putJson("/api/users/{$guru->id}", [
            'name' => 'Guru Updated',
        ]);

    $response->assertOk();

    $this->assertDatabaseHas('users', [
        'id' => $guru->id,
        'name' => 'Guru Updated',
        'password' => $oldPassword,
    ]);
}

public function test_school_admin_cannot_update_user_with_short_password(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->putJson("/api/users/{$guru->id}", [
            'password' => '123',
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('password');
}

public function test_school_admin_can_update_user_without_changing_role(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->putJson("/api/users/{$guru->id}", [
            'name' => 'Guru Updated',
        ]);

    $response->assertOk();

    $this->assertTrue($guru->fresh()->hasRole('guru'));
    $this->assertDatabaseHas('users', [
        'id' => $guru->id,
        'name' => 'Guru Updated',
    ]);
}

public function test_school_admin_cannot_update_user_with_invalid_role(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->putJson("/api/users/{$guru->id}", [
            'role_id' => 99999,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('role_id');

    $this->assertTrue($guru->fresh()->hasRole('guru'));
}

public function test_school_admin_cannot_promote_user_to_super_admin(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $superAdminRole = Role::create([
        'name' => 'super_admin',
        'display_name' => 'Super Admin',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($admin)
        ->putJson("/api/users/{$guru->id}", [
            'role_id' => $superAdminRole->id,
        ]);

    $response->assertForbidden();

    $this->assertTrue($guru->fresh()->hasRole('guru'));
    $this->assertFalse($guru->fresh()->hasRole('super_admin'));
}

public function test_super_admin_can_promote_user_to_super_admin(): void
{
    $superAdminRole = Role::create([
        'name' => 'super_admin',
        'display_name' => 'Super Admin',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $superAdmin = User::factory()->create();
    $superAdmin->roles()->attach($superAdminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($superAdmin)
        ->putJson("/api/users/{$guru->id}", [
            'role_id' => $superAdminRole->id,
        ]);

    $response->assertOk();

    $this->assertTrue($guru->fresh()->hasRole('super_admin'));
}

public function test_super_admin_can_change_user_role(): void
{
    $superAdminRole = Role::create([
        'name' => 'super_admin',
        'display_name' => 'Super Admin',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $kepalaSekolahRole = Role::create([
        'name' => 'kepala_sekolah',
        'display_name' => 'Kepala Sekolah',
    ]);

    $superAdmin = User::factory()->create();
    $superAdmin->roles()->attach($superAdminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($superAdmin)
        ->putJson("/api/users/{$guru->id}", [
            'role_id' => $kepalaSekolahRole->id,
        ]);

    $response->assertOk();

    $this->assertTrue($guru->fresh()->hasRole('kepala_sekolah'));
    $this->assertFalse($guru->fresh()->hasRole('guru'));
}

public function test_super_admin_cannot_delete_own_account(): void
{
    $superAdminRole = Role::create([
        'name' => 'super_admin',
        'display_name' => 'Super Admin',
    ]);

    $superAdmin = User::factory()->create();
    $superAdmin->roles()->attach($superAdminRole->id);

    $response = $this->actingAs($superAdmin)
        ->deleteJson("/api/users/{$superAdmin->id}");

    $response->assertUnprocessable();

    $this->assertDatabaseHas('users', [
        'id' => $superAdmin->id,
    ]);
}

public function test_super_admin_can_delete_regular_user(): void
{
    $superAdminRole = Role::create([
        'name' => 'super_admin',
        'display_name' => 'Super Admin',
    ]);

    $guruRole = Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $superAdmin = User::factory()->create();
    $superAdmin->roles()->attach($superAdminRole->id);

    $guru = User::factory()->create();
    $guru->roles()->attach($guruRole->id);

    $response = $this->actingAs($superAdmin)
        ->deleteJson("/api/users/{$guru->id}");

    $response->assertOk();

    $this->assertDatabaseMissing('users', [
        'id' => $guru->id,
    ]);
}

public function test_school_admin_cannot_create_user_without_role(): void
{
    $adminRole = Role::create([
        'name' => 'admin_sekolah',
        'display_name' => 'Admin Sekolah',
    ]);

    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin)
        ->postJson('/api/users', [
            'name' => 'User Baru',
            'email' => 'baru@test.com',
            'password' => 'password123',
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('role_id');
}



}
