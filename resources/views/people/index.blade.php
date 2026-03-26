@extends('layouts.app')

@section('title', 'Pessoas')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-semibold text-slate-800">Pessoas</h1>
        <a href="{{ route('people.create') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Nova pessoa</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Cargo</th>
                    <th class="px-4 py-3">Ativo</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($people as $person)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $person->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $person->role }}</td>
                        <td class="px-4 py-3">
                            @if ($person->active)
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">Sim</span>
                            @else
                                <span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-medium text-slate-700">Não</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('people.edit', $person) }}" class="text-slate-700 hover:underline">Editar</a>
                            <form action="{{ route('people.destroy', $person) }}" method="post" class="ml-3 inline" onsubmit="return confirm('Remover esta pessoa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">Nenhuma pessoa cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
