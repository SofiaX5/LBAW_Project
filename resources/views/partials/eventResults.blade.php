@if ($events->isEmpty())
    <h1 class="fs-2 fw-bold">No events found matching your search criteria.</h1>
@else
    @if (empty($query))
        <h1 class="fs-2 fw-bold">Search Results</h1>
    @else
        <h1 class="fs-2 fw-bold">Search Results for "{{ $query }}"</h1>
    @endif
    <div class="pagination-container fs-4 mt-3 mb-3">
        {{ $events->links('pagination::bootstrap-5') }}
    </div>
    
    <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-3 g-5">
        @foreach ($events as $event)
            @include('partials.eventCard', ['event' => $event])
        @endforeach
    </div>
@endif
