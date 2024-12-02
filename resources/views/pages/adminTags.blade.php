@extends('layouts.admin')

@section('title', 'Manage Tags')

@section('content')
<section id="manage_tags" class="container-content">
    <h1 class="fs-2 fw-bold mb-4">Manage Tags</h1>

    <!-- Lista de Tags Atuais -->
    <div class="tags-list">
        <h2 class="fs-4 mb-3">Current Tags</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tags as $tag)
                <tr>
                    <td>{{ $tag->id }}</td>
                    <td>{{ $tag->name }}</td>
                    <td>
                        <!-- Botão para Eliminar -->
                        <form method="POST" action="{{ route('admin.tags.delete', ['id' => $tag->id]) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this tag?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Formulário para Criar Nova Tag -->
    <div class="create-tag mt-5">
        <h2 class="fs-4 mb-3">Create New Tag</h2>
        <form method="POST" action="{{ route('admin.tags.create') }}">
            @csrf
            <div class="form-group mb-3">
                <label for="tag_name">Tag Name:</label>
                <input type="text" name="name" id="tag_name" class="form-control" placeholder="Enter tag name" required>
            </div>
            <button type="submit" class="btn btn-primary">Create Tag</button>
        </form>
    </div>
</section>
@endsection
