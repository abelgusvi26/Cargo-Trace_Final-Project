<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials_via_api(): void
    {
        $user = User::factory()->create([
            'email' => 'operator@cargotrace.test',
            'password' => bcrypt('secret123'),
            'role' => 'operator',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'operator@cargotrace.test',
            'password' => 'secret123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['user', 'token', 'token_type'],
            ]);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'operator@cargotrace.test',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'operator@cargotrace.test',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'status' => 'error',
                'message' => 'Invalid email or password credentials.',
            ]);
    }

    public function test_unauthenticated_user_cannot_access_protected_api(): void
    {
        $response = $this->getJson('/api/shipments');
        $response->assertStatus(401);
    }

    public function test_customer_can_register_via_api(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Alice Explorer',
            'email' => 'alice@globalcargo.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'company' => 'Global Logistics BV',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.user.email', 'alice@globalcargo.com')
            ->assertJsonPath('data.user.role', 'customer');

        $this->assertDatabaseHas('users', [
            'email' => 'alice@globalcargo.com',
            'role' => 'customer',
        ]);
    }
}
