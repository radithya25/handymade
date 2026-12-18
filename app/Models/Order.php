<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'shipped_at' => 'datetime',
        'stock_deducted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentNotifications()
    {
        return $this->hasMany(PaymentNotification::class);
    }
        public function getRouteKeyName(): string
    {
        return 'invoice_number';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Dibayar',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }
    
    public function trackings()
    {
        return $this->hasMany(OrderTracking::class)
            ->orderByDesc('occurred_at')
            ->orderByDesc('id');
    }
}