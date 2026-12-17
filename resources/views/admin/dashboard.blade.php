<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración | ProfeHub</title>
    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f3f6fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
            place-items: center;
        }

        main {
            width: min(100%, 42rem);
            padding: 2rem;
            border: 1px solid #e1e7f0;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 1.25rem 3rem rgb(23 32 51 / 8%);
        }

        h1 {
            margin: 0;
            font-size: 1.75rem;
        }

        p {
            margin: 0.75rem 0 1.5rem;
            color: #596579;
        }

        button {
            padding: 0.75rem 1rem;
            border: 0;
            border-radius: 0.5rem;
            background: #24478f;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main>
        <h1>Panel de administración</h1>
        <p>Bienvenido, {{ auth()->user()->name }}.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </main>
</body>
</html>
