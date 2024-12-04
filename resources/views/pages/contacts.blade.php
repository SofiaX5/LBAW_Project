
@extends('layouts.app')

<head>
    <link href="{{ url('css/static.css') }}" rel="stylesheet">
</head>

@section('title', 'Contacts')

@section('content')

<section id="contacts" class="d-flex justify-content-center">
    <div class="container-content p-6">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-center">
            <div>
                <h1 class="fs-1 fw-bold pl-2 pb-2"> Contacts </h1>
                <p class="fs-3 p-3"> If you have any problems, please contact our team!  </p>

                <div class="d-flex align-items-center gap-2 ml-3 mb-3">
                    <img class="w-[25px]" src="/icons/mail.png" alt="Email Icon">
                    <p class="underline fs-4 pl-3"> gather_go_team@help.com </p>
                </div>

                <div class="d-flex align-items-center gap-2 ml-3 mb-3">
                    <img class="w-[25px]" src="/icons/phone.png" alt="Phone Icon">
                    <p class="underline fs-4 pl-3"> +567 023 024 2424 </p>
                </div>
            </div>

            <img class="w-[200px] rounded-5 p-4" src="/icons/logo.png" alt="Email Icon">
        </div>
    </div>
</section>

@endsection