<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Catatan Tugas') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ms-bg font-sans text-neutral-900 antialiased">

    <header class="sticky top-0 z-20 border-b border-neutral-200 bg-white">
        <div class="mx-auto flex h-14 max-w-4xl items-center justify-between px-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('tasks.index') }}" class="flex items-center gap-2 font-semibold">
                    <span class="grid size-7 place-items-center rounded-md bg-ms-blue text-white">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ config('app.name') }}
                </a>
                <nav class="flex gap-4 text-sm">
                    <a href="{{ route('tasks.index') }}"
                       class="{{ request()->routeIs('tasks.*') ? 'font-semibold text-ms-blue' : 'text-neutral-600 hover:text-ms-blue' }}">Tugas</a>
                    <a href="{{ route('categories.index') }}"
                       class="{{ request()->routeIs('categories.*') ? 'font-semibold text-ms-blue' : 'text-neutral-600 hover:text-ms-blue' }}">Kategori</a>
                </nav>
            </div>
            <a href="{{ route('tasks.create') }}"
               class="hidden items-center rounded-md bg-ms-blue px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-ms-blue-dark sm:inline-flex">
                + Tugas Baru
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 pb-28 pt-6 sm:pb-10">
        @if (session('success'))
            <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
