@extends('layouts.admin')

@section('content')

<section>
    <div class="container-content p-5">
        <h1 class="fs-1 fw-bold mb-6"> Users </h1>

        @if (count($users) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="fs-4 p-3">Name</th>
                        <th class="fs-4 p-3">Username</th>
                        <th class="fs-4 p-3">Email</th>
                        <th class="fs-4 p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="fs-5 p-3">{{ $user->name }}</td>
                            <td class="fs-5 p-3">{{ $user->username }}</td>
                            <td class="fs-5 p-3">{{ $user->email }}</td>
                            <td class="fs-5 p-3">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="button">See</a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="button">Edit</a>
                                <form action="{{ route('admin.users.destroy', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Não há usuários cadastrados.</p>
        @endif
    </div>
</section>
@endsection
