<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFunds = Transaction::where('type', 'income')
            ->sum('amount');

        $totalExpenses = Transaction::where('type', 'expense')
            ->sum('amount');

        $remainingFunds = $totalFunds - $totalExpenses;

        $recentTransactions = Transaction::latest('transaction_date')
            ->take(10)
            ->get();

        $categories = Transaction::where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('dashboard', compact(
            'totalFunds',
            'totalExpenses',
            'remainingFunds',
            'recentTransactions',
            'categories'
        ));
    }
}