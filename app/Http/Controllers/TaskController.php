<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = Task::with('category')
            ->when($request->query('q'), fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->when($request->query('category'), fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->query('status') === 'done', fn ($q) => $q->where('is_done', true))
            ->when($request->query('status') === 'pending', fn ($q) => $q->where('is_done', false))
            ->when(
                $request->query('sort') === 'newest',
                fn ($q) => $q->latest(),
                fn ($q) => $q->orderBy('is_done')->orderByRaw('due_at is null')->orderBy('due_at')
            )
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', [
            'tasks' => $tasks,
            'categories' => Category::orderBy('name')->get(),
            'pendingCount' => Task::where('is_done', false)->count(),
            'doneCount' => Task::where('is_done', true)->count(),
        ]);
    }

    public function create(): View
    {
        return view('tasks.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        Task::create($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $task->update(['is_done' => ! $task->is_done]);

        return back();
    }
}
