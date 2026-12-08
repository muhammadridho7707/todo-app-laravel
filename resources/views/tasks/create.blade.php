@extends('layouts.app')

@section('title', 'Tugas Baru')

@section('content')
    <h1 class="mb-5 text-2xl font-semibold">Tugas baru</h1>

    <form method="POST" action="{{ route('tasks.store') }}" class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-6">
        @csrf
        @include('tasks._form')
    </form>
@endsection
