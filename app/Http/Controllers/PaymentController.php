<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function token(Request $request, Order $order, MidtransService $midtrans)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'pending' || ($order->expires_at && $order->expires_at->isPast())) {
            return response()->json(['message' => 'Pesanan ini tidak bisa dibayar.'], 422);
        }

        // Token dibuat sekali lalu dipakai ulang; Midtrans menolak order_id yang sama dua kali.
        if (! $order->snap_token) {
            try {
                $order->snap_token = $midtrans->createSnapToken($order);
                $order->save();
            } catch (\Throwable $e) {
                report($e);

                return response()->json(['message' => 'Gagal membuat pembayaran. Coba lagi.'], 502);
            }
        }

        return response()->json(['token' => $order->snap_token]);
    }

    public function sync(Request $request, Order $order, MidtransService $midtrans)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $status = $midtrans->fetchStatus($order->invoice_number);

        if (! $status || ! isset($status->transaction_status)) {
            return back()->with('status', 'Belum ada transaksi pembayaran untuk pesanan ini.');
        }

        $midtrans->applyStatus(
            $order,
            $status->transaction_status,
            $status->fraud_status ?? null,
            $status->payment_type ?? null
        );

        return back()->with('status', 'Status pembayaran diperbarui.');
    }
}