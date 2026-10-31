<?php
use App\Http\Controllers\Auth\MicrosoftAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ExpenseController;

// Admin Approval Routes
Route::get('/admin/pending-officers', [AdminController::class, 'index'])->name('admin.pending');
Route::patch('/admin/officers/{id}/approve', [AdminController::class, 'approve'])->name('admin.approve');
Route::patch('/admin/officers/{id}/reject', [AdminController::class, 'reject'])->name('admin.reject');
Route::patch('/admin/officers/{id}/position', [AdminController::class, 'updatePosition'])->name('admin.position.update');

// temporary for testing ocr
Route::view('/receipt/ocr-test', 'receipt-ocr-test');

// expense routes
Route::post('/add-expense/parse', [ReceiptController::class, 'parse'])->name('receipt.parse');
Route::post('/add-expense/upload', [ReceiptController::class, 'upload'])->name('receipt.upload');
Route::post('/add-expense/store', [ExpenseController::class, 'store'])->name('expenses.store');

// balance routes   
Route::post('/add-balance', [BalanceController::class, 'store'])->name('transactions.store');

// Auth routes
Route::get('/auth/microsoft/callback', function () {
    // Handle callback later
});
Route::get('/auth/microsoft', [MicrosoftAuthController::class, 'redirect'])->name('microsoft.login');
Route::get('/auth/microsoft/callback', [MicrosoftAuthController::class, 'callback']);

// for login
Route::post('/login', function (Request $request) {
    // for form inputs
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);
    // using auth
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

// main routes
Route::get('/', function () {return view('auth.login');})->name('login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/records', function () {return view('records');})->name('records');
Route::get('/add-balance', [BalanceController::class, 'index'])->name('add-balance');
Route::get('/add-expense', [ReceiptController::class, 'index'])->name('add-expense');
Route::get('/profile', function () {return view('profile');})->name('profile');