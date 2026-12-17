<?php

namespace Tests\Feature;

use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProfesorCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_profesor_index_searches_by_name_and_counts_assigned_groups(): void
    {
        $profesor = Profesor::create([
            'nombre' => 'Ana',
            'apellido' => 'García',
        ]);
        Profesor::create([
            'nombre' => 'Bruno',
            'apellido' => 'López',
        ]);

        $materia = Materia::create([
            'codigo' => 'MAT-101',
            'nombre' => 'Cálculo Diferencial',
        ]);
        Grupo::create([
            'codigo' => 'MAT-101-A',
            'materia_id' => $materia->id,
            'profesor_id' => $profesor->id,
        ]);

        $this->get(route('admin.profesores.index', ['buscar' => 'ana']))
            ->assertOk()
            ->assertViewIs('admin.profesores.index')
            ->assertSeeText('Ana García')
            ->assertDontSeeText('Bruno López')
            ->assertViewHas('profesores', fn ($profesores) => $profesores->total() === 1
                && $profesores->first()->grupos_count === 1);
    }

    public function test_profesor_can_be_created_edited_and_deactivated_without_removing_groups(): void
    {
        $this->get(route('admin.profesores.create'))
            ->assertOk()
            ->assertViewIs('admin.profesores.create');

        $this->post(route('admin.profesores.store'), [
            'nombre' => 'Lucía',
            'apellido' => 'Pérez',
            'correo' => 'lucia.perez@profehub.test',
            'departamento' => 'Ciencias',
            'titulo_academico' => 'Doctora',
            'oficina' => 'A-101',
            'activo' => '1',
        ])->assertRedirect(route('admin.profesores.index'))
            ->assertSessionHas('status', 'Profesor creado correctamente.');

        $profesor = Profesor::query()->where('correo', 'lucia.perez@profehub.test')->firstOrFail();

        $this->get(route('admin.profesores.edit', $profesor))
            ->assertOk()
            ->assertViewIs('admin.profesores.edit')
            ->assertSee('value="Lucía"', false);

        $this->get(route('admin.profesores.show', $profesor))
            ->assertRedirect(route('admin.profesores.edit', $profesor));

        $this->put(route('admin.profesores.update', $profesor), [
            'nombre' => 'Lucía',
            'apellido' => 'Sánchez',
            'correo' => 'lucia.sanchez@profehub.test',
            'activo' => '1',
        ])->assertRedirect(route('admin.profesores.index'))
            ->assertSessionHas('status', 'Profesor actualizado correctamente.');

        $materia = Materia::create([
            'codigo' => 'BIO-110',
            'nombre' => 'Biología General',
        ]);
        $grupo = Grupo::create([
            'codigo' => 'BIO-110-A',
            'materia_id' => $materia->id,
            'profesor_id' => $profesor->id,
        ]);

        $this->delete(route('admin.profesores.destroy', $profesor))
            ->assertRedirect(route('admin.profesores.index'))
            ->assertSessionHas('status', 'Profesor desactivado correctamente.');

        $this->assertDatabaseHas('profesores', [
            'id' => $profesor->id,
            'activo' => false,
        ]);
        $this->assertDatabaseHas('grupos', [
            'id' => $grupo->id,
            'profesor_id' => $profesor->id,
        ]);
    }
}
