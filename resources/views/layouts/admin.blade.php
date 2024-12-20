<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="/icons/logo3.png">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;550;700&family=Nunito:wght@400;550;700&display=swap" rel="stylesheet">
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">
        <link href="{{ url('css/admin.css') }}" rel="stylesheet">


        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous" defer></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
        <script type="text/javascript" src={{ url('js/app.js') }} defer>
        </script>

        @stack('scripts') {{-- Allows for custom scripts in each page --}}
    </head>
    <body>
        <main>
            <header>
                <button id="hamburger-menu" class="hamburger"> ☰</button>
                <div id="header-content" class="header-content admin-bar">
                    <h1><span class="gather">Gather</span><span class="go">Go</span></h1>

                    <nav class="navbar">
                        <h2><a href="{{route('admin.users.index')}}">Users</a></h2>
                        <h2><a href="{{route('admin.events.index')}}"> Events </a></h2>
                        <h2><a href="{{route('admin.reports.index')}}"> Reports </a></h2>
                        <h2><a href="{{route('admin.tags.index')}}"> Tags </a></h2>
                    </nav>
                    
                    <h1 id="admin" class="d-flex justify-content-center">Admin</h1> 

                    <div class="profile-container">
                        <a id="button-profile" href="{{ route('admin.profile.show', ['id' => Auth::guard('admin')->user()->id]) }}"> 
                            @if (empty(Auth::guard('admin')->user()->image->url))
                                <img class="profile-img" src="/icons/profile.png" alt="Profile Image">
                            @else
                                <img class="profile-img" src="{{ asset('images/' . Auth::guard('admin')->user()->image->url) }}" alt="Profile Image">
                            @endif
                            <p>{{ Auth::guard('admin')->user()->name }}</p>
                        </a>
                    </div>
                </div>
            </header>
            <section id="content">
                @yield('content')
            </section>
        </main>
    </body>
</html>