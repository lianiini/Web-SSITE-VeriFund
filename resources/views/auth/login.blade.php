{{-- verifund landing page inheriting guest layout --}}
@extends('layouts.guest')

@section('title', 'SSITE Log In | VeriFund')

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

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message (e.g., Unauthorized Account) --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ url()->previous() }}" class="btn btn-outline-dark">
            <span class="or-text">&larr; Back</span>
        </a>

        {{-- Standard Email & Password Form --}}
        <form action="{{ route('login') }}" method="POST" class="w-100">
            @csrf

            <div class="mb-custom">
                <label for="email" class="form-label">Email Address:</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter approved email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-custom">
                <label for="password" class="form-label">Password:</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="centered flex-column gap-2">
                <button type="submit" class="button-form">Sign In</button>

                <span class="or-text">-- or --</span>

                <a href="{{ route('microsoft.login') }}" class="btn btn-outline-dark w-100">
                    Sign in with Microsoft
                </a>

                {{-- Dev Quick Login Button --}}
                @if (app()->environment('local'))
                    <a href="{{ route('dev.login') }}" class="btn btn-warning w-100 mt-2">
                        ⚡ Quick Dev Login
                    </a>
                @endif
            </div>
        </form>
    </div>
@endsection