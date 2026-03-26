@extends('layouts.app')

@section('title', 'Nova função')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-800">Nova função da reunião</h1>
    <p class="mt-2 text-sm text-slate-600">Defina o nome da função e um ou mais slots (nome, quantidade e cargos permitidos).</p>

    <form action="{{ route('meeting-roles.store') }}" method="post" class="mt-6 space-y-6">
        @csrf
        <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <label for="name" class="block text-sm font-medium text-slate-700">Nome da função</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                placeholder="Ex.: Indicadores">
        </div>

        <div>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-medium text-slate-800">Slots</h2>
                <button type="button" id="add-slot" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Adicionar slot</button>
            </div>
            <div id="slots-wrapper" class="mt-4 space-y-4"></div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Salvar</button>
            <a href="{{ route('meeting-roles.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancelar</a>
        </div>
    </form>

    <template id="slot-template">
        <div class="slot-row rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <p class="text-sm font-medium text-slate-500">Slot <span class="slot-num"></span></p>
                <button type="button" class="remove-slot text-sm text-red-600 hover:underline">Remover</button>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Nome do slot</label>
                    <input type="text" name="slots[__i__][name]" required
                        class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        placeholder="Ex.: líder">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Quantidade</label>
                    <input type="number" name="slots[__i__][quantity]" min="1" value="1" required
                        class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                </div>
            </div>
            <fieldset class="mt-4">
                <legend class="text-sm font-medium text-slate-700">Cargos permitidos</legend>
                <div class="mt-2 flex flex-wrap gap-4">
                    @foreach (['anciao' => 'Ancião', 'servo' => 'Servo', 'publicador' => 'Publicador'] as $value => $label)
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="slots[__i__][allowed_roles][]" value="{{ $value }}" class="rounded border-slate-300 text-slate-800 focus:ring-slate-500">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </div>
    </template>

    <script>
        (function () {
            const wrapper = document.getElementById('slots-wrapper');
            const tpl = document.getElementById('slot-template');
            let idx = 0;

            function renumber() {
                const rows = wrapper.querySelectorAll('.slot-row');
                rows.forEach(function (row, i) {
                    const label = row.querySelector('.slot-num');
                    if (label) label.textContent = String(i + 1);
                });
            }

            function addSlot() {
                const html = tpl.innerHTML.replaceAll('__i__', String(idx));
                const div = document.createElement('div');
                div.innerHTML = html.trim();
                const row = div.firstElementChild;
                idx += 1;
                wrapper.appendChild(row);
                row.querySelector('.remove-slot').addEventListener('click', function () {
                    row.remove();
                    renumber();
                });
                renumber();
            }

            document.getElementById('add-slot').addEventListener('click', addSlot);
            addSlot();
        })();
    </script>
@endsection
