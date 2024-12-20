@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/poll.css') }}" rel="stylesheet">
    <link href="{{ url('css/single_event.css') }}" rel="stylesheet">
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', 'GatherGo')

@section('content')

<div class="container-content d-flex h-75 text-center align-items-center justify-content-center">
    <div class="m-auto">
        <h2 class="display-5"> Unauthorized </h2>
    </div>
</div>

@endsection