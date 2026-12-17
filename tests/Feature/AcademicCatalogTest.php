<?php

namespace Tests\Feature;

use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_role_defaults_to_student_and_admin_helper_checks_role(): void
    {
        $student = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $student->refresh();

        $this->assertSame('estudiante', $student->role);
        $this->assertFalse($student->isAdmin());
        $this->assertTrue($admin->isAdmin());
    }

    public function test_professor_subjects_are_distinct_and_deletion_preserves_group_integrity(): void
    {
        $profesor = Profesor::create([
            'nombre' => 'Ana',
            'apellido' => 'Pérez',
        ]);
        $materia = Materia::create([
            'codigo' => 'MAT-101',
            'nombre' => 'Cálculo Diferencial',
        ]);

        $primerGrupo = Grupo::create([
            'codigo' => 'MAT-101-A',
            'materia_id' => $materia->id,
            'profesor_id' => $profesor->id,
        ]);
        Grupo::create([
            'codigo' => 'MAT-101-B',
            'materia_id' => $materia->id,
            'profesor_id' => $profesor->id,
        ]);
        $grupoSinProfesor = Grupo::create([
            'codigo' => 'MAT-101-C',
            'materia_id' => $materia->id,
        ]);

        $this->assertCount(1, $profesor->materias);
        $this->assertNull($grupoSinProfesor->profesor);

        $profesor->delete();

        $this->assertDatabaseHas('grupos', [
            'id' => $primerGrupo->id,
            'profesor_id' => null,
        ]);
    }

    public function test_materia_cannot_be_deleted_while_groups_reference_it(): void
    {
        $materia = Materia::create([
            'codigo' => 'FIS-201',
            'nombre' => 'Física General',
        ]);
        Grupo::create([
            'codigo' => 'FIS-201-A',
            'materia_id' => $materia->id,
        ]);

        $this->expectException(QueryException::class);

        $materia->delete();
    }
}
