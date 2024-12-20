
@extends('layouts.app')

<head>
    <link href="{{ url('css/static.css') }}" rel="stylesheet">
</head>


@section('title', 'About us')

@section('content')

@php
$team = [
        ['name' => 'Alexandre Costa', 'image' => '/images/alexandre_profile.jpeg'],
        ['name' => 'Max Ribeiro', 'image' => '/icons/profile.png'],
        ['name' => 'Mateus Lima', 'image' => '/icons/profile.png'],
        ['name' => 'Sofia Gonçalves', 'image' => '/images/sofia_profile.jpg'],
        ];

$features = [
        ['name' => 'Calendar', 'image' => '/images/calendar_feature.png', 'content' => 'View your events on a calendar'],
        ['name' => 'Chats', 'image' => '/images/chat_feature.png', 'content' => 'Chat with other attendees'],
        ['name' => 'Tickets', 'image' => '/images/ticket_feature.png', 'content' => 'Buy tickets for events'],
        ];
@endphp

<section id="about-us">
    <div class="container-content p-6">
        <h1 class="fs-1 fw-bold pl-3 pt-3 pb-3"> About us </h1>
        <p class="fs-4 pl-3 pr-3 pt-2"> Welcome to <span class="gather fw-bold">Gather</span><span class="go fw-bold">Go</span>, a platform for managing all <span class="fw-bold"> your social agenda</span> in <span class="fw-bold">one place</span>, with simplicity and efficiency. Here, we make it easy for you to <span class="fw-bold"> organize </span> and <span class="fw-bold"> have fun</span>! </p>
        <p class="fs-4 pl-3 pr-3 pt-2"> Our ambition is to create a <span class="fw-bold">community</span> where everyone can <span class="fw-bold">meet friends</span>, old and new, through various <span class="fw-bold">events</span> especially catered toward them. </p>
        <p class="fs-4 pl-3 pr-3 pt-2"> <span class="fw-bold">Host</span> private events for friends or open them to everyone — our website makes it easy to create memorable experiences. <span class="fw-bold">Attend</span> endless activities, all overseen by our dedicated admins. </p>
        <p class="fs-4 pl-3 pr-3 pt-2"> Explore the <span class="fw-bold">innovative features</span> we have to offer and meet the <span class="fw-bold">wonderful team</span> behind this project! </p>

        <div class="text-center mt-6">
            <div class="d-flex flex-column align-items-center">
                
                <h1 class="fs-1 fw-bold p-6 ml-6 mr-6 mb-3"> Main features </h1>
                <div class="row row-cols-1 row-cols-sm-1 row-cols-md-5 row-cols-ld-5 justify-content-center gap-5 pt-2 mb-6">
                @foreach ($features as $feature)
                    @include('partials.featureCard', ['name' => $feature['name'], 'image' => $feature['image'], 'content' => $feature['content']])
                @endforeach
                </div>
                

                <h1 class="fs-1 fw-bold p-6 ml-6 mr-6 mt-6 mb-3"> The Team </h1>
                <div class="row row-cols-1 row-cols-sm-1 row-cols-md-6 row-cols-ld-6 justify-content-center gap-5 pt-2">
                    @foreach ($team as $member)
                        @include('partials.userCard', ['name' => $member['name'], 'image' => $member['image']])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection