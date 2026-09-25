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
        'student_name',
        'student_id',
        'payment_type',
        'payment_method',
        'receipt_number',
        'receipt_photo',
        'description',
        'notes',
        'transaction_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];
}