<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_role_cannot_access_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/dashboard');

        $response->assertForbidden();
    }

    public function test_user_with_valid_role_can_access_dashboard(): void
{
    $role = \App\Models\Role::create([
        'name' => 'guru',
        'display_name' => 'Guru',
    ]);

    $user = User::factory()->create();
    $user->roles()->attach($role->id);

    $response = $this->actingAs($user)
        ->get('/dashboard');

    $response->assertOk();
}

}
