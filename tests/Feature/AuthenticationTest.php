<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_login_form(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertViewIs('auth.login')
            ->assertSeeText('ProfeHub')
            ->assertSeeText('Profesores')
            ->assertSeeText('Iniciar sesión')
            ->assertSee('href="/"', false);
    }

    public function test_successful_login_regenerates_the_session_and_redirects_to_admin(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->startSession();
        $previousSessionId = $this->app['session']->driver()->getId();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, $this->app['session']->driver()->getId());
    }

    public function test_invalid_credentials_use_a_generic_error_message(): void
    {
        $existingUser = User::factory()->create();
        $message = 'Las credenciales proporcionadas no son válidas.';

        $this->post('/login', [
            'email' => $existingUser->email,
            'password' => 'incorrecta',
        ])->assertSessionHasErrors(['email' => $message]);

        $this->post('/login', [
            'email' => 'inexistente@profehub.test',
            'password' => 'incorrecta',
        ])->assertSessionHasErrors(['email' => $message]);

        $this->assertGuest();
    }

    public function test_logout_invalidates_the_session_and_redirects_home(): void
    {
        $this->actingAs(User::factory()->create());
        $this->startSession();
        $previousToken = $this->app['session']->driver()->token();

        $this->post('/logout')->assertRedirect('/');

        $this->assertGuest();
        $this->assertNotSame($previousToken, $this->app['session']->driver()->token());
    }
}
