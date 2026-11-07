<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index() {
        $transactions = Transaction::orderBy('created_at', 'desc')->take(5)->get();
        $totalbalance = Transaction::where('type','balance')->sum('amount');
        $categoryData = Transaction::where('type', 'expense')
                            ->get()
                            ->groupBy('category')
                            ->map(function ($rows) {
                                return $rows->sum('amount');
                            });
        $labels = $categoryData->keys();
        $data = $categoryData->values();
        $totalexpense = $categoryData->sum();

        $remaining = $totalbalance - $totalexpense;

        return view('dashboard', compact('totalbalance', 'categoryData', 'labels', 'data', 'remaining','transactions'));
    }
}
