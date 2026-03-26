<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) — Escalas</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Docker / ambiente sem Node: evita erro "Vite manifest not found" --}}
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-slate-800">Escalas</a>
            <span class="hidden text-xs text-slate-400 sm:inline">/painel</span>
            <nav class="flex flex-wrap items-center gap-3 text-sm font-medium text-slate-600">
                <a href="{{ route('people.index') }}" class="rounded-md px-2 py-1 hover:bg-slate-100 hover:text-slate-900">Pessoas</a>
                <a href="{{ route('meeting-roles.index') }}" class="rounded-md px-2 py-1 hover:bg-slate-100 hover:text-slate-900">Funções</a>
                <a href="{{ route('restrictions.index') }}" class="rounded-md px-2 py-1 hover:bg-slate-100 hover:text-slate-900">Restrições</a>
                <a href="{{ route('scale.generate') }}" class="rounded-md px-2 py-1 hover:bg-slate-100 hover:text-slate-900">Gerar escala</a>
                <a href="{{ route('schedule.index') }}" class="rounded-md px-2 py-1 hover:bg-slate-100 hover:text-slate-900">Consultar</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                <p class="font-medium">Corrija os campos abaixo:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
