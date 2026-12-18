<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();
        $items = $this->cartItems($user);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['quantity' => 'Keranjang masih kosong.']);
        }

        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();

        if ($addresses->isEmpty()) {
            return redirect()->route('addresses.index')
                ->with('status', 'Tambahkan alamat pengiriman dulu sebelum checkout.');
        }

        return view('checkout.index', [
            'items' => $items,
            'addresses' => $addresses,
            'subtotal' => $this->subtotal($items),
            'totalWeight' => $this->totalWeight($items),
        ]);
    }

    public function shippingOptions(Request $request, RajaOngkirService $rajaOngkir)
    {
        $data = $request->validate([
            'address_id' => ['required', 'integer'],
        ]);

        $user = $request->user();
        $address = $user->addresses()->findOrFail($data['address_id']);
        $items = $this->cartItems($user);

        return response()->json(
            $rajaOngkir->calculateCost((int) $address->destination_id, $this->totalWeight($items))
        );
    }

    public function store(Request $request, RajaOngkirService $rajaOngkir)
    {
        $user = $request->user();

        $data = $request->validate([
            'address_id' => ['required', 'integer'],
            'courier' => ['required', 'in:jne,tiki,pos'],
            'service' => ['required', 'string', 'max:50'],
        ]);

        $address = $user->addresses()->findOrFail($data['address_id']);
        $items = $this->cartItems($user);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['quantity' => 'Keranjang masih kosong.']);
        }

        foreach ($items as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart.index')->withErrors([
                    'quantity' => 'Stok "' . $item->product->name . '" tidak mencukupi (tersisa '
                        . $item->product->stock . ').',
                ]);
            }
        }

        $subtotal = $this->subtotal($items);
        $totalWeight = $this->totalWeight($items);

        // Hitung ulang ongkir di server, jangan percaya angka dari browser.
        $option = collect($rajaOngkir->calculateCost((int) $address->destination_id, $totalWeight))
            ->first(fn ($o) => $o['courier'] === $data['courier'] && $o['service'] === $data['service']);

        if (! $option) {
            return back()
                ->withErrors(['service' => 'Layanan pengiriman tidak tersedia. Pilih ulang kurir.'])
                ->withInput();
        }

        $order = DB::transaction(function () use ($user, $address, $items, $subtotal, $totalWeight, $option) {
            $order = Order::create([
                'user_id' => $user->id,
                'invoice_number' => $this->makeInvoiceNumber(),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_cost' => $option['cost'],
                'grand_total' => $subtotal + $option['cost'],
                'total_weight_gram' => $totalWeight,
                'courier' => $option['courier'],
                'courier_service' => $option['service'],
                'recipient_name' => $address->recipient_name,
                'recipient_phone' => $address->phone,
                'address_detail' => $address->address_detail,
                'district' => $address->district,
                'city' => $address->city,
                'province' => $address->province,
                'postal_code' => $address->postal_code,
                'expires_at' => now()->addDay(),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product->id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->product->price,
                    'weight_gram' => $item->product->weight_gram,
                ]);
            }

            $order->trackings()->create([
                'description' => 'Pesanan dibuat. Menunggu pembayaran.',
                'occurred_at' => now(),
            ]);
            
            // Keranjang dikosongkan setelah pesanan terbentuk.
            $user->carts()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('status', 'Pesanan dibuat. Silakan lanjut ke pembayaran.');
    }

    private function cartItems($user)
    {
        return $user->carts()->with('product')->get()->filter(fn ($item) => $item->product);
    }

    private function subtotal($items): int
    {
        return (int) $items->sum(fn ($item) => $item->product->price * $item->quantity);
    }

    private function totalWeight($items): int
    {
        return (int) $items->sum(fn ($item) => $item->product->weight_gram * $item->quantity);
    }

    private function makeInvoiceNumber(): string
    {
        do {
            $number = 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (Order::where('invoice_number', $number)->exists());

        return $number;
    }
}