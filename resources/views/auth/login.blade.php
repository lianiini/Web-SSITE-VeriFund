<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Connection Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h4 class="card-title text-center mb-4">System Login</h4>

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

        {{-- Standard Email & Password Form --}}
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="name@example.com" value="{{ old('email') }}" required>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Sign In</button>
        </form>

        {{-- "OR" Divider --}}
        <div class="d-flex align-items-center mb-3">
            <hr class="flex-grow-1 m-0">
            <span class="px-2 text-muted small">OR</span>
            <hr class="flex-grow-1 m-0">
        </div>

        {{-- Google OAuth Sign-In --}}
        <div class="d-grid gap-2">
            <a href="{{ route('google.login') }}" class="btn btn-outline-dark d-flex align-items-center justify-content-center gap-2 py-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-google" viewBox="0 0 16 16">
                    <path d="M15.545 6.558a9.4 9.4 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0c2.158 0 4.017.767 5.434 2.032l-2.091 2.022c-.596-.572-1.637-1.23-3.343-1.23-2.868 0-5.216 2.37-5.216 5.29 0 2.92 2.348 5.29 5.216 5.29 3.323 0 4.567-2.389 4.757-3.626H8v-2.8h7.545z"/>
                </svg>
                Sign in with Google
            </a>
        </div>
    </div>

</body>
</html>