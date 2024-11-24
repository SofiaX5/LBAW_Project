@extends('layouts.app')

<head>
    <link href="{{ url('css/events.css') }}" rel="stylesheet">
</head>

@section('title', '{{ $event->name }}')

@section('content')

<section id="my-events">
    <div id="my-events-container">
        
    </div>
</section>

@endsection