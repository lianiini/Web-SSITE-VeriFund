@extends('layouts.app')
@section('title', 'Profile | VeriFund')
@section('content')
<div class="circle" style="width: 50px; background: var(--paleblue); bottom: 30px; left: 500px;"></div>
<div class="circle" style="width: 120px; background: var(--mediumblue); bottom: 50px; left: 390px;"></div>
<div class="circle" style="width: 130px; background: var(--mediumblue); top: 60px; right: 550px;"></div>
<div class="circle" style="width: 70px; background: var(--paleblue); top: 180px; right: 630px;"></div>
<span class="profile-name" style="font-weight:600">Currently Logged:</span>
<div class="split-container">
    <div class="split-pane left-pane">
        <div class="blue-area">
            <div class="image-container">
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Profile picture of Lili San Diego" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Lili+San+Diego&background=6C5CE7&color=fff';">
            </div>
            <div class="profile-details">
                <span>Name:</span>
                <span class="profile-name">{{ $user->name }}</span>
                <span>Position:</span>
                <span class="profile-name">{{ $user->position }}</span>
                <span>Email:</span>
                <span class="profile-position">{{ $user->email }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-primary" type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to log out?');">
                    Log Out
                </button>
            </form>
        </div>
    </div>
    
    <div class="split-pane right-pane">
        <span class="profile-name" style="font-weight:600;">Other Officers:</span>
        <div class="separation">
            @foreach($other as $user)
            <div class="retro-card">
                <!-- Status Tag -->
                <div class="retro-badge">{{ $user->status }}</div>

                <!-- Avatar Container -->
                <div class="retro-avatar-box">
                    <img src="{{ asset('storage/' . $user->avatar) }}" 
                        alt="Profile picture" 
                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=E3EDDC&color=000';">
                </div>

                <!-- Profile Details -->
                <div class="retro-info">
                    <h2 class="retro-name">{{ $user->name }}</h2>
                    <span class="retro-role">{{ $user->position }}</span>
                </div>
            </div>
            @endforeach
        </div>
        
    </div>
    
</div>
@endsection