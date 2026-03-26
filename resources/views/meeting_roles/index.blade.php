@extends('layouts.app')

@section('title', 'Funções da reunião')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-semibold text-slate-800">Funções da reunião</h1>
        <a href="{{ route('meeting-roles.create') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Nova função</a>
    </div>

    <div class="mt-6 space-y-6">
        @forelse ($roles as $role)
            <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                    <h2 class="text-lg font-semibold text-slate-800">{{ $role->name }}</h2>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('meeting-roles.edit', $role) }}" class="text-sm text-slate-700 hover:underline">Editar</a>
                        <form action="{{ route('meeting-roles.destroy', $role) }}" method="post" onsubmit="return confirm('Remover esta função e todos os slots?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:underline">Excluir função</button>
                        </form>
                    </div>
                </div>
                <ul class="mt-4 space-y-3 border-t border-slate-100 pt-4">
                    @foreach ($role->slots as $slot)
                        <li class="text-sm">
                            <span class="font-medium text-slate-800">{{ $slot->name }}</span>
                            <span class="text-slate-500">— {{ $slot->quantity }} {{ $slot->quantity === 1 ? 'pessoa' : 'pessoas' }}</span>
                            <div class="mt-1 text-slate-600">
                                Cargos:
                                {{ $slot->allowedRoles->pluck('role')->join(', ') ?: '—' }}
                            </div>
                        </li>
                    @endforeach
                </ul>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500">Nenhuma função cadastrada.</p>
        @endforelse
    </div>
@endsection
