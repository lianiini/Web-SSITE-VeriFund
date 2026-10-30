<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'type',
        'amount',
        'title',
        'category',
        'transaction_date',
        'payment_method',
        'receipt_number',
        'receipt_photo',
        'notes',
    ];
}
