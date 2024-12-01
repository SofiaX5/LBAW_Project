
@extends('layouts.app')

<head>
    <link href="{{ url('css/static.css') }}" rel="stylesheet">
</head>


@section('title', 'About us')

@section('content')

@php
$team = [
        ['name' => 'Alexandre Costa', 'image' => 'a'],
        ['name' => 'Max Ribeiro', 'image' => 'a'],
        ['name' => 'Mateus Lima', 'image' => 'a'],
        ['name' => 'Sofia Gonçalves', 'image' => '/images/sofia_profile.jpg'],
        ];
@endphp

<section id="about-us">
    <div class="container-content text-center">
        
        <p class="fs-3 p-3 mb-3"> It is our ambition to create a community where everyone can meet friends, old and new, through various events especially catered toward them. </p>

        <div class="d-flex flex-column align-items-center">
            <h1 class="fs-1 fw-bold p-6 ml-6 mr-6"> The Team </h1>
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-6 row-cols-ld-6 justify-content-center gap-5 pt-2">
                @foreach ($team as $member)
                    @include('partials.userCard', ['name' => $member['name'], 'image' => $member['image']])
                @endforeach
            </div>
        </div>

        <div class="d-flex flex-column align-items-center mt-6 pt-6">
            <h1 class="fs-1 fw-bold p-6 ml-6 mr-6"> Main features </h1>
            <div id="features" class="w-100">
                In progress
            </div>
        </div>
    </div>
</section>

@endsection