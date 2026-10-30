@extends('layouts.login')
@section('title', 'SSITE Log In | VeriFund')
@section('content')
<div class="verifund-design"></div>
<div class="dark-curve"></div>
<div class="card-container">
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

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
        </div>
    @endif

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
            <span class="or-text">-- or --</span>
            <a href="{{ route('microsoft.login') }}" class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                <!-- Optional Microsoft Icon SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 21 21">
                    <rect x="1" y="1" width="9" height="9" fill="#f25022"/>
                    <rect x="1" y="11" width="9" height="9" fill="#00a4ef"/>
                    <rect x="11" y="1" width="9" height="9" fill="#7fba00"/>
                    <rect x="11" y="11" width="9" height="9" fill="#ffb900"/>
                </svg>
                <span>Sign in with Microsoft</span>
            </a>
            <button type="submit" class="button-form">Sign In</button>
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