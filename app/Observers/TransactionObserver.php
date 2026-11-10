<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id'        => Auth::id() ?? $transaction->user_id,
            'transaction_id' => $transaction->id,
            'action'         => 'Created Transaction',
            'details'        => 'Added a new ' . $transaction->type . ' record amounting to ₱' . number_format($transaction->amount, 2),
        ]);
    }

    public function updated(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id'        => Auth::id() ?? $transaction->user_id,
            'transaction_id' => $transaction->id,
            'action'         => 'Updated Transaction',
            'details'        => 'Modified transaction details for ID #' . $transaction->id,
        ]);
    }

    public function deleted(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id'        => Auth::id() ?? $transaction->user_id,
            'transaction_id' => null, // Set to null since the transaction was deleted
            'action'         => 'Deleted Transaction',
            'details'        => 'Removed transaction ID #' . $transaction->id,
        ]);
    }
}