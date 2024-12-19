@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/home.js') }}" defer ></script>
</head>

@section('title', 'home')

@section('content')

<div class="banner-container d-flex flex-column gap-6">
    <div class="banner pb-6">
        <p><span class="highlight">Gather</span> friends</p>
        <p><span class="highlight">Go</span> make memories</p>
    </div>

    <div class="events-container d-flex flex-column justify-content-center" id="event-container2" style="overflow: hidden;">
        <div class="d-flex justify-content-between mr-2 mt-2 ml-2">
            <h1 class="fs-1 fw-bold text-light mt-6">Roulette</h1>
            <span id="selector-indicator" class="m-roulette fs-1 mb-3">▼</span>
            <button class="button w-[150px]" id="spin-button">Spin</button>
        </div>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5">
            <div id="roulette-list" style="gap: 0; display: flex; overflow-x: visible;">
                @foreach ($upcomingEvents as $event)
                    @include('partials.eventRouletteCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>
</div>



<section class="d-flex flex-column gap-5 mt-5">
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



