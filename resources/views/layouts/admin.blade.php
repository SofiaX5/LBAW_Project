<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;550;700&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">
        <link href="{{ url('css/single_event.css') }}" rel="stylesheet">


        <script src="https://cdn.tailwindcss.com"></script>
        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
        <script type="text/javascript" src={{ url('js/app.js') }} defer>
        </script>
    </head>
    <body>
        <main>
            <header>
                <h1>GatherGo</h1>
                <h1>Admin</h1>
                @if (Auth::guard('admin')->check())
                <a id="button-profile" href="{{ route('admin_profile', ['id' => Auth::guard('admin')->user()->id]) }}"> 
                    <img id="profile-img" src="/images/profile-icon.png" alt="Profile Image">
                    <p>{{ Auth::guard('admin')->user()->name }}</p>
                </a>
                @else 
                    <a id="button-login" href="{{ route('login.form') }}"> 
                        Sign in
                    </a>
                @endif
            </header>
            <section id="content">
                @yield('content')
            </section>
        </main>
    </body>
</html>