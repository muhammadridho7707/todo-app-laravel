@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
    <h1 class="mb-5 text-2xl font-semibold">Edit tugas</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-6">
        @csrf
        @method('PUT')
        @include('tasks._form', ['task' => $task])
    </form>
@endsection
