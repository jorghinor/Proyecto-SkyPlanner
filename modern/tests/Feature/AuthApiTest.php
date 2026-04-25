<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register_and_receive_a_jwt_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'username' => 'jorge',
            'first_name' => 'Jorge',
            'last_name' => 'Perez',
            'email' => 'jorge@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
                'user' => ['id', 'username', 'first_name', 'last_name', 'email'],
            ]);
    }
}
