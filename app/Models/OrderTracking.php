<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTracking extends Model
{
    protected $fillable = ['description', 'location', 'occurred_at'];

    protected $casts = ['occurred_at' => 'datetime'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}