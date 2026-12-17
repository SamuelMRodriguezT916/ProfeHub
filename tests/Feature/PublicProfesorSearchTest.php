<?php

namespace Tests\Feature;

use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Profesor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProfesorSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_profesores_routes_show_active_professors_with_group_counts(): void
    {
        $profesor = Profesor::create([
            'nombre' => 'Ana',
            'apellido' => 'García',
            'titulo_academico' => 'Doctora en Matemáticas',
            'departamento' => 'Ciencias',
            'oficina' => 'A-204',
        ]);
        Profesor::create([
            'nombre' => 'Bruno',
            'apellido' => 'López',
            'activo' => false,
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
        Grupo::create([
            'codigo' => 'MAT-101-B',
            'materia_id' => $materia->id,
            'profesor_id' => $profesor->id,
        ]);

        foreach (['/', '/profesores'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertViewIs('profesores.index')
                ->assertSeeText('Ana García')
                ->assertSeeText('Doctora en Matemáticas')
                ->assertSeeText('Ciencias')
                ->assertSeeText('A-204')
                ->assertSeeText('2 grupos asignados')
                ->assertDontSeeText('Bruno López')
                ->assertSeeText('Ver perfil');
        }
    }

    public function test_search_trims_and_matches_case_insensitive_full_name(): void
    {
        Profesor::create([
            'nombre' => 'Ana',
            'apellido' => 'García',
        ]);
        Profesor::create([
            'nombre' => 'Bruno',
            'apellido' => 'López',
        ]);

        $this->get(route('profesores.index', ['q' => '  aNA gARCÍA  ']))
            ->assertOk()
            ->assertViewHas('query', 'aNA gARCÍA')
            ->assertSeeText('Ana García')
            ->assertDontSeeText('Bruno López')
            ->assertSee('name="q"', false)
            ->assertSeeText('Limpiar');
    }

    public function test_no_results_state_shows_search_term_and_link_to_clear_filter(): void
    {
        $this->get(route('profesores.index', ['q' => 'Profesor inexistente']))
            ->assertOk()
            ->assertSeeText('No encontramos coincidencias')
            ->assertSeeText('Profesor inexistente')
            ->assertSee('href="'.route('profesores.index').'"', false)
            ->assertSeeText('Volver a ver todos los profesores');
    }

    public function test_search_results_are_paginated_and_keep_the_query_string(): void
    {
        for ($index = 1; $index <= 13; $index++) {
            Profesor::create([
                'nombre' => 'Docente '.$index,
                'apellido' => 'Prueba',
            ]);
        }

        $this->get(route('profesores.index', ['q' => 'Docente', 'page' => 2]))
            ->assertOk()
            ->assertViewHas('profesores', fn ($profesores) => $profesores->currentPage() === 2
                && $profesores->total() === 13
                && $profesores->count() === 1)
            ->assertSee('q=Docente', false);
    }
}
