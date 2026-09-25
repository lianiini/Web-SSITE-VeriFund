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

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    {{-- Main CSS --}}
    <link
        rel="stylesheet"
        href="{{ asset('css/verifund.css') }}"
    >

</head>


<body>

<div class="website">

    <aside class="sidebar">

        <nav class="sidebar-nav">


            <a
                href="{{ route('dashboard') }}"
                class="sidebar-icon {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                title="Dashboard"
            >

                <span class="sidebar-symbol">
                    ◉
                </span>

            </a>


            <a
                href="{{ route('records') }}"
                class="sidebar-icon {{ request()->routeIs('records') ? 'active' : '' }}"
                title="Records"
            >

                <span class="sidebar-symbol">
                    ▤
                </span>

            </a>


            <a
                href="{{ route('add-balance') }}"
                class="sidebar-icon {{ request()->routeIs('add-balance') ? 'active' : '' }}"
                title="Add Balance"
            >

                <span class="sidebar-symbol">
                    +
                </span>

            </a>

            <a
                href="{{ route('add-expense') }}"
                class="sidebar-icon {{ request()->routeIs('add-expense') ? 'active' : '' }}"
                title="Add Expense"
            >

                <span class="sidebar-symbol">
                    −
                </span>

            </a>


        </nav>

    </aside>


    <div class="main-wrapper">



        <header class="topbar">


            <div class="website-title">

                SSITE VERIFUND

            </div>


            <div class="organization-logos">


                <div class="logo-circle logo-red">

                    <img
                        src="{{ asset('images/MCC.png') }}"
                        alt="MCC"
                    >

                </div>

                <div class="logo-circle logo-blue">

                    <img
                        src="{{ asset('images/ICS.png') }}"
                        alt="ICS"
                    >

                </div>

                <div class="logo-circle logo-light">

                    <img
                        src="{{ asset('images/SSITE.png') }}"
                        alt="SSITE"
                    >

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