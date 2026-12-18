<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken(Order $order): string
    {
        $order->loadMissing(['items', 'user']);

        $items = $order->items->map(fn ($item) => [
            'id' => (string) $item->product_id,
            'price' => (int) $item->unit_price,
            'quantity' => (int) $item->quantity,
            'name' => Str::limit($item->product_name, 50, ''),
        ])->all();

        $items[] = [
            'id' => 'SHIPPING',
            'price' => (int) $order->shipping_cost,
            'quantity' => 1,
            'name' => Str::limit('Ongkir ' . strtoupper($order->courier) . ' ' . $order->courier_service, 50, ''),
        ];

        $params = [
            'transaction_details' => [
                'order_id' => $order->invoice_number,
                'gross_amount' => (int) $order->grand_total,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => Str::limit($order->recipient_name, 50, ''),
                'email' => $order->user->email,
                'phone' => $order->recipient_phone,
            ],
        ];

        return Snap::getSnapToken($params);
    }

    public function fetchStatus(string $orderId): ?object
    {
        try {
            return Transaction::status($orderId);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function applyStatus(Order $order, string $transactionStatus, ?string $fraudStatus = null, ?string $paymentType = null): void
    {
        DB::transaction(function () use ($order, $transactionStatus, $fraudStatus, $paymentType) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->with('items')->first();

            // Hanya pesanan pending yang boleh berubah, sehingga notifikasi ganda tidak berdampak.
            if (! $locked || $locked->status !== 'pending') {
                return;
            }

            if ($paymentType) {
                $locked->payment_type = $paymentType;
            }

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && ($fraudStatus === null || $fraudStatus === 'accept'));

            if ($isPaid) {
                $this->deductStock($locked);
                $locked->status = 'paid';
                $locked->paid_at = now();

                $locked->trackings()->create([
                    'description' => 'Pembayaran diterima.',
                    'occurred_at' => now(),
                ]);
            } elseif ($transactionStatus === 'expire') {
                $locked->status = 'expired';

                $locked->trackings()->create([
                    'description' => 'Batas waktu pembayaran habis. Pesanan kedaluwarsa.',
                    'occurred_at' => now(),
                ]);
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'failure'], true)) {
                $locked->status = 'cancelled';

                $locked->trackings()->create([
                    'description' => 'Pembayaran gagal atau dibatalkan. Pesanan dibatalkan.',
                    'occurred_at' => now(),
                ]);
            }
            // status 'pending' atau 'challenge': pesanan tetap pending

            $locked->save();
        });
    }

    private function deductStock(Order $order): void
    {
        if ($order->stock_deducted_at !== null) {
            return;
        }

        foreach ($order->items as $item) {
            $product = Product::withTrashed()->whereKey($item->product_id)->lockForUpdate()->first();

            if (! $product) {
                continue;
            }

            if ($product->stock < $item->quantity) {
                Log::warning("Stok tidak cukup untuk order {$order->invoice_number}, produk {$product->id}");
            }

            $product->stock = max(0, $product->stock - $item->quantity);
            $product->save();
        }

        $order->stock_deducted_at = now();
    }
}