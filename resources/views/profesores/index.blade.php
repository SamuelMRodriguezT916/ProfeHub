@extends('layouts.app')

@section('title', 'Consultar profesores | ProfeHub')

@section('content')
    <section aria-labelledby="profesores-heading">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-800">Directorio académico</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl" id="profesores-heading">
                Encuentra a tus profesores
            </h1>
            <p class="mt-3 text-slate-600">Consulta información académica antes de elegir tus grupos.</p>
        </div>

        <form class="mx-auto mt-8 flex max-w-2xl flex-col gap-3 sm:flex-row" method="GET" action="{{ route('profesores.index') }}">
            <label class="sr-only" for="q">Buscar por nombre o apellido</label>
            <input
                class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-200"
                id="q"
                name="q"
                type="search"
                value="{{ $query }}"
                placeholder="Nombre o apellido del profesor"
            >
            <div class="flex gap-2">
                <button class="flex-1 rounded-lg bg-blue-800 px-5 py-3 font-semibold text-white hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:flex-none" type="submit">
                    Buscar
                </button>
                @if ($query !== '')
                    <a class="flex-1 rounded-lg border border-slate-300 px-5 py-3 text-center font-semibold text-slate-700 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:flex-none" href="{{ route('profesores.index') }}">
                        Limpiar
                    </a>
                @endif
            </div>
        </form>

        @if ($profesores->isEmpty())
            <div class="mx-auto mt-12 max-w-2xl rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                @if ($query !== '')
                    <h2 class="text-xl font-semibold text-slate-900">No encontramos coincidencias</h2>
                    <p class="mt-2 text-slate-600">
                        No hay profesores que coincidan con “{{ $query }}”. Revisa el término o consulta el directorio completo.
                    </p>
                    <a class="mt-5 inline-flex rounded-lg bg-blue-800 px-5 py-3 font-semibold text-white hover:bg-blue-900" href="{{ route('profesores.index') }}">
                        Volver a ver todos los profesores
                    </a>
                @else
                    <h2 class="text-xl font-semibold text-slate-900">No hay profesores disponibles</h2>
                    <p class="mt-2 text-slate-600">Por el momento no hay profesores activos para mostrar.</p>
                @endif
            </div>
        @else
            <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($profesores as $profesor)
                    <article class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-slate-950">
                                {{ $profesor->nombre }} {{ $profesor->apellido }}
                            </h2>

                            @if ($profesor->titulo_academico)
                                <p class="mt-1 text-sm font-medium text-blue-800">{{ $profesor->titulo_academico }}</p>
                            @endif

                            @if ($profesor->departamento)
                                <p class="mt-4 text-sm text-slate-700">
                                    <span class="font-semibold">Departamento:</span> {{ $profesor->departamento }}
                                </p>
                            @endif

                            @if ($profesor->oficina)
                                <p class="mt-2 text-sm text-slate-700">
                                    <span class="font-semibold">Oficina:</span> {{ $profesor->oficina }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-6 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                            <span class="text-sm text-slate-600">
                                {{ $profesor->grupos_count }} grupos asignados
                            </span>
                            <a class="rounded-lg border border-blue-800 px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-50" href="{{ route('profesores.show', $profesor) }}">
                                Ver perfil
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $profesores->links() }}
            </div>
        @endif
    </section>
@endsection
