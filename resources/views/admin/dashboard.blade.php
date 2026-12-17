@extends('layouts.app')

@section('title', 'Administración | ProfeHub')

@section('content')
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Panel de administración</h1>
        <p class="mt-2 text-slate-600">Bienvenido, {{ auth()->user()->name }}.</p>
    </section>
@endsection
