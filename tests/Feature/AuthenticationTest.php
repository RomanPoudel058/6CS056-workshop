<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_regenerates_the_session_after_login(): void
    {
        $user = User::factory()->create();

        $this->get('/login');
        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/courses');
        $this->assertAuthenticatedAs($user);
        $this->assertNotEquals($oldSessionId, session()->getId());
    }
}
