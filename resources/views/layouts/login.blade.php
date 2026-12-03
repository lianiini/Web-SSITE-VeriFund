<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VeriFund')</title>

    <!-- pixelify sans and space mono fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/verifund.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/bill.png') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Space Mono', monospace;
            background-color: var(--beige);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="circle" style="width: 180px; background: var(--mediumblue); top: 20px; left: 50px;"></div>
    <div class="circle" style="width: 80px; background: var(--paleblue); top: 190px; left: 170px;"></div>
    <div class="circle" style="width: 90px; background: var(--paleblue); top: 150px; right: 170px;"></div>
    <div class="circle" style="width: 150px; background: var(--mediumblue); top: 280px; right: -40px;"></div>
    <div class="circle" style="width: 70px; background: var(--paleblue); top: 400px; right: -20px;"></div>
    <div class="circle" style="width: 130px; background: var(--mediumblue); bottom: 80px; left: -10px;"></div>
    <div class="circle" style="width: 70px; background: var(--paleblue); bottom: 47px; left: -15px;"></div>
    <div class="circle" style="width: 70px; background: var(--mediumblue); bottom: 47px; right: 45px;"></div>
    @yield('content')
</body>
</html>