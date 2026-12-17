<?php

namespace Database\Seeders;

use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administración ProfeHub',
            'email' => 'admin@profehub.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $profesores = collect([
            [
                'nombre' => 'Mariana',
                'apellido' => 'Gómez',
                'correo' => 'mariana.gomez@profehub.test',
                'departamento' => 'Matemáticas',
                'titulo_academico' => 'Doctora en Matemáticas',
                'oficina' => 'Edificio A-204',
            ],
            [
                'nombre' => 'Carlos',
                'apellido' => 'Ramírez',
                'correo' => 'carlos.ramirez@profehub.test',
                'departamento' => 'Ciencias Básicas',
                'titulo_academico' => 'Maestro en Física',
                'oficina' => 'Edificio B-112',
            ],
            [
                'nombre' => 'Lucía',
                'apellido' => 'Hernández',
                'correo' => 'lucia.hernandez@profehub.test',
                'departamento' => 'Ingeniería de Software',
                'titulo_academico' => 'Doctora en Ciencias de la Computación',
                'oficina' => 'Edificio C-305',
            ],
            [
                'nombre' => 'Andrés',
                'apellido' => 'Mendoza',
                'correo' => 'andres.mendoza@profehub.test',
                'departamento' => 'Humanidades',
                'titulo_academico' => 'Maestro en Historia',
                'oficina' => 'Edificio D-108',
            ],
            [
                'nombre' => 'Sofía',
                'apellido' => 'Castillo',
                'correo' => 'sofia.castillo@profehub.test',
                'departamento' => 'Estadística',
                'titulo_academico' => 'Maestra en Estadística Aplicada',
                'oficina' => 'Edificio A-118',
            ],
            [
                'nombre' => 'Javier',
                'apellido' => 'Torres',
                'correo' => 'javier.torres@profehub.test',
                'departamento' => 'Química',
                'titulo_academico' => 'Doctor en Química',
                'oficina' => 'Edificio E-210',
            ],
        ])->map(fn (array $profesor) => Profesor::create($profesor));

        $materias = collect([
            [
                'codigo' => 'MAT-101',
                'nombre' => 'Cálculo Diferencial',
                'creditos' => 5,
                'descripcion' => 'Límites, continuidad y derivadas de funciones.',
            ],
            [
                'codigo' => 'FIS-201',
                'nombre' => 'Física General',
                'creditos' => 4,
                'descripcion' => 'Fundamentos de mecánica y principios de conservación.',
            ],
            [
                'codigo' => 'SIS-301',
                'nombre' => 'Programación Orientada a Objetos',
                'creditos' => 5,
                'descripcion' => 'Diseño de software mediante clases, objetos y patrones básicos.',
            ],
            [
                'codigo' => 'HUM-110',
                'nombre' => 'Historia Contemporánea',
                'creditos' => 3,
                'descripcion' => 'Procesos sociales y políticos de los siglos XIX y XX.',
            ],
            [
                'codigo' => 'EST-220',
                'nombre' => 'Probabilidad y Estadística',
                'creditos' => 4,
                'descripcion' => 'Distribuciones, inferencia estadística y análisis de datos.',
            ],
            [
                'codigo' => 'QUI-150',
                'nombre' => 'Química General',
                'creditos' => 4,
                'descripcion' => 'Estructura atómica, enlaces y reacciones químicas.',
            ],
        ])->map(fn (array $materia) => Materia::create($materia));

        $grupos = [
            ['codigo' => 'MAT-101-A', 'materia_id' => 0, 'profesor_id' => 0, 'horario' => 'Lun y Mié, 08:00-09:30'],
            ['codigo' => 'MAT-101-B', 'materia_id' => 0, 'profesor_id' => 1, 'horario' => 'Mar y Jue, 10:00-11:30'],
            ['codigo' => 'FIS-201-A', 'materia_id' => 1, 'profesor_id' => 1, 'horario' => 'Lun y Mié, 11:00-12:30'],
            ['codigo' => 'SIS-301-A', 'materia_id' => 2, 'profesor_id' => 2, 'horario' => 'Mar y Jue, 08:00-10:00'],
            ['codigo' => 'HUM-110-A', 'materia_id' => 3, 'profesor_id' => 3, 'horario' => 'Mié y Vie, 09:00-10:30'],
            ['codigo' => 'EST-220-A', 'materia_id' => 4, 'profesor_id' => 4, 'horario' => 'Lun y Vie, 13:00-14:30'],
            ['codigo' => 'QUI-150-A', 'materia_id' => 5, 'profesor_id' => 4, 'horario' => 'Mar y Jue, 14:00-16:00'],
            ['codigo' => 'QUI-150-B', 'materia_id' => 5, 'profesor_id' => null, 'horario' => 'Lun y Mié, 16:00-18:00'],
        ];

        foreach ($grupos as $grupo) {
            $grupo['materia_id'] = $materias[$grupo['materia_id']]->id;
            $grupo['profesor_id'] = $grupo['profesor_id'] === null
                ? null
                : $profesores[$grupo['profesor_id']]->id;

            Grupo::create($grupo);
        }
    }
}
