<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index() {
        $transactions = Transaction::orderBy('created_at', 'desc')->get();
        $actual_date = Transaction::get(['transaction_date']);

        // Group transactions by date labels
        $groupedTransactions = $transactions->groupBy(function($item) {
            $date = Carbon::parse($item->created_at);
            
            if ($date->isToday()) {
                return 'Today';
            } elseif ($date->isYesterday()) {
                return 'Yesterday';
            }
            
            return $date->format('F d'); // Example: September 18
        });

        return view('records.index', compact('groupedTransactions','actual_date'));
    }

    public function show($id)
    {
        $item = Transaction::where('id', $id)->first();

        if (!$item) {
            abort(404);
        }

        return view('records.show', compact('item'));
    }
}
