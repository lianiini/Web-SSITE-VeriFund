<?php

namespace App\Observers;

use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\ActivityLog;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? $transaction->user_id,
            'action'  => 'Created Transaction',
            'details' => 'Added a new balance record (ID #' . $transaction->id . ') amounting to ₱' . ($transaction->amount ?? '0.00'),
        ]);
    }

    public function updated(Transaction $transaction): void
    {
        $changes = collect($balance->getChanges())->keys()->implode(', ');

        ActivityLog::create([
            'user_id' => Auth::id() ?? $transaction->user_id,
            'action'  => 'Updated Transaction',
            'details' => 'Modified transaction ID #' . $transaction->id . ' (Changed fields: ' . ($changes ?: 'none') . ')',
        ]);
    }

    public function deleted(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? $transaction->user_id,
            'action'  => 'Deleted Transaction',
            'details' => 'Permanently removed transaction record ID #' . $transaction->id,
        ]);
    }
}
