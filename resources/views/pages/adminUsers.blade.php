@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>USERS</h1>

        @if (count($users) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <a href="{{ route('showUserAdmin', $user->id) }}" class="button">See</a>
                                <a href="{{ route('editUserAdmin', $user->id) }}" class="button">Edit</a>
                                <a href="" class="button">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Não há usuários cadastrados.</p>
        @endif
    </div>
@endsection
