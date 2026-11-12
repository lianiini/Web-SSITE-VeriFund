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
            'action'         => 'create',
            'details'        => 'Added ' . $transaction->type . ' record for ID #' . $transaction->id . ' amounting to ₱' . number_format($transaction->amount, 2),
        ]);
    }

    public function updated(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id'        => Auth::id() ?? $transaction->user_id,
            'transaction_id' => $transaction->id,
            'action'         => 'update',
            'details'        => 'Modified ' . $transaction->type . ' details for ID #' . $transaction->id,
        ]);
    }

    public function deleted(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id'        => Auth::id() ?? $transaction->user_id,
            'transaction_id' => null, // Set to null since the transaction was deleted
            'action'         => 'delete',
            'details'        => 'Removed transaction ID #' . $transaction->id,
        ]);
    }
}