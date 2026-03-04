<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', ['todos' => $todos]);
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);
        Todo::create([
            'title' => $validated['title'],
            'completed' => false,
        ]);
        return redirect()->route('todos.index', [], 303)->with('success', 'Tarefa criada.');
    }

    public function show(string $id)
    {
        return redirect()->route('todos.index', [], 303);
    }

    public function edit(string $id)
    {
        $todo = Todo::findOrFail($id);
        return view('todos.edit', ['todo' => $todo]);
    }

    public function update(Request $request, string $id)
    {
        $todo = Todo::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'completed' => 'boolean',
        ]);
        $todo->update([
            'title' => $request->input('title'),
            'completed' => $request->boolean('completed'),
        ]);
        return redirect()->route('todos.index', [], 303)->with('success', 'Tarefa atualizada.');
    }

    public function destroy(string $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();
        return redirect()->route('todos.index', [], 303)->with('success', 'Tarefa removida.');
    }
}
