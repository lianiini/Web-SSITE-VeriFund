<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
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
