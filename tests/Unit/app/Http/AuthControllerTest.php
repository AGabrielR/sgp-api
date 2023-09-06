<?php

namespace Tests\Unit\app\Http;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    public function test_should_authenticate()
    {
        $user = User::factory([
            'email'    => 'test@test.com',
            'password' => Hash::make('password'),
        ])->create()->first();

        $payload = [
            'email'    => 'test@test.com',
            'password' => 'password',
        ];

        $response = $this->post(route('auth.login'), $payload);

        $response->assertOk();


            $this->assertAuthenticated();

        $this->assertAuthenticatedAs($user);

        $response->assertJsonFragment([
            'message' => __('message.auth.success'),
        ]);
    }

    public function test_should_not_authenticate_wrong_password()
    {
        $user = User::factory([
            'email'    => 'test@test.com',
            'password' => Hash::make('password'),
        ])->create()->first();

        $payload = [
            'email'    => 'test@test.com',
            'password' => 'passwords',
        ];

        $response = $this->post(route('auth.login'), $payload);

        $response->assertUnauthorized();

        $response->assertJsonFragment([
            'message' => __('exception.auth.invalid_credentials'),
        ]);
    }
}
