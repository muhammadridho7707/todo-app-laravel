@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <h1 class="mb-5 text-2xl font-semibold">Kategori</h1>

    <form method="POST" action="{{ route('categories.store') }}"
          class="mb-6 rounded-lg bg-white p-4 shadow-sm ring-1 ring-black/5">
        @csrf
        <label for="new-name" class="mb-1 block text-sm font-semibold">Kategori baru</label>
        <div class="flex gap-2">
            <input id="new-name" name="name" type="text" maxlength="50" placeholder="Contoh: Belanja"
                   value="{{ old('name') }}"
                   class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-ms-blue px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-ms-blue-dark">Tambah</button>
        </div>
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </form>

    @if ($categories->isEmpty())
        <div class="rounded-lg bg-white p-10 text-center shadow-sm ring-1 ring-black/5">
            <p class="font-semibold">Belum ada kategori.</p>
            <p class="mt-1 text-sm text-neutral-600">Tambahkan kategori pertamamu di atas.</p>
        </div>
    @else
        <ul class="space-y-3">
            @foreach ($categories as $category)
                <li class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-black/5">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <form method="POST" action="{{ route('categories.update', $category) }}" class="flex flex-1 gap-2">
                            @csrf
                            @method('PUT')
                            <input name="name" type="text" maxlength="50" value="{{ $category->name }}" aria-label="Nama kategori"
                                   class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
                            <button type="submit" class="inline-flex items-center justify-center rounded-md border border-neutral-400 bg-white px-4 py-2 text-sm font-semibold transition-colors hover:bg-neutral-100">Simpan</button>
                        </form>

                        <div class="flex items-center justify-between gap-4 sm:justify-end">
                            <span class="text-xs text-neutral-600">{{ $category->tasks_count }} tugas</span>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('Hapus kategori ini? Tugas di dalamnya akan menjadi Tanpa kategori.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
