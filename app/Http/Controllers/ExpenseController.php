<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Transaction;

class ExpenseController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'category' => 'required|string|max:255',
            'reference_number' => 'nullable|string|max:255',
            'receipt_photo' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        // Get uploaded receipt path
        $receiptPath = $validated['receipt_photo'] ?? null;

        // Verify that the receipt actually exists
        if ($receiptPath) {

            if (
                !str_starts_with($receiptPath, 'receipts/') ||
                str_contains($receiptPath, '..') ||
                !Storage::disk('public')->exists($receiptPath)
            ) {
                return back()
                    ->withErrors(['receipt_photo' => 'Invalid receipt file.'])
                    ->withInput();
            }
        }

        // Save expense to transactions table
        Transaction::create([
            'user_id' => auth()->id(),
            'type' => 'expense',
            'amount' => $validated['amount'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'transaction_date' => $validated['date'],
            'receipt_number' => $validated['reference_number'] ?? null,
            'receipt_photo' => $receiptPath,
            'notes' => $validated['notes'] ?? null
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Expense added successfully!');
    }

    public function edit($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);

        // Calculate remaining budget on the fly
        $totalBalance = Transaction::where('user_id', auth()->id())->where('type', 'balance')->sum('amount');
        $totalExpense = Transaction::where('user_id', auth()->id())->where('type', 'expense')->sum('amount');
        $remaining = $totalBalance - $totalExpense;

        return view('add-expense', compact('transaction', 'remaining'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'amount'           => 'required|numeric|min:0.01',
            'category'         => 'required|string|max:255',
            'date'             => 'required|date',
            'type'             => 'required|in:expense,balance',
            'reference_number' => 'nullable|string|max:255',
            'receipt_photo'    => 'nullable|string',
            'notes'            => 'nullable|string',
        ]);

        // Optional receipt verification if changed
        $receiptPath = $validated['receipt_photo'] ?? $transaction->receipt_photo;
        if ($receiptPath && $receiptPath !== $transaction->receipt_photo) {
            if (
                !str_starts_with($receiptPath, 'receipts/') ||
                str_contains($receiptPath, '..') ||
                !Storage::disk('public')->exists($receiptPath)
            ) {
                return back()
                    ->withErrors(['receipt_photo' => 'Invalid receipt file.'])
                    ->withInput();
            }
        }

        $transaction->update([
            'title'            => $validated['title'],
            'amount'           => $validated['amount'],
            'category'         => $validated['category'],
            'transaction_date' => $validated['date'],
            'type'             => $validated['type'],
            'receipt_number'   => $validated['reference_number'] ?? null,
            'receipt_photo'    => $receiptPath,
            'notes'            => $validated['notes'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Transaction updated successfully!');
    }
}
