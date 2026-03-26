@extends('layouts.app')

@section('title', 'Consultar escala')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-800">Consultar escala</h1>
    <p class="mt-2 text-sm text-slate-600">Informe a semana (ISO) e o ano para ver o que está gravado no histórico.</p>

    <form action="{{ route('schedule.lookup') }}" method="post" class="mt-6 max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="week" class="block text-sm font-medium text-slate-700">Semana</label>
                <input type="number" name="week" id="week" min="1" max="53" value="{{ old('week', $week) }}" required
                    class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
            </div>
            <div>
                <label for="year" class="block text-sm font-medium text-slate-700">Ano</label>
                <input type="number" name="year" id="year" min="2000" max="2100" value="{{ old('year', $year) }}" required
                    class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
            </div>
        </div>

        @include('partials.iso-week-range-hint')

        <button type="submit" class="mt-4 rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Buscar</button>
    </form>
@endsection
