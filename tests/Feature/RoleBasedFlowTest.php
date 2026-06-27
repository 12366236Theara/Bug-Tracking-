<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleBasedFlowTest extends TestCase
{
    public function test_admin_dashboard_shows_admin_controls(): void
    {
        $role = Role::firstOrCreate([
            'role_id' => 1,
        ], [
            'role_name' => 'Admin',
        ]);

        $user = User::firstOrCreate(
            ['email' => 'admin-flow-' . uniqid() . '@example.com'],
            [
                'role_id' => $role->role_id,
                'full_name' => 'Admin User',
                'gender' => 'male',
                'phone' => '1234567890',
                'username' => 'admin-flow-' . uniqid(),
                'password' => Hash::make('password123'),
                'status' => 'active',
                'created_at' => now(),
            ]
        );

        $this->actingAs($user);

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Admin control center');
        $response->assertSee('Manage users');
    }
}
