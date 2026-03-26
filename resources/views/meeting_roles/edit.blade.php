@extends('layouts.app')

@section('title', 'Editar função')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-800">Editar função da reunião</h1>
    <p class="mt-2 text-sm text-slate-600">Atualize o nome da função e os slots (nome, quantidade e cargos permitidos).</p>

    <form action="{{ route('meeting-roles.update', $role) }}" method="post" class="mt-6 space-y-6">
        @csrf
        @method('PUT')
        <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <label for="name" class="block text-sm font-medium text-slate-700">Nome da função</label>
            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" required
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
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Atualizar</button>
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
                    <input type="text" data-field="name" required
                        class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        placeholder="Ex.: líder">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Quantidade</label>
                    <input type="number" data-field="quantity" min="1" value="1" required
                        class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                </div>
            </div>
            <fieldset class="mt-4">
                <legend class="text-sm font-medium text-slate-700">Cargos permitidos</legend>
                <div class="mt-2 flex flex-wrap gap-4">
                    @foreach (['anciao' => 'Ancião', 'servo' => 'Servo', 'publicador' => 'Publicador'] as $value => $label)
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" data-field="allowed_roles" value="{{ $value }}" class="rounded border-slate-300 text-slate-800 focus:ring-slate-500">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </div>
    </template>

    @php
        $initialSlots = old('slots');
        if (! is_array($initialSlots)) {
            $initialSlots = $role->slots->map(function ($slot) {
                return [
                    'name' => $slot->name,
                    'quantity' => (int) $slot->quantity,
                    'allowed_roles' => $slot->allowedRoles->pluck('role')->values()->all(),
                ];
            })->all();
        }
    @endphp

    <script>
        (function () {
            const wrapper = document.getElementById('slots-wrapper');
            const tpl = document.getElementById('slot-template');
            const initialSlots = @json($initialSlots);
            let idx = 0;

            function renumber() {
                const rows = wrapper.querySelectorAll('.slot-row');
                rows.forEach(function (row, i) {
                    const label = row.querySelector('.slot-num');
                    if (label) label.textContent = String(i + 1);
                });
            }

            function setInputNames(row, currentIdx) {
                const nameInput = row.querySelector('input[data-field="name"]');
                const quantityInput = row.querySelector('input[data-field="quantity"]');
                const allowedInputs = row.querySelectorAll('input[data-field="allowed_roles"]');

                nameInput.name = `slots[${currentIdx}][name]`;
                quantityInput.name = `slots[${currentIdx}][quantity]`;
                allowedInputs.forEach(function (input) {
                    input.name = `slots[${currentIdx}][allowed_roles][]`;
                });
            }

            function addSlot(data) {
                const div = document.createElement('div');
                div.innerHTML = tpl.innerHTML.trim();
                const row = div.firstElementChild;
                const currentIdx = idx;
                idx += 1;

                setInputNames(row, currentIdx);

                if (data && typeof data === 'object') {
                    const nameInput = row.querySelector('input[data-field="name"]');
                    const quantityInput = row.querySelector('input[data-field="quantity"]');
                    const allowedInputs = row.querySelectorAll('input[data-field="allowed_roles"]');
                    nameInput.value = data.name || '';
                    quantityInput.value = data.quantity || 1;

                    const allowed = Array.isArray(data.allowed_roles) ? data.allowed_roles.map(String) : [];
                    allowedInputs.forEach(function (input) {
                        input.checked = allowed.includes(String(input.value));
                    });
                }

                wrapper.appendChild(row);
                row.querySelector('.remove-slot').addEventListener('click', function () {
                    row.remove();
                    renumber();
                });
                renumber();
            }

            document.getElementById('add-slot').addEventListener('click', function () {
                addSlot(null);
            });

            if (Array.isArray(initialSlots) && initialSlots.length > 0) {
                initialSlots.forEach(function (slot) {
                    addSlot(slot);
                });
            } else {
                addSlot(null);
            }
        })();
    </script>
@endsection
