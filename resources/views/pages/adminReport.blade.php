@extends('layouts.admin')

@section('content')
<section class="d-flex justify-content-center align-items-center">
    <div id="admin-report" class="container-content p-5">
        <h1 class="fs-1 fw-bold mb-6">Report nº {{ $report->id }}</h1>
        <h2 class="fs-2 mb-2">
            <strong>Type of report:</strong> 
            @if ($report->type == 'Verified Host')
            <p id="report-verified" class="ml-3 pt-1 pb-1 pl-3 pr-3 custom-tag tag-type"> {{ $report->type }} </p> 
            @else
                @if ($report->type == 'Appeal Unblock')
                    <p id="report-appeal" class="ml-3 pt-1 pb-1 pl-3 pr-3 custom-tag tag-type"> {{ $report->type }} </p> 
                @else
                    <p id="report-{{ $report->type }}" class="ml-3 pt-1 pb-1 pl-3 pr-3 custom-tag tag-type"> {{ $report->type }} </p> 
                @endif
            @endif
        </h2>    
        <div class="d-flex justify-content-center align-items-center mb-6">
            <div class="card w-75 mt-6 p-2">
                <div class="card-body">
                    @if ($report->status == 'Resolved')
                        <p id="solved" class="card-text custom-tag fs-3 mb-3 pl-3 pr-3"><strong>Report solved by:</strong> {{ $report->admin->name }}</p>
                    @endif
                    @if ($report->type == 'User' || $report->type == 'Event')
                    <p class="card-text fs-3 pb-2"><strong>Reporter:</strong> {{ $report->reporter ? $report->reporter->name : 'Unknown' }}</p>
                    @endif
                    @if ($report->type != 'Event')
                        <p class="card-text fs-3 pb-2"><strong>Reported:</strong> {{ $report->reported ? $report->reported->name : 'Unknown' }}</p>
                    @endif
                    <div class="d-flex justify-content-between gap-6 mb-2">
                        <p class="card-text fs-3 pb-2"><strong>Date:</strong> {{ $report->date_time->format('d/m/Y') }}</p>
                        <p class="card-text fs-3"><strong>Time:</strong> {{ $report->date_time->format('H:i') }}</p>
                    </div>
                    @if ($report->type == 'Event')
                        <p class="card-text fs-3"><strong>Event:</strong> {{ $report->event ? $report->event->name : 'N/A' }}</p>
                    @endif
                    <p class="card-text fs-3"><strong>Message:</strong> {{ $report->message }}</p>
                </div>
            </div>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($report->status == 'Pending' && $report->type == 'Event')
            <div class="d-flex p-6 gap-6 justify-content-center">
                <form class="mr-6" action="{{ route('admin.reports.updateDelEvent', ['id' => $report->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button delete-button w-[140px]">Delete event </button>
                </form>

                <form class="ml-6" action="{{ route('admin.reports.updateSolveReport', ['id' => $report->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="button solve-button w-[100px]"> Solve </button>
                </form> 
            </div>   
        @endif

        @if ($report->status == 'Pending' && $report->type == 'User')
            <div class="d-flex flex-wrap p-6 gap-3 justify-content-center">
                <form class="mr-3" action="{{ route('admin.reports.updateDelUser', ['id' => $report->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button delete-button w-[130px]">Delete user </button>
                </form>

                <form class="mr-3 ml-3" action="{{ route('admin.reports.updateBlockUser', ['id' => $report->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to block this user?')">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="button report-button w-[130px]">Block user </button>
                </form>

                <form class="ml-3" action="{{ route('admin.reports.updateSolveReport', ['id' => $report->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="button solve-button w-[100px]"> Solve </button>
                </form> 
            </div>   
        @endif

        @if ($report->status == 'Pending' && $report->type == 'Appeal Unblock')
            <div class="d-flex p-6 gap-6 justify-content-center">
                <form class="mr-6" action="{{ route('admin.reports.updateSolveReport', ['id' => $report->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="button delete-button w-[100px]"> Reject </button>
                </form>

                <form class="ml-6" action="{{ route('admin.reports.updateUnblockUser', ['id' => $report->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="button solve-button w-[100px]"> Unblock </button>
                </form>
            </div>   
        @endif

        @if ($report->status == 'Pending' && $report->type == 'Verified Host')
            <div class="d-flex p-6 gap-6 justify-content-center">
                <form class="mr-6" action="{{ route('admin.reports.updateSolveReport', ['id' => $report->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="button delete-button w-[100px]"> Deny </button>
                </form>

                <form class="ml-6" action="{{ route('admin.reports.updateVerifyUser', ['id' => $report->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="button solve-button w-[100px]"> Accept </button>
                </form> 
            </div> 
        @endif 

    </div>
</section>
@endsection
