<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::query();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");

            });
        }

        if ($request->type === 'income') {
            $query->where('type', 'income');
        }

        if ($request->type === 'expense') {
            $query->where('type', 'expense');
        }

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->paginate(20)
            ->withQueryString();

        return view(
            'records',
            compact('transactions')
        );
    }
}