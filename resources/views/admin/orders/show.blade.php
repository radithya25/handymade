<x-admin-layout :title="'Pesanan ' . $order->invoice_number . ' | HandyMade Admin'">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-600 hover:text-orange-600">
        &larr; Kembali ke daftar pesanan
    </a>

    <div class="mt-3 mb-6 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h1 class="text-2xl font-bold">{{ $order->invoice_number }}</h1>
            <p class="text-sm text-gray-500">
                {{ $order->created_at->format('d M Y H:i') }} &middot; {{ $order->user->name }} ({{ $order->user->email }})
            </p>
        </div>
        <span class="rounded-full bg-orange-100 text-orange-700 px-3 py-1 text-sm font-semibold">
            {{ $order->statusLabel() }}
        </span>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white border rounded-lg p-4">
                <h2 class="font-semibold mb-3">Produk</h2>
                <ul class="divide-y text-sm">
                    @foreach ($order->items as $item)
                        <li class="py-2 flex justify-between gap-2">
                            <span>
                                {{ $item->product_name }} &times; {{ $item->quantity }}
                                <span class="block text-xs text-gray-500">
                                    {{ number_format($item->weight_gram * $item->quantity, 0, ',', '.') }} gram
                                </span>
                            </span>
                            <span>Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-3 pt-3 border-t text-sm space-y-1">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Subtotal</dt>
                        <dd>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Ongkir ({{ number_format($order->total_weight_gram, 0, ',', '.') }} gram)</dt>
                        <dd>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between font-bold text-base">
                        <dt>Total</dt>
                        <dd class="text-orange-600">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="bg-white border rounded-lg p-4 text-sm">
                <h2 class="font-semibold mb-3">Alamat pengiriman</h2>
                <p class="font-semibold">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                <p class="text-gray-600">
                    {{ $order->address_detail }}, {{ $order->district }}, {{ $order->city }},
                    {{ $order->province }} {{ $order->postal_code }}
                </p>
                <p class="mt-2">
                    Kurir: <span class="font-semibold">{{ strtoupper($order->courier) }} {{ $order->courier_service }}</span>
                </p>
                @if ($order->tracking_number)
                    <p>Nomor resi: <span class="font-semibold">{{ $order->tracking_number }}</span></p>
                @endif
            </section>

            <section class="bg-white border rounded-lg p-4 text-sm">
                <h2 class="font-semibold mb-3">Catatan notifikasi pembayaran</h2>
                @forelse ($order->paymentNotifications as $notification)
                    <div class="flex justify-between border-t py-2 first:border-t-0">
                        <span>
                            {{ $notification->transaction_status }}
                            <span class="block text-xs text-gray-500">{{ $notification->created_at->format('d M Y H:i:s') }}</span>
                        </span>
                        <span class="{{ $notification->signature_valid ? 'text-green-700' : 'text-red-600' }}">
                            {{ $notification->signature_valid ? 'Signature valid' : 'Signature tidak valid' }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada notifikasi.</p>
                @endforelse
            </section>

            <section class="bg-white border rounded-lg p-4">
                <h2 class="font-semibold mb-3">Riwayat pesanan dan pengiriman</h2>
                <x-order-timeline :trackings="$order->trackings" />
            </section>
        </div>

        <aside class="bg-white border rounded-lg p-4 h-fit text-sm">
            <h2 class="font-semibold mb-3">Status pesanan</h2>

            @php
                $next = [
                    'paid' => ['processing', 'Tandai Diproses'],
                    'processing' => ['shipped', 'Tandai Dikirim'],
                    'shipped' => ['completed', 'Tandai Selesai'],
                ][$order->status] ?? null;
            @endphp

            @if ($order->paid_at)
                <p class="mb-3 text-green-700">
                    Dibayar {{ $order->paid_at->format('d M Y H:i') }}
                    @if ($order->payment_type) ({{ $order->payment_type }}) @endif
                </p>
            @endif

            @if ($next)
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $next[0] }}">

                    @if ($next[0] === 'shipped')
                        <div>
                            <label class="block text-gray-600 mb-1">Nomor resi ({{ strtoupper($order->courier) }})</label>
                            <input type="text" name="tracking_number" value="{{ old('tracking_number') }}"
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                        </div>
                    @endif

                    <button type="submit"
                            class="w-full rounded-md bg-orange-600 px-4 py-2 font-semibold text-white hover:bg-orange-700">
                        {{ $next[1] }}
                    </button>
                </form>
            @elseif ($order->status === 'pending')
                <p class="text-gray-600">Menunggu pelanggan menyelesaikan pembayaran.</p>
            @else
                <p class="text-gray-600">Tidak ada aksi lanjutan untuk status ini.</p>
            @endif

                        @if (in_array($order->status, ['processing', 'shipped'], true))
                <form method="POST" action="{{ route('admin.orders.tracking', $order) }}"
                      class="mt-4 space-y-3 border-t pt-4">
                    @csrf
                    <h3 class="font-semibold">Tambah riwayat pengiriman</h3>
                    <input type="text" name="description" value="{{ old('description') }}"
                           placeholder="Contoh: Paket tiba di gudang transit"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <input type="text" name="location" value="{{ old('location') }}"
                           placeholder="Lokasi (opsional)"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <button type="submit" class="w-full rounded-md border px-4 py-2 font-semibold hover:bg-gray-50">
                        Tambah
                    </button>
                </form>
            @endif
        </aside>
    </div>
</x-admin-layout>