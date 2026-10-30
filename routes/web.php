<?php
use App\Http\Controllers\Auth\MicrosoftAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReceiptController;

// Admin Approval Routes
Route::get('/admin/pending-officers', [AdminController::class, 'index'])->name('admin.pending');
Route::patch('/admin/officers/{id}/approve', [AdminController::class, 'approve'])->name('admin.approve');
Route::patch('/admin/officers/{id}/reject', [AdminController::class, 'reject'])->name('admin.reject');
Route::patch('/admin/officers/{id}/position', [AdminController::class, 'updatePosition'])->name('admin.position.update');

// Route::post('/receipt/parse', [ReceiptController::class, 'parseAjax'])->name('receipt.parse');
// Route::post('/receipt/store', [ReceiptController::class, 'store'])->name('receipt.store');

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

Route::get('/dev-login', function (Request $request) {
    return redirect()->route('dashboard');
})->name('dev.login');

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/auth/microsoft/callback', function () {
    // Handle callback later
});

Route::get('/auth/microsoft', [MicrosoftAuthController::class, 'redirect'])->name('microsoft.login');
Route::get('/auth/microsoft/callback', [MicrosoftAuthController::class, 'callback']);

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/records', function () {
    return view('records');
})->name('records');

use App\Http\Controllers\BalanceController;

Route::get('/add-balance', [BalanceController::class, 'index'])->name('add-balance');
Route::post('/add-balance', [BalanceController::class, 'store'])->name('transactions.store');

Route::get('/add-expense', function () {
    return view('add-expense');
})->name('add-expense');