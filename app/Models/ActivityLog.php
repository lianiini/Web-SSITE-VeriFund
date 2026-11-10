<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id', // Added
        'action',
        'details',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to Transaction
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}