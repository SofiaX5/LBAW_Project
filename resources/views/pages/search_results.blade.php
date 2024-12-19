@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('content')
<section class="d-flex gap-3">
    <div class="container-content w-25 p-5">
        <form method="GET" action="{{ route('events.search') }}">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-2 fw-bold">Filters</h1>
            <button type="submit" class="button d-flex align-items-center h-[35px] fs-5 mt-6 ml-6">Apply</button>
        </div>

        <div class="filter-group">
            <label for="query">Search</label>
            <input type="text" name="query" id="query" placeholder="Search..." value="{{ old('query', $query) }}">
        </div>

        <div class="filter-group">
            <label for="private">Include Private events</label>
            <input type="checkbox" name="private" id="private" value="1" {{ old("private", $private) == "1" ? 'checked' : '' }}>
        </div>

        <div class="filter-group">
            <label>Tags</label>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($tags as $tag)
                    <div class="tag">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                            {{ in_array($tag->id, old('tags', $tagsChecked)) ? 'checked' : '' }}>
                        <p class="fs-5 fw-bold">{{ $tag->name }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="filter-group">
            <label>Timing</label>
            <div class="d-flex justify-content-around align-items-center">
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="timing" id="timing-none" value="" {{ old('timing', $timing) === null ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="timing-none">None</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="timing" id="timing-coming" value="coming" {{ old('timing', $timing) === 'coming' ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="timing-coming">Coming Events</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="timing" id="timing-past" value="past" {{ old('timing', $timing) === 'past' ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="timing-past">Past Events</label>
                </div>
            </div>
        </div>

        <div class="filter-group">
            <label>Capacity</label>
            <div class="d-flex justify-content-around align-items-center">
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="capacity" id="capacity-none" value="" {{ old('capacity', $capacity) === null ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="capacity-none">None</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="capacity" id="capacity-limited" value="limited" {{ old('capacity', $capacity) === 'limited' ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="capacity-limited">Limited</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="capacity" id="capacity-unlimited" value="unlimited" {{ old('capacity', $capacity) === 'unlimited' ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="capacity-unlimited">Unlimited</label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center gap-5">
            <div class="filter-group d-flex flex-column align-items-center">
                <label for="day">Day</label>
                <select name="day" id="day" class="form-select">
                    <option value="" {{ old('day', $day ?? '') == '' ? 'selected' : '' }}>Any day</option>
                    @for ($i = 1; $i <= 31; $i++)
                        <option value="{{ $i }}" {{ old('day', $day ?? '') == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="filter-group d-flex flex-column align-items-center">
                <label for="month">Month</label>
                <select name="month" id="month" class="form-select">
                    <option value="" {{ old('month', $month ?? '') == '' ? 'selected' : '' }}>Any month</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ old('month', $month ?? '') == $i ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="filter-group d-flex flex-column align-items-center">
                <label for="year">Year</label>
                <select name="year" id="year" class="form-select">
                    <option value="" {{ old('year', $year ?? '') == '' ? 'selected' : '' }}>Any year</option>
                    @foreach (range(now()->year - 5, now()->year + 5) as $yr)
                        <option value="{{ $yr }}" {{ old('year', $year ?? '') == $yr ? 'selected' : '' }}>
                            {{ $yr }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="filter-group">
            <label>Sort results by:</label>
            <div class="d-flex justify-content-around align-items-center">
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="sort" id="sort-relevance" value="" {{ old('sort', $sort) === null ? 'checked' : '' }} onclick="toggleSortOrder(false)">
                    <label class="form-check-label fs-5" for="sort-relevance">Relevance</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="sort" id="sort-date" value="date" {{ old('sort', $sort) === 'date' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-date">Date</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="sort" id="sort-attendees" value="attendees" {{ old('sort', $sort) === 'attendees' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-attendees">Attendees</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="sort" id="sort-name" value="name" {{ old('sort', $sort) === 'name' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-name">Name</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="sort" id="sort-location" value="location" {{ old('sort', $sort) === 'location' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-location">Location</label>
                </div>
            </div>
            <br>
            <div class="d-flex justify-content-around align-items-center">
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="sort_order" id="sort-asc" value="asc" {{ (old('sort_order', $sort_order) === 'asc' || old('sort_order', $sort_order) === null) ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="sort-asc">Ascending</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="sort_order" id="sort-desc" value="desc" {{ old('sort_order', $sort_order) === 'desc' ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="sort-desc">Descending</label>
                </div>
            </div>
        </div>
    </form>
</div>

    <div class="container-content w-75 p-5">
        @if ($events->isEmpty())
            <h1 class="fs-2 fw-bold"> No events found matching your search criteria. </h1>
        @else
            @if (empty($query))
                <h1 class="fs-2 fw-bold"> Search Results </h1>
            @else
                <h1 class="fs-2 fw-bold"> Search Results for "{{ $query }}" </h1>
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
@endsection

@push('scripts')
    <script defer>
        function toggleSortOrder(enable) {
            document.getElementById('sort-asc').disabled = !enable;
            document.getElementById('sort-desc').disabled = !enable;
        }

        // Initial call to set the correct state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const sortValue = document.querySelector('input[name="sort"]:checked').value;
            toggleSortOrder(sortValue !== '');
        });
    </script>
