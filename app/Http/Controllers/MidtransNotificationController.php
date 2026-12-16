<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentNotification;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans)
    {
        $payload = $request->all();

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . config('services.midtrans.signature_key'));
        $valid = $signature !== '' && hash_equals($expected, $signature);

        $order = Order::where('invoice_number', $orderId)->first();

        // Setiap notifikasi dicatat, termasuk yang signature-nya tidak valid.
        PaymentNotification::create([
            'order_id' => $order?->id,
            'transaction_id' => $payload['transaction_id'] ?? null,
            'transaction_status' => $payload['transaction_status'] ?? 'unknown',
            'signature_valid' => $valid,
            'raw_payload' => $payload,
        ]);

        if (! $valid) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ((int) round((float) $grossAmount) !== (int) $order->grand_total) {
            Log::warning("Nominal notifikasi tidak cocok untuk order {$order->invoice_number}");

            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        $midtrans->applyStatus(
            $order,
            (string) ($payload['transaction_status'] ?? ''),
            $payload['fraud_status'] ?? null,
            $payload['payment_type'] ?? null
        );

        return response()->json(['message' => 'OK']);
    }
}