<?php
use App\Http\Controllers\Auth\MicrosoftAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;

// Auth routes
Route::get('/auth/microsoft/callback', function () {
    // Handle callback later
});
Route::get('/auth/microsoft', [MicrosoftAuthController::class, 'redirect'])->name('microsoft.login');
Route::get('/auth/microsoft/callback', [MicrosoftAuthController::class, 'callback']);

// for login
Route::get('/', function () {return view('auth.login');});

// for form inputs
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 1. Attempt to log the user in using database credentials
    if (!Auth::attempt($credentials)) {
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    $request->session()->regenerate();

    $user = Auth::user();
    if ($user->email === 'admin@ssite.edu.ph') {
        return redirect()->route('admin.pending'); // Replace with your desired admin route name
    }

    // 3. All other regular accounts go to the dashboard
    return redirect()->route('dashboard');
})->name('login');

// main routes
Route::middleware(['auth'])->group(function () {
    // Admin Approval Routes
    Route::get('/admin/pending-officers', [AdminController::class, 'index'])->name('admin.pending');
    Route::patch('/admin/officers/{id}/approve', [AdminController::class, 'approve'])->name('admin.approve');
    Route::patch('/admin/officers/{id}/reject', [AdminController::class, 'reject'])->name('admin.reject');
    Route::patch('/admin/officers/{id}/position', [AdminController::class, 'updatePosition'])->name('admin.position.update');

    // expense routes
    Route::get('/add-expense', [ReceiptController::class, 'index'])->name('add-expense');
    Route::post('/add-expense/parse', [ReceiptController::class, 'parse'])->name('receipt.parse');
    Route::post('/add-expense/upload', [ReceiptController::class, 'upload'])->name('receipt.upload');
    Route::post('/add-balance/delete', [ReceiptController::class, 'delete'])->name('receipt.delete');
    Route::post('/add-expense/store', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/add-expense/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/add-expense/{id}', [ExpenseController::class, 'update'])->name('expenses.update');

    // balance routes
    Route::get('/add-balance', [BalanceController::class, 'index'])->name('add-balance');
    Route::post('/add-balance', [BalanceController::class, 'store'])->name('balances.store');
    Route::get('/add-balance/{id}/edit', [BalanceController::class, 'editBalance'])->name('balances.edit');
    Route::put('/add-balance/{id}', [BalanceController::class, 'updateBalance'])->name('balances.update');

    // deletion
    Route::delete('/add-balance/{id}', [BalanceController::class, 'destroyBalance'])->name('balances.destroy');

    // dashboard route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // records route
    Route::get('/records', [TransactionController::class, 'index'])->name('records.index');
    Route::get('/records/{id}', [TransactionController::class, 'show'])->name('records.show');
    
    // profile routes
    Route::get('/profile', function () {return view('profile');})->name('profile');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    // for log out
    Route::post('/profile', function (Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');   
    })->name('logout');
});