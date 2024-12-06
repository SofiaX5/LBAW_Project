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
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;550;700&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">
        <link href="{{ url('css/auth.css') }}" rel="stylesheet">


        <script src="https://cdn.tailwindcss.com"></script>
        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
    </head>
    <body>
        <main>
            <section id="content">
            <div id="auth-container">
                <div class="image-container">
                    <img id="background" src="https://images.unsplash.com/photo-1522158637959-30385a09e0da?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxleHBsb3JlLWZlZWR8OXx8fGVufDB8fHx8fA%3D%3D" alt="Background Login Image ">
                    @if (Auth::check())
                        <img id="logo" src="/icons/logo.png" alt="Logo Icon">
                    @else
                        <a href="{{ route('home') }}">
                            <img id="logo" src="/icons/logo.png" alt="Logo Icon">
                        </a>
                    @endif
                </div>
                @yield('content')
            </div>
            </section>
        </main>
    </body>
</html>