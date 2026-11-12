<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory, SoftDeletes; // 2. Include it in your model

    protected $guarded = [];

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
