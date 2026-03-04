@extends('layouts.app')

@section('title', 'Minha lista de tarefas')

<script src="https://cdn.tailwindcss.com"></script>

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Minha lista de tarefas</h1>

    <form action="{{ route('todos.store') }}" method="POST" class="mb-8 flex gap-2">
        @csrf
        <input type="text" name="title" placeholder="Nova tarefa..." required
            class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-800">
        <button type="submit" class="px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded hover:opacity-90">
            Adicionar
        </button>
    </form>

    <ul class="space-y-2">
        @forelse ($todos as $todo)
            <li class="flex items-center gap-3 p-3 border border-gray-200 dark:border-gray-700 rounded {{ $todo->completed ? 'opacity-60 bg-red-500 text-black' : '' }}">
                <form action="{{ route('todos.update', $todo) }}" method="POST" class="flex items-center gap-3 flex-1">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="title" value="{{ $todo->title }}">
                    <input type="checkbox" name="completed" value="1" {{ $todo->completed ? 'checked' : '' }}
                        class="rounded js-todo-checkbox">
                    <span class="flex-1">{{ $todo->title }}</span>
                    <a href="{{ route('todos.edit', $todo) }}" class="text-sm text-blue-600 dark:text-blue-400">Editar</a>
                </form>
                <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Remover esta tarefa?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 dark:text-red-400 text-sm">Excluir</button>
                </form>
            </li>
        @empty
            <li class="text-gray-500 dark:text-gray-400">Nenhuma tarefa ainda. Adicione uma acima.</li>
        @endforelse
    </ul>
@endsection
