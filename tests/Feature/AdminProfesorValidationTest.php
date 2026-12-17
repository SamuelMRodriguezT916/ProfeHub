<?php

namespace Tests\Feature;

use App\Models\Profesor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProfesorValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_required_fields_show_spanish_errors_and_keep_old_values(): void
    {
        $this->followingRedirects()
            ->from(route('admin.profesores.create'))
            ->post(route('admin.profesores.store'), [
                'nombre' => 'Nombre conservado',
                'apellido' => '',
                'correo' => 'correo-invalido',
            ])
            ->assertOk()
            ->assertSeeText('El apellido es obligatorio.')
            ->assertSeeText('Ingresa un correo electrónico válido.')
            ->assertSee('value="Nombre conservado"', false);
    }

    public function test_store_rejects_case_and_whitespace_duplicate_names_and_duplicate_emails(): void
    {
        Profesor::create([
            'nombre' => 'María José',
            'apellido' => 'Pérez',
            'correo' => 'maria.perez@profehub.test',
        ]);

        $this->followingRedirects()
            ->from(route('admin.profesores.create'))
            ->post(route('admin.profesores.store'), [
                'nombre' => '  MARÍA JOSÉ  ',
                'apellido' => '  péREZ ',
                'correo' => 'otra.persona@profehub.test',
            ])
            ->assertOk()
            ->assertSeeText('Ya existe un profesor con ese nombre y apellido.')
            ->assertSee('value="MARÍA JOSÉ"', false);

        $this->post(route('admin.profesores.store'), [
            'nombre' => 'Nombre diferente',
            'apellido' => 'Apellido diferente',
            'correo' => 'maria.perez@profehub.test',
        ])->assertSessionHasErrors([
            'correo' => 'Este correo ya está registrado para otro profesor.',
        ]);
    }

    public function test_update_ignores_the_current_profesor_but_rejects_another_duplicate(): void
    {
        $profesor = Profesor::create([
            'nombre' => 'Ana',
            'apellido' => 'García',
            'correo' => 'ana.garcia@profehub.test',
        ]);
        $otroProfesor = Profesor::create([
            'nombre' => 'Bruno',
            'apellido' => 'López',
            'correo' => 'bruno.lopez@profehub.test',
        ]);

        $this->put(route('admin.profesores.update', $profesor), [
            'nombre' => '  ANA ',
            'apellido' => 'GARCÍA  ',
            'correo' => 'ana.garcia@profehub.test',
            'activo' => '1',
        ])->assertRedirect(route('admin.profesores.index'));

        $this->followingRedirects()
            ->from(route('admin.profesores.edit', $otroProfesor))
            ->put(route('admin.profesores.update', $otroProfesor), [
                'nombre' => 'ana',
                'apellido' => 'García',
                'correo' => 'bruno.lopez@profehub.test',
                'activo' => '1',
            ])
            ->assertOk()
            ->assertSeeText('Ya existe un profesor con ese nombre y apellido.')
            ->assertSee('value="ana"', false);
    }

    public function test_optional_field_types_lengths_and_active_flag_are_validated(): void
    {
        $this->post(route('admin.profesores.store'), [
            'nombre' => 'Camila',
            'apellido' => 'Torres',
            'departamento' => str_repeat('D', 121),
            'titulo_academico' => 'Doctorado',
            'oficina' => 'A-101',
            'activo' => 'invalid',
        ])->assertSessionHasErrors(['departamento', 'activo']);
    }
}
