<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentNotification extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'raw_payload' => 'array',
        'signature_valid' => 'boolean',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}