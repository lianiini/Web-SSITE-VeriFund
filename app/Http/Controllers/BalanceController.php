<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class BalanceController extends Controller
{
    public function index() {
        $balance = Transaction::where('type','balance')->sum('amount');
        $expense = Transaction::where('type','expense')->sum('amount');

        $remaining = $balance - $expense;

        return view('add-balance', compact('remaining'));
    }

    public function store(Request $request) 
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'category' => 'required|string',
            'transaction_date' => 'required|date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        Transaction::create([
            'user_id' => auth()->id(),
            'type' => 'balance',
            'amount' => $validated['amount'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'transaction_date' => $validated['transaction_date'],
            'payment_method'   => $validated['payment_method'],
            'notes' => $validated['notes'],
            
            'receipt_number'   => null,
            'receipt_photo'    => null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Balance added successfully!');
    }
}
