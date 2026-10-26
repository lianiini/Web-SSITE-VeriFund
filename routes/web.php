<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use App\Http\Controllers\GoogleAuthController; // Commented out for now

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/dev-login', function (Request $request) {
    // 1. Manually set a dummy user session without touching the database
    session(['dev_logged_in' => true, 'user_name' => 'Dev Admin']);

    // 2. Redirect straight to the dashboard
    return redirect()->route('dashboard');
})->name('dev.login');

// Redirect root path directly to the login page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// --- TEMPORARY MICROSOFT PLACEHOLDER ---
// You can build the actual MicrosoftAuthController later when you're ready
Route::get('/auth/microsoft', function () {
    return redirect('/login')->with('error', 'Microsoft login is coming soon!');
})->name('microsoft.login');

Route::get('/auth/microsoft/callback', function () {
    // Handle callback later
});


/*
|--------------------------------------------------------------------------
| Application Pages
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/records', function () {
    return view('records');
})->name('records');

Route::get('/add-balance', function () {
    return view('add-balance');
})->name('add-balance');

Route::get('/add-expense', function () {
    return view('add-expense');
})->name('add-expense');

Route::post('/login', function (Request $request) {
    // 1. Validate the form inputs
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. Attempt to log the user in using Laravel's Auth
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    // 3. If login fails, redirect back with an error message
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});