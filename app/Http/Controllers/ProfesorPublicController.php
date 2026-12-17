<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfesorPublicController extends Controller
{
    public function show(Profesor $profesor): View
    {
        abort_unless($profesor->activo, 404);

        $profesor->load([
            'grupos' => fn ($query) => $query->where('activo', true)->with('materia'),
        ]);
        $materias = $profesor->grupos
            ->pluck('materia')
            ->filter()
            ->unique('id')
            ->values();

        return view('profesores.show', compact('profesor', 'materias'));
    }

    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $search = mb_strtolower($query, 'UTF-8');
        $fullNameExpression = match (DB::connection()->getDriverName()) {
            'sqlite', 'pgsql' => "nombre || ' ' || apellido",
            default => "CONCAT(nombre, ' ', apellido)",
        };

        $profesores = Profesor::query()
            ->where('activo', true)
            ->when($query !== '', function (Builder $builder) use ($search, $fullNameExpression): void {
                $pattern = "%{$search}%";

                $builder->where(function (Builder $builder) use ($pattern, $fullNameExpression): void {
                    $builder->whereRaw('LOWER(nombre) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(apellido) LIKE ?', [$pattern])
                        ->orWhereRaw("LOWER({$fullNameExpression}) LIKE ?", [$pattern]);
                });
            })
            ->withCount('grupos')
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        return view('profesores.index', compact('profesores', 'query'));
    }
}
