@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    
</head>

@section('title', 'Attendees List')

@section('content')

<section id="list-attendees">
    <div class="container-content">
        <div class="d-flex flex-column">
            <div class="d-flex justify-content-between mr-6 pr-6 ml-6 pl-6 mt-6 pt-6">
                <h1 class="fs-1 fw-bold "> Attendees List</h1>
                <h1 class="fs-2 "> {{ $number }} attendees</h1>
            </div>

            <div class="pagination-container fs-4 pl-6 ml-6 pr-6 mr-6 mt-6 mb-6">
                {{ $attendees->links('pagination::bootstrap-5') }}
            </div>
        
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-6 row-cols-ld-6 justify-content-center gap-5 pt-2">
                @foreach ($attendees as $attendee)
                    @php
                        $attendee_image = '/icons/profile.png';
                        if (!empty($attendee->image->url)) 
                            $attendee_image = 'storage/' . $attendee->image->url; 
                    @endphp

                    @include('partials.userCard', ['name' => $attendee->name, 'image' => $attendee_image, 'id' => $attendee->id])
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection