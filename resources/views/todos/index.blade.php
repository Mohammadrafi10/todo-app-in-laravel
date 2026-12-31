@extends('layout.master')

@section('title', 'Categories')

@section('content')
    <nav class="navbar navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Categories</span>
            <div class="d-flex gap-2 ms-auto">
                <a class="btn btn-primary" href="{{ route('todos.create') }}">
                    Create todos
                </a>
                <a class="btn btn-primary" href="{{ route('categories.create') }}">
                    create category
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">todo list</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Title</th>
                                <th scope="col">status</th>
                                <th scope="col">category type</th>
                                <th scope="col">Created at</th>
                                <th scope="col">Edited at</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($todos as $todo)
                                <tr>
                                    <th scope="row">{{ $todo->id }}</th>
                                    <td>{{ $todo->title }}</td>
                                    <td>{{ $todo->status ? 'completed' : 'left' }}</td>
                                    <td>{{ $todo->category->name }}</td>
                                    <td>{{ $todo->created_at }}</td>
                                    <td>{{ $todo->updated_at }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('todos.edit', $todo) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('todos.destroy', $todo) }}"
                                                onsubmit="return confirm('Delete this todo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection
