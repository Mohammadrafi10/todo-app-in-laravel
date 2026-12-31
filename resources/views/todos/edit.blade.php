@extends('layout.master')

@section('title', 'Categories')

@section('content')
    <nav class="navbar navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Todos</span>
            <a class="btn btn-primary ms-auto" href="{{ route('todos.index') }}">
                todos
            </a>
        </div>
    </nav>
    <main class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-4">Edit todos</h1>
                <form method="POST" action="{{ route('todos.update', $todos) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $todos->title) }}"
                            required
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                        >
                            <option value="">Select a category</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $todos->category_id) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input
                            id="status"
                            name="status"
                            type="checkbox"
                            class="form-check-input @error('status') is-invalid @enderror"
                            value="1"
                            @checked(old('status', $todos->status))
                        >
                        <label for="status" class="form-check-label">Status</label>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </main>
@endsection
