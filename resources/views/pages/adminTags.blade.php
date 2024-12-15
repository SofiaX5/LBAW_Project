@extends('layouts.admin')

@section('title', 'Manage Tags')

@section('content')
<section id="manage_tags" class="container-content p-5">
    <h1 class="fs-1 fw-bold mb-4">Tags</h1>

    <div class="d-flex justify-content-around flex-md-row flex-sm-column flex-column gap-6">
        <div class="tags-list">
            <h2 class="fs-2 fw-bold mb-3">Current Tags</h2>
            <table id="tag-table" class="table table-bordered w-[500px]">
                <thead>
                    <tr>
                        <th class="fs-3 p-3">Name</th>
                        <th class="fs-3 p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tags as $tag)
                    <tr>
                        <td class="fs-4 p-3">{{ $tag->name }}</td>
                        <td class="fs-4 p-3">
                            <!-- Botão para Eliminar -->
                            <form method="POST" action="{{ route('admin.tags.delete', ['id' => $tag->id]) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button delete-button d-flex align-items-center h-[40px]"
                                    onclick="return confirm('Are you sure you want to delete this tag?')"> Delete </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <div id="tag-new" class="create-tag ">
            <h2 class="fs-2 fw-bold mt-2 mb-4">Create New Tag</h2>
            <form method="POST" action="{{ route('admin.tags.create') }}" class="ml-6 pl-6 mr-6 pr-6">
                @csrf
                <div class="form-group mb-3">
                    <label for="tag_name" >Tag Name:</label>
                    <input type="text" name="name" id="tag_name" placeholder="Enter tag name" required>
                @if ($errors->has('name'))
                    <span class="error">
                    {{ $errors->first('name') }}
                    </span>
                @endif
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="button">Create Tag</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
