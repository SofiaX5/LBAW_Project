@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@section('title', 'User')

@section('content')

<section id="profile-edit" class="d-flex justify-content-center">
    <div id="profile-edit-container" class="container-content w-75">
        @if (Auth::guard('admin')->check())
        <form method="POST" action="{{ route('admin.users.update', ['id' => $user->id]) }}" enctype="multipart/form-data">
        @else
        <form method="POST" action="{{ route('users.update', ['id' => $user->id]) }}" enctype="multipart/form-data">
        @endif
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="PUT">

            <h1 id="title-profile" class="fw-bold mb-4"> Edit Profile</h1>
            <div class="d-flex justify-content-evenly flex-md-row flex-sm-column flex-column gap-6 mt-6">
                <div class="d-flex flex-column align-items-center gap-6">
                    @if (empty($user->image->url))
                        <img id="image-profile" src="/icons/profile.png" alt="Profile Image">
                    @else
                        <img id="image-profile" src="{{ asset('storage/' . $user->image->url) }}" alt="Profile Image">
                    @endif

                    <div class="form-group mt-6 d-flex flex-column">
                        <label for="profile_image" class="form-label"> Update Profile Image </label>
                        <input type="file" name="profile_image" id="profile_image" class="form-control">
                    </div>
                </div>

                <div  class="content-forms">
                    <div class="form-group">
                        <label for="name"> Name </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }} " placeholder="Name" required>
                        @if ($errors->has('name'))
                        <span class="error">
                            {{ $errors->first('name') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="username"> Username </label>
                        <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" placeholder="Username" required>
                        @if ($errors->has('username'))
                        <span class="error">
                            {{ $errors->first('username') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="email"> Email </label>
                        <input type="text" name="email" id="email" value="{{ old('email', $user->email) }}" placeholder="Email" required>
                        @if ($errors->has('email'))
                        <span class="error">
                            {{ $errors->first('email') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="new-password"> New Password </label>
                        <input type="password" name="new-password" id="new-password" placeholder="New password">
                        @if ($errors->has('new-password'))
                        <span class="error">
                            {{ $errors->first('new-password') }}
                        </span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-center mt-6">
                        <button type="submit" class="button"> Save changes </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

@endsection