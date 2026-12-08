@extends('layouts.app')

@section('title', 'Tugas')

@section('content')
    <div class="mb-5">
        <h1 class="text-2xl font-semibold">Tugas saya</h1>
        <p class="text-sm text-neutral-600">{{ $pendingCount }} belum selesai · {{ $doneCount }} selesai</p>
    </div>

    {{-- Filter: di mobile dilipat lewat label "Filter" (tanpa JavaScript) --}}
    <div class="mb-6 rounded-lg bg-white p-4 shadow-sm ring-1 ring-black/5">
        <input type="checkbox" id="filter-toggle" class="peer hidden" @checked(request()->hasAny(['q', 'category', 'status', 'sort']))>
        <label for="filter-toggle" class="flex cursor-pointer items-center justify-between text-sm font-semibold sm:hidden">
            Cari &amp; filter <span class="text-ms-blue">Tampilkan</span>
        </label>

        <form method="GET" action="{{ route('tasks.index') }}"
              class="mt-3 hidden gap-3 peer-checked:grid sm:mt-0 sm:grid sm:grid-cols-4">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul tugas…"
                   class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue sm:col-span-4">

            <select name="category" class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="status" class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
                <option value="">Semua status</option>
                <option value="pending" @selected(request('status') === 'pending')>Belum selesai</option>
                <option value="done" @selected(request('status') === 'done')>Selesai</option>
            </select>

            <select name="sort" class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
                <option value="due" @selected(request('sort', 'due') === 'due')>Urut: Tenggat</option>
                <option value="newest" @selected(request('sort') === 'newest')>Urut: Terbaru</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md bg-ms-blue px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-ms-blue-dark">Terapkan</button>
                <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center rounded-md border border-neutral-400 bg-white px-4 py-2 text-sm font-semibold transition-colors hover:bg-neutral-100">Reset</a>
            </div>
        </form>
    </div>

    @if ($tasks->isEmpty())
        <div class="rounded-lg bg-white p-10 text-center shadow-sm ring-1 ring-black/5">
            @if (request()->hasAny(['q', 'category', 'status']))
                <p class="font-semibold">Tidak ada tugas yang cocok.</p>
                <p class="mt-1 text-sm text-neutral-600">Coba ubah atau reset filter.</p>
            @else
                <p class="font-semibold">Belum ada tugas.</p>
                <p class="mt-1 text-sm text-neutral-600">Klik tombol + untuk menambahkan tugas pertamamu.</p>
            @endif
        </div>
    @else
        <ul class="space-y-3">
            @foreach ($tasks as $task)
                <li class="flex gap-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-black/5 {{ $task->is_done ? 'opacity-70' : '' }}">

                    <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                aria-label="{{ $task->is_done ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                class="mt-0.5 grid size-6 place-items-center rounded-full border-2 transition-colors {{ $task->is_done ? 'border-ms-blue bg-ms-blue text-white' : 'border-neutral-400 hover:border-ms-blue' }}">
                            @if ($task->is_done)
                                <svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </button>
                    </form>

                    <div class="min-w-0 flex-1">
                        <h2 class="break-words font-semibold {{ $task->is_done ? 'text-neutral-500 line-through' : '' }}">{{ $task->title }}</h2>

                        @if ($task->description)
                            <p class="mt-1 break-words text-sm text-neutral-600">{{ str($task->description)->limit(140) }}</p>
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                            <span class="rounded bg-blue-50 px-2 py-0.5 font-semibold text-ms-blue">
                                {{ $task->category?->name ?? 'Tanpa kategori' }}
                            </span>

                            @if ($task->due_at)
                                <span class="text-neutral-600">{{ $task->due_at->translatedFormat('j M Y, H:i') }}</span>

                                @if ($task->isOverdue())
                                    <span class="rounded bg-red-100 px-2 py-0.5 font-semibold text-red-700">Terlambat</span>
                                @elseif ($task->isDueToday())
                                    <span class="rounded bg-yellow-100 px-2 py-0.5 font-semibold text-yellow-800">Hari ini</span>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-1 text-sm sm:flex-row sm:items-start sm:gap-3">
                        <a href="{{ route('tasks.edit', $task) }}" class="font-semibold text-ms-blue hover:underline">Edit</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold text-red-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">{{ $tasks->links() }}</div>
    @endif

    {{-- Tombol + melayang, hanya di mobile --}}
    <a href="{{ route('tasks.create') }}" aria-label="Tugas baru"
       class="fixed bottom-5 right-5 z-30 grid size-14 place-items-center rounded-full bg-ms-blue text-3xl leading-none text-white shadow-lg transition-colors hover:bg-ms-blue-dark sm:hidden"
       style="margin-bottom: env(safe-area-inset-bottom, 0px)">+</a>
@endsection
