<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>
        @yield('title', 'VeriFund')
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- icons -->
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css'>    
    {{-- Main CSS --}}
    <link rel="stylesheet" href="{{ asset('css/verifund.css') }}">
</head>

<body>
<div class="website">
    <aside class="sidebar">
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-icon {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                <span class="sidebar-symbol">
                    <i class="fi fi-sr-home"></i>
                </span>
            </a>
            <a href="{{ route('records') }}" class="sidebar-icon {{ request()->routeIs('records') ? 'active' : '' }}" title="Records">
                <span class="sidebar-symbol">
                    <i class="fi fi-sr-receipt"></i>
                </span>
            </a>
            <a href="{{ route('add-balance') }}" class="sidebar-icon {{ request()->routeIs('add-balance') ? 'active' : '' }}" title="Add Balance">
                <span class="sidebar-symbol">
                    +
                </span>
            </a>
            <a href="{{ route('add-expense') }}" class="sidebar-icon {{ request()->routeIs('add-expense') ? 'active' : '' }}" title="Add Expense">
                <span class="sidebar-symbol">
                    −
                </span>
            </a>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="brand-title">
                <span class="title-ssite">SSITE</span>
                <span class="title-verifund">VeriFund</span>
            </div>
            <div class="organization-logos">
                <div>
                    <img src="{{ asset('images/MCC.png') }}" alt="MCC" class="logo-circle">
                </div>
                <div>
                    <img src="{{ asset('images/ICS.png') }}" alt="ICS" class="logo-circle">
                </div>
                <div>
                    <img src="{{ asset('images/SSITE.png') }}" alt="SSITE"  class="logo-circle">
                </div>
            </div>
        </header>
        <main class="main-content">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>