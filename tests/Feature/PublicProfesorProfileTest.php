<?php

namespace Tests\Feature;

use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Profesor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProfesorProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_professor_profile_shows_unique_subjects_and_active_groups(): void
    {
        $profesor = Profesor::create([
            'nombre' => 'Lucía',
            'apellido' => 'Hernández',
            'titulo_academico' => 'Doctora en Computación',
            'departamento' => 'Ingeniería',
            'correo' => 'lucia.hernandez@profehub.test',
            'oficina' => 'C-305',
        ]);
        $materia = Materia::create([
            'codigo' => 'SIS-301',
            'nombre' => 'Programación Orientada a Objetos',
            'creditos' => 5,
        ]);
        $otraMateria = Materia::create([
            'codigo' => 'SIS-302',
            'nombre' => 'Estructuras de Datos',
            'creditos' => 4,
        ]);

        foreach ([
            ['codigo' => 'SIS-301-A', 'materia_id' => $materia->id, 'horario' => 'Lun 08:00-10:00', 'activo' => true],
            ['codigo' => 'SIS-301-B', 'materia_id' => $materia->id, 'horario' => 'Mié 08:00-10:00', 'activo' => true],
            ['codigo' => 'SIS-301-C', 'materia_id' => $materia->id, 'horario' => 'Vie 08:00-10:00', 'activo' => false],
            ['codigo' => 'SIS-302-A', 'materia_id' => $otraMateria->id, 'horario' => 'Mar 10:00-12:00', 'activo' => true],
        ] as $grupo) {
            Grupo::create($grupo + [
                'profesor_id' => $profesor->id,
            ]);
        }

        $this->get(route('profesores.index'))
            ->assertSee('href="'.route('profesores.show', $profesor).'"', false);

        $this->get(route('profesores.show', $profesor))
            ->assertOk()
            ->assertViewIs('profesores.show')
            ->assertSeeText('Lucía Hernández')
            ->assertSeeText('Doctora en Computación')
            ->assertSeeText('Ingeniería')
            ->assertSeeText('lucia.hernandez@profehub.test')
            ->assertSeeText('C-305')
            ->assertSeeText('Programación Orientada a Objetos')
            ->assertSeeText('Estructuras de Datos')
            ->assertSeeText('Créditos: 5')
            ->assertSeeText('SIS-301-A')
            ->assertSeeText('SIS-301-B')
            ->assertSeeText('SIS-302-A')
            ->assertDontSeeText('SIS-301-C')
            ->assertSeeText('Volver al directorio');
    }

    public function test_professor_without_groups_sees_a_friendly_empty_state(): void
    {
        $profesor = Profesor::create([
            'nombre' => 'Javier',
            'apellido' => 'Torres',
        ]);

        $this->get(route('profesores.show', $profesor))
            ->assertOk()
            ->assertSeeText('Este profesor todavía no tiene materias ni grupos activos asignados.');
    }

    public function test_inactive_professor_profile_returns_not_found(): void
    {
        $profesor = Profesor::create([
            'nombre' => 'Bruno',
            'apellido' => 'López',
            'activo' => false,
        ]);

        $this->get(route('profesores.show', $profesor))
            ->assertNotFound();
    }
}
