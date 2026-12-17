<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreProfesorRequest extends ProfesorRequest
{
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'correo' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('profesores', 'correo'),
            ],
            'departamento' => ['nullable', 'string', 'max:120'],
            'titulo_academico' => ['nullable', 'string', 'max:120'],
            'oficina' => ['nullable', 'string', 'max:60'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}
