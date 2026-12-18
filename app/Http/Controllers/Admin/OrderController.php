<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private const LABELS = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Dibayar',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'expired' => 'Kedaluwarsa',
        'cancelled' => 'Dibatalkan',
    ];

    public function index(Request $request)
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(self::LABELS))],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $orders = Order::with('user')
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($data['q'] ?? null, function ($query, $term) {
                $query->where(function ($inner) use ($term) {
                    $inner->where('invoice_number', 'like', '%' . $term . '%')
                        ->orWhere('recipient_name', 'like', '%' . $term . '%');
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => self::LABELS,
            'status' => $data['status'] ?? null,
            'search' => $data['q'] ?? '',
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items', 'user', 'paymentNotifications', 'trackings']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['processing', 'shipped', 'completed'])],
            'tracking_number' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9\-]+$/'],
        ], [
            'tracking_number.regex' => 'Nomor resi hanya boleh berisi huruf, angka, dan tanda hubung.',
        ]);

        // Satu-satunya perpindahan yang diizinkan: maju satu tahap.
        $allowed = [
            'paid' => 'processing',
            'processing' => 'shipped',
            'shipped' => 'completed',
        ];

        if (($allowed[$order->status] ?? null) !== $data['status']) {
            return back()->withErrors(['status' => 'Perubahan status tidak valid untuk pesanan ini.']);
        }

        if ($data['status'] === 'shipped') {
            if (empty($data['tracking_number'])) {
                return back()
                    ->withErrors(['tracking_number' => 'Nomor resi wajib diisi untuk status Dikirim.'])
                    ->withInput();
            }

            $order->tracking_number = $data['tracking_number'];
            $order->shipped_at = now();
        }

        $order->status = $data['status'];
        $order->save();

        $descriptions = [
            'processing' => 'Pesanan sedang diproses oleh penjual.',
            'shipped' => 'Paket diserahkan ke kurir ' . strtoupper($order->courier) . ' ' . $order->courier_service
                . '. Nomor resi: ' . $order->tracking_number . '.',
            'completed' => 'Pesanan selesai.',
        ];

        $order->trackings()->create([
            'description' => $descriptions[$data['status']],
            'occurred_at' => now(),
        ]);

        return back()->with('status', 'Status pesanan diperbarui menjadi ' . $order->statusLabel() . '.');
    }

    public function addTracking(Request $request, Order $order)
    {
        if (! in_array($order->status, ['processing', 'shipped'], true)) {
            return back()->withErrors([
                'description' => 'Riwayat pengiriman hanya bisa ditambah saat pesanan Diproses atau Dikirim.',
            ]);
        }

        $data = $request->validate([
            'description' => ['required', 'string', 'max:200'],
            'location' => ['nullable', 'string', 'max:100'],
        ], [
            'description.required' => 'Keterangan riwayat wajib diisi.',
        ]);

        $order->trackings()->create([
            'description' => $data['description'],
            'location' => $data['location'] ?? null,
            'occurred_at' => now(),
        ]);

        return back()->with('status', 'Riwayat pengiriman ditambahkan.');
    }
}