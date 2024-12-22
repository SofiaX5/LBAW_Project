@extends('layouts.admin')

@section('content')

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<section>
    <div class="container-content p-5">
        <div class="d-flex align-items-start justify-content-between gap-6">
            <h1 class="fs-1 fw-bold"> Users </h1>
            <a id="createUserButton" class="button d-flex align-items-center h-[40px]" href="{{ route('admin.users.create') }}"> Create New User </a>
        </div>

        <div class="search-container ml-2 mr-2">
            <form action="{{ route('admin.users.index') }}" method="GET">
                <input type="text" name="query" placeholder="Search..." class="search-bar" value="{{ request('query') }}">
            </form>
        </div>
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
        @if (count($users) > 0)
            <div class="pagination-container fs-4 mt-3 mb-3">
            {{ $users->appends(request()->input())->links('pagination::bootstrap-5') }}
            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="fs-3 p-3"></th>
                        <th class="fs-3 p-3">Name</th>
                        <th class="fs-3 p-3">Username</th>
                        <th class="fs-3 p-3">Email</th>
                        <th class="fs-3 p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="fs-4 p-3">
                                @if (empty($user->image->url))
                                    <img class="profile-img-big" width="70" height="70" src="/icons/profile.png" alt="Profile Image">
                                @else
                                    <img class="profile-img-big custom-img-big" width="70" height="70" src="{{ asset('storage/' . $user->image->url) }}" alt="Profile Image">
                                @endif
                            </td>
                            <td class="fs-4 p-3">{{ $user->name }}</td>
                            <td class="fs-4 p-3">{{ $user->username }}</td>
                            <td class="fs-4 p-3">{{ $user->email }}</td>
                            <td>
                                <div class="d-flex gap-3">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="button">See</a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="button">Edit</a>
                                <form action="{{ route('admin.users.destroy', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button delete-button ml-3">Delete</button>
                                </form>
                                @if (!$user->blocked)
                                <form action="{{ route('admin.users.block', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to block this user?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="button report-button ml-3">Block</button>
                                </form>
                                @else
                                <form action="{{ route('admin.users.unblock', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to unblock this user?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="button report-button ml-3">Unblock</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="fs-3"> No users.</p>
        @endif
    </div>
</section>
@endsection
