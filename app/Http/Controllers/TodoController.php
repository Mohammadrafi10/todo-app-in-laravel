<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Models\Category;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();

        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('todos.create', compact('categories'));
    }

    public function store(TodoRequest $request): RedirectResponse
    {
        Todo::create($request->validated());

        return redirect()->route('todos.index');
    }

    public function edit(Todo $todos): View
    {
        $categories = Category::all();

        return view('todos.edit', compact('todos', 'categories'));
    }

    public function update(TodoRequest $request, Todo $todos): RedirectResponse
    {
        $todos->update($request->validated());

        return redirect()->route('todos.index');
    }

    public function destroy(Todo $todos): RedirectResponse
    {
        $todos->delete();

        return redirect()->route('todos.index');
    }
}
