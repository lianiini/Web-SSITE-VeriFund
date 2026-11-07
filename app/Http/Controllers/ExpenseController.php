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
}
