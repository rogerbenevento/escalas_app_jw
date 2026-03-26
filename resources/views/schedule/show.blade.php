@extends('layouts.app')

@section('title', "Escala {$week}/{$year}")

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Escala salva</h1>
            <p class="text-sm text-slate-600">
                Semana ISO <strong>{{ $week }}</strong> de <strong>{{ $year }}</strong>
                — <span class="text-slate-500">Período:</span> <strong>{{ $weekRangeLabel }}</strong> <span class="text-slate-500">(segunda a domingo)</span>
            </p>
        </div>
        <a href="{{ route('schedule.index') }}" class="text-sm font-medium text-slate-700 hover:underline">Nova consulta</a>
    </div>

    @if ($empty)
        <p class="mt-8 rounded-xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500">
            Nenhum registro para esta semana e ano. Gere a escala em <a href="{{ route('scale.generate') }}" class="font-medium text-slate-800 underline">Gerar escala</a>.
        </p>
    @else
        <div class="mt-8 space-y-6">
            @foreach ($scale as $roleName => $slots)
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-800">{{ $roleName }}</h2>
                    <div class="mt-4 space-y-4">
                        @foreach ($slots as $slotName => $names)
                            <div class="rounded-lg border border-slate-100 bg-slate-50 p-4">
                                <p class="text-sm font-medium text-slate-700">{{ ucfirst($slotName) }}</p>
                                <ul class="mt-2 flex flex-wrap gap-2">
                                    @foreach ($names as $name)
                                        <li class="rounded-full bg-white px-3 py-1 text-sm text-slate-800">{{ $name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif
@endsection
