@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/home.js') }}" defer ></script>
</head>


@section('title', 'home')

@section('content')

<div class="banner-container mb-5">
    <div class="banner">
        <p><span class="highlight">Gather</span> friends</p>
        <p><span class="highlight">Go</span> make memories</p>
    </div>
</div>

<section class="d-flex flex-column gap-5">

    <div class="events-container" id="event-container2">
        <h1 class="fs-2 fw-bold">Roulette</h1>
        <span id="selector-indicator" style="position:relative ;top: 0; left: 50%; transform: translateX(-50%); font-size: 24px; color: red;">▼</span>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
            <div id="roulette-list" style="gap: 0; display: flex; overflow-x: visible;">
                @foreach ($upcomingEvents as $event)
                    @include('partials.eventCard2', ['event' => $event])
                @endforeach
            </div>
        </div>
        <button class="button" id="spin-button">Spin</button>
    </div>

    <div class="container-content p-5">
        <h1 class="fs-2 fw-bold"> Upcoming Events </h1>
        <div class="events-container">
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-4">
                @foreach ($upcomingEvents as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-content p-5">
        <h1 class="fs-2 fw-bold"> Trending Events </h1>
        <div class="events-container">
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-4">
                @foreach ($trendingEvents as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>

</section>

@endsection




