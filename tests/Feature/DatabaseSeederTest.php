<?php

namespace Tests\Feature;

use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_catalog_supports_browsing_and_can_be_seeded_repeatedly(): void
    {
        $this->seed();

        $this->assertSame(20, Profesor::count());
        $this->assertSame(18, Profesor::where('activo', true)->count());
        $this->assertSame(13, Materia::count());
        $this->assertSame(26, Grupo::count());
        $this->assertDatabaseHas('grupos', [
            'codigo' => 'QUI-150-B',
            'profesor_id' => null,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@profehub.test',
            'role' => 'admin',
        ]);

        $this->get(route('profesores.index'))
            ->assertOk()
            ->assertViewHas('profesores', fn ($profesores) => $profesores->total() === 18
                && $profesores->perPage() === 12);

        $profesora = Profesor::where('correo', 'mariana.gomez@profehub.test')->firstOrFail();
        $this->get(route('profesores.show', $profesora))
            ->assertOk()
            ->assertSeeText('Cálculo Diferencial')
            ->assertSeeText('Álgebra Lineal')
            ->assertSeeText('MAT-101-A')
            ->assertSeeText('MAT-210-B');

        $profesorInactivo = Profesor::where('correo', 'ernesto.salas@profehub.test')->firstOrFail();
        $this->get(route('profesores.show', $profesorInactivo))->assertNotFound();

        $this->seed();

        $this->assertSame(20, Profesor::count());
        $this->assertSame(13, Materia::count());
        $this->assertSame(26, Grupo::count());
        $this->assertSame(1, User::where('email', 'admin@profehub.test')->count());

        $this->post('/login', [
            'email' => 'admin@profehub.test',
            'password' => 'password',
        ])->assertRedirect('/admin');
    }
}
