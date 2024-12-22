@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/search_events.js') }}" defer ></script>
</head>

@section('content')
<section class="d-flex gap-3">
<input id="backbuttonstate" type="text" value="0" style="display:none;" />
    <div class="container-content w-25 p-5">
        <form method="GET" id="filter-form" action="{{ route('events.search') }}">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-2 fw-bold">Filters</h1>
            <button type="button" id="apply-filters" class="" style="display: none;">Apply</button>
        </div>

        <div class="filter-group d-flex flex-column gap-3">
            <label>Sort results by:</label>
            <div class="d-flex flex-wrap justify-content-around align-items-center">
                <div class="form-check pr-4">
                    <input type="radio" class="form-check-input" name="sort" id="sort-relevance" value="" {{ old('sort', $sort) === null ? 'checked' : '' }} onclick="toggleSortOrder(false)">
                    <label class="form-check-label fs-5" for="sort-relevance">Relevance</label>
                </div>
                <div class="form-check pr-4">
                    <input type="radio" class="form-check-input" name="sort" id="sort-date" value="date" {{ old('sort', $sort) === 'date' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-date">Date</label>
                </div>
                <div class="form-check pr-4">
                    <input type="radio" class="form-check-input" name="sort" id="sort-attendees" value="attendees" {{ old('sort', $sort) === 'attendees' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-attendees">Attendees</label>
                </div>
                <div class="form-check pr-4">
                    <input type="radio" class="form-check-input" name="sort" id="sort-name" value="name" {{ old('sort', $sort) === 'name' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-name">Name</label>
                </div>
                <div class="form-check pr-4">
                    <input type="radio" class="form-check-input" name="sort" id="sort-location" value="location" {{ old('sort', $sort) === 'location' ? 'checked' : '' }} onclick="toggleSortOrder(true)">
                    <label class="form-check-label fs-5" for="sort-location">Location</label>
                </div>
            </div>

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

        <div class="filter-group">
            <label for="query">Search</label>
            <input type="text" name="query" id="query" placeholder="Search..." value="{{ old('query', $query) }}">
        </div>

        <div class="filter-group">
            <label>Tags</label>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($tags as $tag)
                    <div class="tag">
                        <input class="checkboxes" type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                            {{ in_array($tag->id, old('tags', $tagsChecked)) ? 'checked' : '' }}>
                        <p class="fs-5 fw-bold">{{ $tag->name }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="filter-group">
            <label>Privacy</label>
            <div class="d-flex justify-content-around align-items-center">
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="private" id="private-public" value="public" {{ old('private', $private) === 'public' ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="private-public">Public</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="private" id="private-private" value="private" {{ old('private', $private) === 'private' ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="private-private">Private</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="private" id="private-both" value="" {{ old('private', $private) === null ? 'checked' : '' }}>
                    <label class="form-check-label fs-5" for="private-both">Both</label>
                </div>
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
    </form>
</div>

    <div class="container-content w-75 p-5" id="search-results">
        @include('partials.eventResults', ['events' => $events, 'query' => $query ?? ''])
    </div>

@endsection
