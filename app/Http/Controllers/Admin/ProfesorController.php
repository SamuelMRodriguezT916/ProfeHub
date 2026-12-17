<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProfesorRequest;
use App\Http\Requests\UpdateProfesorRequest;
use App\Models\Profesor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfesorController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $profesores = Profesor::query()
            ->withCount('grupos')
            ->when($buscar !== '', function (Builder $query) use ($buscar): void {
                $query->where(function (Builder $query) use ($buscar): void {
                    $query->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.profesores.index', compact('buscar', 'profesores'));
    }

    public function create(): View
    {
        return view('admin.profesores.create', [
            'profesor' => new Profesor(['activo' => true]),
        ]);
    }

    public function store(StoreProfesorRequest $request): RedirectResponse
    {
        Profesor::create($request->validated());

        return Redirect::route('admin.profesores.index')
            ->with('status', 'Profesor creado correctamente.');
    }

    public function edit(Profesor $profesor): View
    {
        return view('admin.profesores.edit', compact('profesor'));
    }

    public function show(Profesor $profesor): RedirectResponse
    {
        return Redirect::route('admin.profesores.edit', $profesor);
    }

    public function update(UpdateProfesorRequest $request, Profesor $profesor): RedirectResponse
    {
        $profesor->update($request->validated());

        return Redirect::route('admin.profesores.index')
            ->with('status', 'Profesor actualizado correctamente.');
    }

    public function destroy(Profesor $profesor): RedirectResponse
    {
        $profesor->update(['activo' => false]);

        return Redirect::route('admin.profesores.index')
            ->with('status', 'Profesor desactivado correctamente.');
    }
}
