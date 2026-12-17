@extends('layouts.app')

@section('title', $profesor->nombre.' '.$profesor->apellido.' | ProfeHub')

@section('content')
    <div class="mx-auto max-w-5xl">
        <a class="inline-flex items-center gap-2 font-semibold text-blue-800 hover:text-blue-950" href="{{ route('profesores.index') }}">
            <span aria-hidden="true">&larr;</span>
            Volver al directorio
        </a>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8" aria-labelledby="profesor-name">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-800">Perfil del profesor</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950" id="profesor-name">
                {{ $profesor->nombre }} {{ $profesor->apellido }}
            </h1>

            <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                @if ($profesor->titulo_academico)
                    <div>
                        <dt class="text-sm font-semibold text-slate-600">Título académico</dt>
                        <dd class="mt-1 text-slate-900">{{ $profesor->titulo_academico }}</dd>
                    </div>
                @endif
                @if ($profesor->departamento)
                    <div>
                        <dt class="text-sm font-semibold text-slate-600">Departamento</dt>
                        <dd class="mt-1 text-slate-900">{{ $profesor->departamento }}</dd>
                    </div>
                @endif
                @if ($profesor->correo)
                    <div>
                        <dt class="text-sm font-semibold text-slate-600">Correo institucional</dt>
                        <dd class="mt-1">
                            <a class="text-blue-800 underline hover:text-blue-950" href="mailto:{{ $profesor->correo }}">
                                {{ $profesor->correo }}
                            </a>
                        </dd>
                    </div>
                @endif
                @if ($profesor->oficina)
                    <div>
                        <dt class="text-sm font-semibold text-slate-600">Oficina</dt>
                        <dd class="mt-1 text-slate-900">{{ $profesor->oficina }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section class="mt-10" aria-labelledby="materias-heading">
            <h2 class="text-2xl font-bold tracking-tight text-slate-950" id="materias-heading">Materias y grupos</h2>

            @if ($materias->isEmpty())
                <div class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-8 text-slate-600">
                    Este profesor todavía no tiene materias ni grupos activos asignados.
                </div>
            @else
                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    @foreach ($materias as $materia)
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-semibold uppercase tracking-wide text-blue-800">{{ $materia->codigo }}</p>
                            <h3 class="mt-1 text-xl font-semibold text-slate-950">{{ $materia->nombre }}</h3>
                            @if ($materia->creditos !== null)
                                <p class="mt-2 text-sm text-slate-600">Créditos: {{ $materia->creditos }}</p>
                            @endif

                            <h4 class="mt-5 font-semibold text-slate-800">Grupos y horarios</h4>
                            <ul class="mt-2 space-y-2">
                                @foreach ($profesor->grupos->where('materia_id', $materia->id) as $grupo)
                                    <li class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                        <span class="font-semibold">{{ $grupo->codigo }}</span>
                                        <span class="block">{{ $grupo->horario ?: 'Horario por confirmar' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
