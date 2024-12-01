@extends('layouts.app')

<head>

</head>

@section('title', 'Attendees List')

@section('content')

<section id="list-attendees">
    <div class="container-content">
        <div class="d-flex flex-column">
            <div class="d-flex justify-content-between ml-6 mr-6">
                <h1 class="fs-1 fw-bold p-6 m-6"> Attendees List</h1>
                <h1 class="fs-2 p-6 m-6"> {{ count($attendees) }} attendees</h1>
            </div>

            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-6 row-cols-ld-6 justify-content-center gap-5 pt-2">
                @foreach ($attendees as $attendee)
                    @php
                        $attendee_image = '/icons/profile.png';
                        if (!empty($attendee->image->url)) 
                            $attendee_image = $attendee->image->url; 
                    @endphp

                    @include('partials.userCard', ['name' => $attendee->name, 'image' => $attendee_image, 'id' => $attendee->id])
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection