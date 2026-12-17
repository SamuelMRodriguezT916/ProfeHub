<?php

namespace App\Http\Requests;

use App\Models\Profesor;
use Illuminate\Validation\Rule;

class UpdateProfesorRequest extends ProfesorRequest
{
    public function rules(): array
    {
        $profesor = $this->route('profesor');
        $correo = Rule::unique('profesores', 'correo');

        if ($profesor instanceof Profesor) {
            $correo->ignore($profesor->getKey());
        }

        return [
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'correo' => ['nullable', 'email', 'max:150', $correo],
            'departamento' => ['nullable', 'string', 'max:120'],
            'titulo_academico' => ['nullable', 'string', 'max:120'],
            'oficina' => ['nullable', 'string', 'max:60'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}
