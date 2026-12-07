<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_log_in_with_a_hashed_password(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'secret-password',
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'login@example.com',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect('/tasks');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_log_in_with_an_incorrect_password(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'secret-password',
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
