<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar profesor | ProfeHub</title>
    <style>
        :root { font-family: system-ui, sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 1.5rem; }
        main { width: min(100%, 46rem); margin: 2rem auto; padding: 2rem; border: 1px solid #e1e7f0; border-radius: 1rem; background: #fff; }
        nav { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; }
        a { color: #24478f; }
        h1 { margin-top: 0; }
        .fields { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 18rem), 1fr)); gap: 1rem; }
        .field { display: grid; align-content: start; gap: 0.4rem; }
        label { font-weight: 600; }
        label span { color: #596579; font-weight: 400; }
        input:not([type="checkbox"]):not([type="hidden"]) { width: 100%; padding: 0.7rem; border: 1px solid #cbd4e1; border-radius: 0.45rem; font: inherit; }
        .checkbox { grid-template-columns: auto 1fr; align-items: center; }
        .checkbox input { grid-row: 1; }
        .checkbox label { grid-column: 2; grid-row: 1; }
        .checkbox .error { grid-column: 1 / -1; }
        .error { margin: 0; color: #a3212a; font-size: 0.9rem; }
        button { margin-top: 1.5rem; padding: 0.75rem 1rem; border: 0; border-radius: 0.5rem; background: #24478f; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        @media (max-width: 35rem) { main { padding: 1.25rem; } }
    </style>
</head>
<body>
    <main>
        <nav aria-label="Navegación administrativa">
            <a href="{{ route('admin.dashboard') }}">Panel administrativo</a>
            <a href="{{ route('admin.profesores.index') }}">Profesores</a>
        </nav>

        <h1>Editar profesor</h1>

        <form method="POST" action="{{ route('admin.profesores.update', $profesor) }}">
            @csrf
            @method('PUT')
            <div class="fields">
                @include('admin.profesores._form')
            </div>
            <button type="submit">Guardar cambios</button>
        </form>
    </main>
</body>
</html>
