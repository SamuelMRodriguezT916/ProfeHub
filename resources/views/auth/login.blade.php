<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | ProfeHub</title>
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
            width: min(100%, 28rem);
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
            margin: 0.5rem 0 1.75rem;
            color: #596579;
        }

        label {
            display: block;
            margin: 1rem 0 0.4rem;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #cbd4e1;
            border-radius: 0.5rem;
            font: inherit;
        }

        input:focus {
            border-color: #3156a6;
            outline: 3px solid rgb(49 86 166 / 18%);
        }

        button {
            width: 100%;
            margin-top: 1.5rem;
            padding: 0.8rem 1rem;
            border: 0;
            border-radius: 0.5rem;
            background: #24478f;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .error {
            margin-top: 0.4rem;
            color: #a3212a;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <main>
        <h1>Iniciar sesión</h1>
        <p>Acceso para administradores de ProfeHub.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')
                <div class="error" role="alert">{{ $message }}</div>
            @enderror

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')
                <div class="error" role="alert">{{ $message }}</div>
            @enderror

            <button type="submit">Iniciar sesión</button>
        </form>
    </main>
</body>
</html>
