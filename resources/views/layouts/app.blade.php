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

        <!-- Pusher -->
        <script>
            const pusherAppKey = "{{ env('PUSHER_APP_KEY') }}";
            const pusherCluster = "{{ env('PUSHER_APP_CLUSTER') }}";
        </script>
        <script src="https://js.pusher.com/7.0/pusher.min.js" defer></script>

        <!-- Styles -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;550;700&family=Nunito:wght@400;550;700&display=swap" rel="stylesheet">
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">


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
            <header class="header fixed-top">
                <button id="hamburger-menu" class="hamburger"> ☰</button>
                <div id="header-content" class="header-content">
                    <h1><a href="{{ route('home') }}"><span class="gather">Gather</span><span class="go">Go</span></a></h1>
                
                    <nav class="navbar">
                        <h2><a href="{{ route('home') }}">Home</a></h2>
                        @if (Auth::check()) 
                            <h2><a href="{{ route('users.events', ['id' => Auth::user()->id]) }}">My events</a></h2>
                        @endif
                        <h2><a href="{{ route('about_us') }}">About us</a></h2>
                    </nav>

                    <div class="search-container">
                        <form id="search-form" action="{{ route('events.search') }}" method="GET">
                            <a id="button-search" href="#" onclick="document.getElementById('search-form').submit(); return false;"> 
                                <img id="icon-search" class="w-[20px] h-[20px]" src="/icons/search.png" alt="Search Icon">
                            </a>
                            <input type="text" name="query" placeholder="Search..." class="search-bar">
                        </form>
                    </div>


                    <div class="profile-container">
                        @if (Auth::check())
                        <a id="button-notification" href="{{ route('users.notifications') }}"> 
                            <img id="notification-img" src="/icons/notification.png" alt="Notification Icon">
                        </a>

                        <a id="button-profile" href="{{ route('users.show', ['id' => Auth::user()->id]) }}"> 
                            @if (empty(Auth::user()->image->url))
                                <img class="profile-img" src="/icons/profile.png" alt="Profile Image">
                            @else
                                <img id="custom-img" class="profile-img" src="{{ asset('storage/' . Auth::user()->image->url) }}" alt="Profile Image">
                            @endif
                            
                            <p>{{ Auth::user()->name }}</p>
                        </a>
                        @else 
                            <a id="button-login" href="{{ route('login.form') }}"> 
                                Sign in
                            </a>
                        @endif
                    </div>
                </div>
            </header>

            <section id="content">
                @yield('content')
            </section>

            @include('partials.notificationPusher')
        </main>

        <footer id="footer-content" class="footer fixed-bottom">
            <h2> &copy; GatherGo </h2>
            <a href="{{ route('contacts') }}"> Contacts </a>
        </footer>
    </body>
</html>

<script>
    @if (Auth::check())
        var userId = @json(Auth::user()->id);
    @else
        var userId = @json(-1);
    @endif
</script>