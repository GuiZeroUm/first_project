@extends('layouts.app')

@section('title', 'Nova tarefa')

<script src="https://cdn.tailwindcss.com"></script>

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Nova tarefa</h1>

    @if ($errors->any())
        <ul class="mb-4 text-red-600 dark:text-red-400 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('todos.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="title" class="block text-sm font-medium mb-1">Título</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-800">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded">
                Criar
            </button>
            <a href="{{ route('todos.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded">
                Voltar
            </a>
        </div>
    </form>
@endsection
