<?php

namespace Database\Seeders;

use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use LogicException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@profehub.test'],
            [
                'name' => 'Administración ProfeHub',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        $profesores = collect([
            ['nombre' => 'Mariana', 'apellido' => 'Gómez', 'correo' => 'mariana.gomez@profehub.test', 'departamento' => 'Matemáticas', 'titulo_academico' => 'Doctora en Matemáticas', 'oficina' => 'Edificio A-204', 'activo' => true],
            ['nombre' => 'Carlos', 'apellido' => 'Ramírez', 'correo' => 'carlos.ramirez@profehub.test', 'departamento' => 'Ciencias Básicas', 'titulo_academico' => 'Maestro en Física', 'oficina' => 'Edificio B-112', 'activo' => true],
            ['nombre' => 'Lucía', 'apellido' => 'Hernández', 'correo' => 'lucia.hernandez@profehub.test', 'departamento' => 'Ingeniería de Software', 'titulo_academico' => 'Doctora en Ciencias de la Computación', 'oficina' => 'Edificio C-305', 'activo' => true],
            ['nombre' => 'Andrés', 'apellido' => 'Mendoza', 'correo' => 'andres.mendoza@profehub.test', 'departamento' => 'Humanidades', 'titulo_academico' => 'Maestro en Historia', 'oficina' => 'Edificio D-108', 'activo' => true],
            ['nombre' => 'Sofía', 'apellido' => 'Castillo', 'correo' => 'sofia.castillo@profehub.test', 'departamento' => 'Estadística', 'titulo_academico' => 'Maestra en Estadística Aplicada', 'oficina' => 'Edificio A-118', 'activo' => true],
            ['nombre' => 'Javier', 'apellido' => 'Torres', 'correo' => 'javier.torres@profehub.test', 'departamento' => 'Química', 'titulo_academico' => 'Doctor en Química', 'oficina' => 'Edificio E-210', 'activo' => true],
            ['nombre' => 'Valentina', 'apellido' => 'Ríos', 'correo' => 'valentina.rios@profehub.test', 'departamento' => 'Ingeniería de Software', 'titulo_academico' => 'Maestra en Ingeniería de Software', 'oficina' => 'Edificio C-212', 'activo' => true],
            ['nombre' => 'Diego', 'apellido' => 'Navarro', 'correo' => 'diego.navarro@profehub.test', 'departamento' => 'Matemáticas', 'titulo_academico' => 'Maestro en Ciencias Matemáticas', 'oficina' => 'Edificio A-206', 'activo' => true],
            ['nombre' => 'Camila', 'apellido' => 'Fuentes', 'correo' => 'camila.fuentes@profehub.test', 'departamento' => 'Biología', 'titulo_academico' => 'Doctora en Biología', 'oficina' => 'Edificio E-103', 'activo' => true],
            ['nombre' => 'Mateo', 'apellido' => 'Silva', 'correo' => 'mateo.silva@profehub.test', 'departamento' => 'Ciencias Básicas', 'titulo_academico' => 'Doctor en Física', 'oficina' => 'Edificio B-116', 'activo' => true],
            ['nombre' => 'Elena', 'apellido' => 'Vargas', 'correo' => 'elena.vargas@profehub.test', 'departamento' => 'Humanidades', 'titulo_academico' => 'Doctora en Historia', 'oficina' => 'Edificio D-110', 'activo' => true],
            ['nombre' => 'Ricardo', 'apellido' => 'Paredes', 'correo' => 'ricardo.paredes@profehub.test', 'departamento' => 'Administración', 'titulo_academico' => 'Maestro en Administración', 'oficina' => 'Edificio F-201', 'activo' => true],
            ['nombre' => 'Paula', 'apellido' => 'Ortega', 'correo' => 'paula.ortega@profehub.test', 'departamento' => 'Estadística', 'titulo_academico' => 'Doctora en Estadística', 'oficina' => 'Edificio A-120', 'activo' => true],
            ['nombre' => 'Fernando', 'apellido' => 'León', 'correo' => 'fernando.leon@profehub.test', 'departamento' => 'Química', 'titulo_academico' => 'Maestro en Química', 'oficina' => 'Edificio E-214', 'activo' => true],
            ['nombre' => 'Isabel', 'apellido' => 'Cruz', 'correo' => 'isabel.cruz@profehub.test', 'departamento' => 'Ingeniería de Software', 'titulo_academico' => 'Doctora en Sistemas', 'oficina' => 'Edificio C-220', 'activo' => true],
            ['nombre' => 'Tomás', 'apellido' => 'Aguilar', 'correo' => 'tomas.aguilar@profehub.test', 'departamento' => 'Matemáticas', 'titulo_academico' => 'Doctor en Matemáticas Aplicadas', 'oficina' => 'Edificio A-208', 'activo' => true],
            ['nombre' => 'Natalia', 'apellido' => 'Vega', 'correo' => 'natalia.vega@profehub.test', 'departamento' => 'Biología', 'titulo_academico' => 'Maestra en Ciencias Biológicas', 'oficina' => 'Edificio E-105', 'activo' => true],
            ['nombre' => 'Gabriel', 'apellido' => 'Flores', 'correo' => 'gabriel.flores@profehub.test', 'departamento' => 'Ciencias Básicas', 'titulo_academico' => 'Maestro en Física Aplicada', 'oficina' => 'Edificio B-118', 'activo' => true],
            ['nombre' => 'Ernesto', 'apellido' => 'Salas', 'correo' => 'ernesto.salas@profehub.test', 'departamento' => 'Arquitectura', 'titulo_academico' => 'Maestro en Arquitectura', 'oficina' => 'Edificio F-105', 'activo' => false],
            ['nombre' => 'Patricia', 'apellido' => 'Luna', 'correo' => 'patricia.luna@profehub.test', 'departamento' => 'Matemáticas', 'titulo_academico' => 'Maestra en Matemáticas', 'oficina' => 'Edificio A-210', 'activo' => false],
        ])->mapWithKeys(function (array $atributos): array {
            $profesor = Profesor::updateOrCreate(
                ['correo' => $atributos['correo']],
                $atributos,
            );

            return [$profesor->correo => $profesor];
        });

        $materias = collect([
            ['codigo' => 'MAT-101', 'nombre' => 'Cálculo Diferencial', 'creditos' => 5, 'descripcion' => 'Límites, continuidad y derivadas de funciones.'],
            ['codigo' => 'MAT-102', 'nombre' => 'Cálculo Integral', 'creditos' => 5, 'descripcion' => 'Antiderivadas, integrales definidas y aplicaciones.'],
            ['codigo' => 'MAT-210', 'nombre' => 'Álgebra Lineal', 'creditos' => 4, 'descripcion' => 'Vectores, matrices, sistemas lineales y transformaciones.'],
            ['codigo' => 'FIS-201', 'nombre' => 'Física General', 'creditos' => 4, 'descripcion' => 'Fundamentos de mecánica y principios de conservación.'],
            ['codigo' => 'FIS-220', 'nombre' => 'Electricidad y Magnetismo', 'creditos' => 4, 'descripcion' => 'Campos eléctricos y magnéticos, circuitos y ondas.'],
            ['codigo' => 'SIS-301', 'nombre' => 'Programación Orientada a Objetos', 'creditos' => 5, 'descripcion' => 'Diseño de software mediante clases, objetos y patrones básicos.'],
            ['codigo' => 'SIS-220', 'nombre' => 'Bases de Datos', 'creditos' => 4, 'descripcion' => 'Modelado relacional, consultas y diseño de bases de datos.'],
            ['codigo' => 'SIS-310', 'nombre' => 'Desarrollo Web', 'creditos' => 4, 'descripcion' => 'Fundamentos de aplicaciones web y arquitectura cliente-servidor.'],
            ['codigo' => 'HUM-110', 'nombre' => 'Historia Contemporánea', 'creditos' => 3, 'descripcion' => 'Procesos sociales y políticos de los siglos XIX y XX.'],
            ['codigo' => 'EST-220', 'nombre' => 'Probabilidad y Estadística', 'creditos' => 4, 'descripcion' => 'Distribuciones, inferencia estadística y análisis de datos.'],
            ['codigo' => 'QUI-150', 'nombre' => 'Química General', 'creditos' => 4, 'descripcion' => 'Estructura atómica, enlaces y reacciones químicas.'],
            ['codigo' => 'BIO-110', 'nombre' => 'Biología General', 'creditos' => 4, 'descripcion' => 'Principios de biología celular, genética y ecología.'],
            ['codigo' => 'ADM-205', 'nombre' => 'Administración de Proyectos', 'creditos' => 3, 'descripcion' => 'Planificación, seguimiento y evaluación de proyectos.'],
        ])->mapWithKeys(function (array $atributos): array {
            $materia = Materia::updateOrCreate(
                ['codigo' => $atributos['codigo']],
                $atributos,
            );

            return [$materia->codigo => $materia];
        });

        $grupos = [
            ['codigo' => 'MAT-101-A', 'materia' => 'MAT-101', 'profesor' => 'mariana.gomez@profehub.test', 'horario' => 'Lun y Mié, 08:00-09:30'],
            ['codigo' => 'MAT-101-B', 'materia' => 'MAT-101', 'profesor' => 'diego.navarro@profehub.test', 'horario' => 'Mar y Jue, 10:00-11:30'],
            ['codigo' => 'MAT-102-A', 'materia' => 'MAT-102', 'profesor' => 'diego.navarro@profehub.test', 'horario' => 'Lun y Mié, 10:00-11:30'],
            ['codigo' => 'MAT-102-B', 'materia' => 'MAT-102', 'profesor' => 'tomas.aguilar@profehub.test', 'horario' => 'Mar y Jue, 08:00-09:30'],
            ['codigo' => 'MAT-210-A', 'materia' => 'MAT-210', 'profesor' => 'tomas.aguilar@profehub.test', 'horario' => 'Lun y Mié, 12:00-13:30'],
            ['codigo' => 'MAT-210-B', 'materia' => 'MAT-210', 'profesor' => 'mariana.gomez@profehub.test', 'horario' => 'Mar y Jue, 12:00-13:30'],
            ['codigo' => 'FIS-201-A', 'materia' => 'FIS-201', 'profesor' => 'carlos.ramirez@profehub.test', 'horario' => 'Lun y Mié, 11:00-12:30'],
            ['codigo' => 'FIS-201-B', 'materia' => 'FIS-201', 'profesor' => 'mateo.silva@profehub.test', 'horario' => 'Mar y Jue, 11:00-12:30'],
            ['codigo' => 'FIS-220-A', 'materia' => 'FIS-220', 'profesor' => 'mateo.silva@profehub.test', 'horario' => 'Lun y Mié, 14:00-15:30'],
            ['codigo' => 'FIS-220-B', 'materia' => 'FIS-220', 'profesor' => 'gabriel.flores@profehub.test', 'horario' => 'Mar y Jue, 14:00-15:30'],
            ['codigo' => 'SIS-301-A', 'materia' => 'SIS-301', 'profesor' => 'lucia.hernandez@profehub.test', 'horario' => 'Mar y Jue, 08:00-10:00'],
            ['codigo' => 'SIS-301-B', 'materia' => 'SIS-301', 'profesor' => 'valentina.rios@profehub.test', 'horario' => 'Lun y Mié, 08:00-10:00'],
            ['codigo' => 'SIS-220-A', 'materia' => 'SIS-220', 'profesor' => 'isabel.cruz@profehub.test', 'horario' => 'Lun y Mié, 10:00-12:00'],
            ['codigo' => 'SIS-220-B', 'materia' => 'SIS-220', 'profesor' => 'lucia.hernandez@profehub.test', 'horario' => 'Mar y Jue, 10:00-12:00'],
            ['codigo' => 'SIS-310-A', 'materia' => 'SIS-310', 'profesor' => 'valentina.rios@profehub.test', 'horario' => 'Mar y Jue, 13:00-15:00'],
            ['codigo' => 'SIS-310-B', 'materia' => 'SIS-310', 'profesor' => 'isabel.cruz@profehub.test', 'horario' => 'Lun y Mié, 13:00-15:00'],
            ['codigo' => 'HUM-110-A', 'materia' => 'HUM-110', 'profesor' => 'andres.mendoza@profehub.test', 'horario' => 'Mié y Vie, 09:00-10:30'],
            ['codigo' => 'HUM-110-B', 'materia' => 'HUM-110', 'profesor' => 'elena.vargas@profehub.test', 'horario' => 'Lun y Mié, 15:00-16:30'],
            ['codigo' => 'EST-220-A', 'materia' => 'EST-220', 'profesor' => 'sofia.castillo@profehub.test', 'horario' => 'Lun y Vie, 13:00-14:30'],
            ['codigo' => 'EST-220-B', 'materia' => 'EST-220', 'profesor' => 'paula.ortega@profehub.test', 'horario' => 'Mar y Jue, 15:00-16:30'],
            ['codigo' => 'QUI-150-A', 'materia' => 'QUI-150', 'profesor' => 'javier.torres@profehub.test', 'horario' => 'Mar y Jue, 14:00-16:00'],
            ['codigo' => 'QUI-150-B', 'materia' => 'QUI-150', 'profesor' => null, 'horario' => 'Lun y Mié, 16:00-18:00'],
            ['codigo' => 'BIO-110-A', 'materia' => 'BIO-110', 'profesor' => 'camila.fuentes@profehub.test', 'horario' => 'Lun y Mié, 09:00-11:00'],
            ['codigo' => 'BIO-110-B', 'materia' => 'BIO-110', 'profesor' => 'natalia.vega@profehub.test', 'horario' => 'Mar y Jue, 09:00-11:00'],
            ['codigo' => 'ADM-205-A', 'materia' => 'ADM-205', 'profesor' => 'ricardo.paredes@profehub.test', 'horario' => 'Mar y Jue, 16:00-17:30'],
            ['codigo' => 'ADM-205-B', 'materia' => 'ADM-205', 'profesor' => 'elena.vargas@profehub.test', 'horario' => 'Lun y Mié, 17:00-18:30'],
        ];

        foreach ($grupos as $atributos) {
            $materia = $materias->get($atributos['materia']);

            if ($materia === null) {
                throw new LogicException("Materia no encontrada para el grupo {$atributos['codigo']}.");
            }

            $profesor = $atributos['profesor'] === null
                ? null
                : $profesores->get($atributos['profesor']);

            if ($atributos['profesor'] !== null && $profesor === null) {
                throw new LogicException("Profesor no encontrado para el grupo {$atributos['codigo']}.");
            }

            Grupo::updateOrCreate(
                ['codigo' => $atributos['codigo']],
                [
                    'materia_id' => $materia->id,
                    'profesor_id' => $profesor?->id,
                    'horario' => $atributos['horario'],
                    'activo' => true,
                ],
            );
        }
    }
}
