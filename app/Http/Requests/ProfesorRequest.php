<?php

namespace App\Http\Requests;

use App\Models\Profesor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class ProfesorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'nombre.duplicate' => 'Ya existe un profesor con ese nombre y apellido.',
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser texto.',
            'apellido.max' => 'El apellido no puede superar los 100 caracteres.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 150 caracteres.',
            'correo.unique' => 'Este correo ya está registrado para otro profesor.',
            'departamento.string' => 'El departamento debe ser texto.',
            'departamento.max' => 'El departamento no puede superar los 120 caracteres.',
            'titulo_academico.string' => 'El título académico debe ser texto.',
            'titulo_academico.max' => 'El título académico no puede superar los 120 caracteres.',
            'oficina.string' => 'La oficina debe ser texto.',
            'oficina.max' => 'La oficina no puede superar los 60 caracteres.',
            'activo.boolean' => 'El estado activo debe ser verdadero o falso.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->has('nombre') || $validator->errors()->has('apellido')) {
                return;
            }

            $nombre = mb_strtolower(trim((string) $this->input('nombre')), 'UTF-8');
            $apellido = mb_strtolower(trim((string) $this->input('apellido')), 'UTF-8');
            $routeProfesor = $this->route('profesor');
            $ignoreId = $routeProfesor instanceof Profesor ? $routeProfesor->getKey() : null;

            foreach (Profesor::query()->select(['id', 'nombre', 'apellido'])->cursor() as $profesor) {
                if ($ignoreId !== null && $profesor->getKey() === $ignoreId) {
                    continue;
                }

                if (
                    mb_strtolower(trim($profesor->nombre), 'UTF-8') === $nombre
                    && mb_strtolower(trim($profesor->apellido), 'UTF-8') === $apellido
                ) {
                    $validator->errors()->add('nombre', $this->messages()['nombre.duplicate']);

                    return;
                }
            }
        });
    }
}
