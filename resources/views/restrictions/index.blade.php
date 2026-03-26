@extends('layouts.app')

@section('title', 'Restrições')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-800">Restrições entre pessoas</h1>
    <p class="mt-2 text-sm text-slate-600">Se uma pessoa for escolhida em um trabalho, a outra não poderá ser designada no mesmo trabalho no mesmo dia.</p>

    <form action="{{ route('restrictions.store') }}" method="post" class="mt-6 max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label for="person_a_id" class="block text-sm font-medium text-slate-700">Primeira pessoa</label>
            <select name="person_a_id" id="person_a_id" required class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                <option value="">Selecione…</option>
                @foreach ($people as $p)
                    <option value="{{ $p->id }}" @selected((int) old('person_a_id') === (int) $p->id)>{{ $p->name }} ({{ $p->role }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="person_b_id" class="block text-sm font-medium text-slate-700">Segunda pessoa</label>
            <select name="person_b_id" id="person_b_id" required class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                <option value="">Selecione…</option>
                @foreach ($people as $p)
                    <option value="{{ $p->id }}" @selected((int) old('person_b_id') === (int) $p->id)>{{ $p->name }} ({{ $p->role }})</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Adicionar restrição</button>
    </form>

    <div class="mt-10 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pessoa A</th>
                    <th class="px-4 py-3">Pessoa B</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($restrictions as $r)
                    <tr>
                        <td class="px-4 py-3 text-slate-800">{{ $r->personA->name }}</td>
                        <td class="px-4 py-3 text-slate-800">{{ $r->personB->name }}</td>
                        <td class="px-4 py-3 text-right">
                            <form action="{{ route('restrictions.destroy', $r) }}" method="post" class="inline" onsubmit="return confirm('Remover esta restrição?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-500">Nenhuma restrição cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
