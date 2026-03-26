@extends('layouts.app')

@section('title', 'Nova pessoa')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-800">Nova pessoa</h1>

    <form action="{{ route('people.store') }}" method="post" class="mt-6 max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Nome</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
        </div>
        <div>
            <label for="role" class="block text-sm font-medium text-slate-700">Cargo</label>
            <select name="role" id="role" required class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                @foreach (['anciao' => 'Ancião', 'servo' => 'Servo', 'publicador' => 'Publicador'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Outros cargos podem ser adicionados depois via API ou ajuste do formulário.</p>
        </div>
        <div class="flex items-center gap-2">
            <input type="hidden" name="active" value="0">
            <input type="checkbox" name="active" id="active" value="1" class="rounded border-slate-300 text-slate-800 focus:ring-slate-500" @checked(old('active', true))>
            <label for="active" class="text-sm text-slate-700">Ativo</label>
        </div>
        @if ($meetingRoleGroups->isNotEmpty())
            @php
                $blockedSelected = array_map('intval', (array) old('blocked_meeting_role_ids', []));
            @endphp
            <fieldset class="border-t border-slate-200 pt-4">
                <legend class="text-sm font-medium text-slate-700">Funções de reunião</legend>
                <p class="mt-1 text-xs text-slate-500">Marque as funções em que esta pessoa <strong>não</strong> deve ser designada (por exemplo, ancião que não faz indicador ou microfone volante).</p>
                <div class="mt-3 max-h-48 space-y-2 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50 p-3">
                    @foreach ($meetingRoleGroups as $group)
                        <label class="flex cursor-pointer items-start gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="blocked_meeting_role_ids[]" value="{{ $group->checkbox_value }}"
                                class="mt-0.5 rounded border-slate-300 text-slate-800 focus:ring-slate-500"
                                @checked(count(array_intersect($group->ids, $blockedSelected)) > 0)>
                            <span>Não designar para: {{ $group->name }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endif
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Salvar</button>
            <a href="{{ route('people.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancelar</a>
        </div>
    </form>
@endsection
