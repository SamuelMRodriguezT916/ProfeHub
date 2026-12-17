<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profesores | ProfeHub</title>
    <style>
        :root { font-family: system-ui, sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 1.5rem; }
        main { width: min(100%, 72rem); margin: 2rem auto; padding: 2rem; border: 1px solid #e1e7f0; border-radius: 1rem; background: #fff; }
        nav { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin-bottom: 1.5rem; }
        a { color: #24478f; }
        h1 { margin-top: 0; }
        .toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
        .search { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        input { min-width: min(100%, 16rem); padding: 0.65rem; border: 1px solid #cbd4e1; border-radius: 0.45rem; font: inherit; }
        button, .button { display: inline-block; padding: 0.65rem 0.9rem; border: 0; border-radius: 0.45rem; background: #24478f; color: #fff; font: inherit; text-decoration: none; cursor: pointer; }
        .danger { background: #a3212a; }
        .status { padding: 0.8rem; border-radius: 0.45rem; background: #e8f5ec; color: #195b31; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; border-bottom: 1px solid #e1e7f0; text-align: left; vertical-align: middle; }
        th { white-space: nowrap; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem; }
        .actions form { margin: 0; }
        .muted { color: #596579; }
        @media (max-width: 35rem) { main { padding: 1.25rem; } }
    </style>
</head>
<body>
    <main>
        <nav aria-label="Navegación administrativa">
            <a href="{{ route('admin.dashboard') }}">Panel administrativo</a>
            <a href="{{ route('admin.profesores.index') }}" aria-current="page">Profesores</a>
        </nav>

        <h1>Profesores</h1>

        @if (session('status'))
            <p class="status" role="status">{{ session('status') }}</p>
        @endif

        <div class="toolbar">
            <form class="search" method="GET" action="{{ route('admin.profesores.index') }}">
                <label for="buscar">Buscar por nombre o apellido</label>
                <input id="buscar" name="buscar" type="search" value="{{ $buscar }}">
                <button type="submit">Buscar</button>
            </form>
            <a class="button" href="{{ route('admin.profesores.create') }}">Agregar profesor</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Grupos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($profesores as $profesor)
                        <tr>
                            <td>{{ $profesor->nombre }} {{ $profesor->apellido }}</td>
                            <td>{{ $profesor->correo ?? '—' }}</td>
                            <td>{{ $profesor->grupos_count }}</td>
                            <td>{{ $profesor->activo ? 'Activo' : 'Inactivo' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.profesores.edit', $profesor) }}">Editar</a>
                                    @if ($profesor->activo)
                                        <form method="POST" action="{{ route('admin.profesores.destroy', $profesor) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="danger" type="submit">Desactivar</button>
                                        </form>
                                    @else
                                        <span class="muted">Desactivado</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No se encontraron profesores.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $profesores->links() }}
    </main>
</body>
</html>
