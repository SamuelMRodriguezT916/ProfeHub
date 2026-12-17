<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ProfeHub')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8" aria-label="Navegación principal">
            <a class="text-xl font-bold tracking-tight text-blue-900" href="/">ProfeHub</a>

            <div class="flex flex-wrap items-center gap-2 sm:gap-4">
                <a
                    class="{{ request()->routeIs('home', 'profesores.index') ? 'rounded-lg bg-blue-100 px-3 py-2 font-semibold text-blue-900' : 'rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-100' }}"
                    href="/"
                    @if (request()->routeIs('home', 'profesores.index')) aria-current="page" @endif
                >Profesores</a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a
                            class="{{ request()->routeIs('admin.*') ? 'rounded-lg bg-blue-100 px-3 py-2 font-semibold text-blue-900' : 'rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-100' }}"
                            href="{{ route('admin.dashboard') }}"
                            @if (request()->routeIs('admin.*')) aria-current="page" @endif
                        >Panel Admin</a>
                    @endif

                    <span class="px-2 text-sm text-slate-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" type="submit">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a
                        class="{{ request()->routeIs('login') ? 'rounded-lg bg-blue-100 px-3 py-2 font-semibold text-blue-900' : 'rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-100' }}"
                        href="{{ route('login') }}"
                        @if (request()->routeIs('login')) aria-current="page" @endif
                    >Iniciar sesión</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto w-full max-w-7xl px-4 py-5 text-sm text-slate-500 sm:px-6 lg:px-8">
            ProfeHub · Consulta académica universitaria
        </div>
    </footer>
</body>
</html>
