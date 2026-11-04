@extends('layouts.app')
@section('title', 'Profile | VeriFund')
@section('content')
<div class="profile-card">
    <div class="image-container">
        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Profile picture of Lili San Diego" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Lili+San+Diego&background=6C5CE7&color=fff';"
        >
    </div>
    
    <div class="profile-details">
        <h2 class="profile-name">{{ $user->name }}</h2>
        <span class="profile-position">{{ $user->position }}</span>
        <span class="profile-email">{{ $user->email }}</span>
    </div>
</div>
@endsection