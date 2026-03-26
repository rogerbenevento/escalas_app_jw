@extends('layouts.app')

@section('title', 'Início')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-800">Painel</h1>
    <p class="mt-2 text-slate-600">Gerencie pessoas, funções da reunião, restrições e geração de escalas.</p>

    <ul class="mt-8 grid gap-4 sm:grid-cols-2">
        <li>
            <a href="{{ route('people.index') }}" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-slate-300 hover:shadow">
                <h2 class="font-semibold text-slate-800">Pessoas</h2>
                <p class="mt-1 text-sm text-slate-600">Cadastro, cargos e status ativo.</p>
            </a>
        </li>
        <li>
            <a href="{{ route('meeting-roles.index') }}" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-slate-300 hover:shadow">
                <h2 class="font-semibold text-slate-800">Funções da reunião</h2>
                <p class="mt-1 text-sm text-slate-600">Funções, slots e cargos permitidos.</p>
            </a>
        </li>
        <li>
            <a href="{{ route('restrictions.index') }}" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-slate-300 hover:shadow">
                <h2 class="font-semibold text-slate-800">Restrições</h2>
                <p class="mt-1 text-sm text-slate-600">Quem não pode servir na mesma escala.</p>
            </a>
        </li>
        <li>
            <a href="{{ route('scale.generate') }}" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-slate-300 hover:shadow">
                <h2 class="font-semibold text-slate-800">Gerar escala</h2>
                <p class="mt-1 text-sm text-slate-600">Semana, ano e motor de regras.</p>
            </a>
        </li>
        <li class="sm:col-span-2">
            <a href="{{ route('schedule.index') }}" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-slate-300 hover:shadow">
                <h2 class="font-semibold text-slate-800">Consultar escala</h2>
                <p class="mt-1 text-sm text-slate-600">Ver histórico gravado por semana e ano.</p>
            </a>
        </li>
    </ul>

    <p class="mt-10 text-sm text-slate-500">
        A interface web fica em <code class="rounded bg-slate-200 px-1">/painel</code> para não conflitar com a API JSON (<code class="rounded bg-slate-200 px-1">GET /people</code>, <code class="rounded bg-slate-200 px-1">POST /generate-scale</code>, etc.).
    </p>
@endsection
