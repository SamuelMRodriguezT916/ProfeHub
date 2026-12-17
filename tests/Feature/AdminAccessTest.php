<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get('/admin')
            ->assertRedirect(route('login'));
    }

    public function test_student_is_forbidden_from_admin_dashboard(): void
    {
        $student = User::factory()->create(['role' => 'estudiante']);

        $this->actingAs($student)
            ->get('/admin')
            ->assertForbidden()
            ->assertSeeText('No tienes permisos para acceder a esta sección.');
    }

    public function test_admin_can_view_dashboard_and_logout_form(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administradora ProfeHub',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSeeText('Administradora ProfeHub')
            ->assertSeeText('Panel Admin')
            ->assertSee('action="'.route('logout').'"', false);
    }
}
