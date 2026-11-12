<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class BalanceController extends Controller
{
    public function index() {
        $balance = Transaction::where('user_id', auth()->id())->where('type', 'balance')->sum('amount');
        $expense = Transaction::where('user_id', auth()->id())->where('type', 'expense')->sum('amount');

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
    public function editBalance($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->where('type', 'balance')
            ->findOrFail($id);

        // Calculate current remaining budget
        $totalBalance = Transaction::where('user_id', auth()->id())->where('type', 'balance')->sum('amount');
        $totalExpense = Transaction::where('user_id', auth()->id())->where('type', 'expense')->sum('amount');
        $remaining = $totalBalance - $totalExpense;

        return view('add-balance', compact('transaction', 'remaining'));
    }

    public function updateBalance(Request $request, $id)
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->where('type', 'balance')
            ->findOrFail($id);

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'amount'           => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'category'         => 'required|string|max:255',
            'payment_method'   => 'required|string|max:255',
            'notes'            => 'nullable|string',
        ]);

        $transaction->update([
            'title'            => $validated['title'],
            'amount'           => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'category'         => $validated['category'],
            'payment_method'   => $validated['payment_method'],
            'notes'            => $validated['notes'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Balance updated successfully!');
    }
    public function destroyBalance($id)
    {
        $balances = Transaction::where('user_id', auth()->id())
            ->findOrFail($id);

        $balances->delete();

        return redirect()->route('dashboard')->with('success', 'Transaction deleted successfully!');
    }
}
