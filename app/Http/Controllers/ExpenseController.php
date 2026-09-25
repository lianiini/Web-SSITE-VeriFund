<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string'],
            'transaction_date' => ['required', 'date'],
            'receipt_number' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'receipt_photo' => [
                'nullable',
                'image',
                'max:5120'
            ],
        ]);

        $photoPath = null;

        if ($request->hasFile('receipt_photo')) {
            $photoPath = $request
                ->file('receipt_photo')
                ->store('receipts', 'public');
        }

        Transaction::create([
            'type' => 'expense',

            'amount' => $validated['amount'],

            'title' => $validated['description'],

            'category' => $validated['category'],

            'description' => $validated['description'],

            'receipt_number' => $validated['receipt_number'] ?? null,

            'receipt_photo' => $photoPath,

            'transaction_date' => $validated['transaction_date'],

            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Expense added successfully.');
    }
}

