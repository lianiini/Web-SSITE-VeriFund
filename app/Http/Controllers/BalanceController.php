<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function create()
    {
        $balance = Transaction::where('type', 'income')
            ->sum('amount')
            -
            Transaction::where('type', 'expense')
            ->sum('amount');

        return view('balance.create', compact('balance'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'student_name' => ['nullable', 'string', 'max:255'],
            'student_id' => ['nullable', 'string', 'max:255'],
            'payment_type' => ['required', 'string'],
            'payment_method' => ['required', 'string'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        Transaction::create([
            'type' => 'income',

            'amount' => $validated['amount'],

            'title' => $validated['student_name']
                ?? 'Balance Addition',

            'category' => $validated['payment_type'],

            'student_name' => $validated['student_name'] ?? null,

            'student_id' => $validated['student_id'] ?? null,

            'payment_type' => $validated['payment_type'],

            'payment_method' => $validated['payment_method'],

            'transaction_date' => $validated['transaction_date'],

            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Balance added successfully.');
    }
}