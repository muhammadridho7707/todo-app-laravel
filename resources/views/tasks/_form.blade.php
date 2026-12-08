@php($task = $task ?? null)

<div class="space-y-5">
    <div>
        <label for="title" class="mb-1 block text-sm font-semibold">Judul tugas</label>
        <input id="title" name="title" type="text" value="{{ old('title', $task?->title) }}" maxlength="150" autofocus
               class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="mb-1 block text-sm font-semibold">Kategori</label>
        @if ($categories->isEmpty())
            <p class="text-sm text-neutral-600">
                Belum ada kategori.
                <a href="{{ route('categories.index') }}" class="font-semibold text-ms-blue hover:underline">Buat kategori dulu</a>.
            </p>
        @else
            <select id="category_id" name="category_id"
                    class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
                <option value="">Pilih kategori…</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $task?->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-neutral-600">
                Butuh kategori baru? <a href="{{ route('categories.index') }}" class="font-semibold text-ms-blue hover:underline">Kelola kategori</a>
            </p>
        @endif
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-semibold">Deskripsi <span class="font-normal text-neutral-500">(opsional)</span></label>
        <textarea id="description" name="description" rows="4"
                  class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">{{ old('description', $task?->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="due_at" class="mb-1 block text-sm font-semibold">Tenggat <span class="font-normal text-neutral-500">(opsional)</span></label>
        <input id="due_at" name="due_at" type="datetime-local" value="{{ old('due_at', $task?->due_at?->format('Y-m-d\TH:i')) }}"
               class="block w-full rounded-md border border-neutral-400 bg-white px-3 py-2 text-sm focus:border-ms-blue focus:outline-2 focus:outline-ms-blue">
        @error('due_at') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center rounded-md border border-neutral-400 bg-white px-5 py-2 text-sm font-semibold transition-colors hover:bg-neutral-100">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-ms-blue px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-ms-blue-dark">Simpan</button>
    </div>
</div>
