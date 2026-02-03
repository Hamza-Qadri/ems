<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'fee_id',
        'amount',
        'payment_method',
        'transaction_id',
        'status', // success, failed, pending
    ];

    public function fee()
    {
        return $this->belongsTo(Fee::class);
    }
}
