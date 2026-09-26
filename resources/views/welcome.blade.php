{{-- verifund landing page inheriting guest layout --}}
@extends('layouts.guest')

@section('title', 'Select Role | VeriFund')

@section('content')
    <!-- dark curve background shape -->
    <div class="dark-curve"></div>

    <!-- main overlay card container -->
    <div class="card-container">

        <!-- header section with title and logos -->
        <div class="card-header">
            <div class="brand-titles">
                <span class="title-ssite2">SSITE</span>
            </div>

            <!-- logos wrapper -->
            <div class="logos-wrapper">
                <img src="{{ asset('images/MCC.png') }}" alt="MCC" class="logo-img">
                <img src="{{ asset('images/ICS.png') }}" alt="ICS" class="logo-img">
                <img src="{{ asset('images/SSITE.png') }}" alt="SSITE" class="logo-img">
            </div>
            
            <div class="brand-titles">
                <span class="title-verifund2">VeriFund</span>
            </div>
        </div>

        <!-- center subtext prompt -->
        <div class="question-text">
            are you a...
        </div>

        <!-- selection buttons -->
        <div class="selection-container">
            <a href="{{ route('login') }}" class="role-box">SSITE</a>
            <a href="#" class="role-box">Student</a>
        </div>

    </div>
@endsection