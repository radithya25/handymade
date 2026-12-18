<x-shop-layout :title="'Pesanan ' . $order->invoice_number . ' | HandyMade'">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Pesanan {{ $order->invoice_number }}</h1>
            <p class="text-sm text-gray-500">Dibuat {{ $order->created_at->format('d M Y H:i') }}</p>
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
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }} &middot;
                                    {{ number_format($item->weight_gram, 0, ',', '.') }} gram/pcs
                                </span>
                            </span>
                            <span>Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="bg-white border rounded-lg p-4 text-sm">
                <h2 class="font-semibold mb-3">Pengiriman</h2>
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

            <section class="bg-white border rounded-lg p-4">
                <h2 class="font-semibold mb-3">Riwayat pesanan</h2>
                <x-order-timeline :trackings="$order->trackings" />
            </section>
            
        </div>

        <aside class="bg-white border rounded-lg p-4 h-fit text-sm">
            <h2 class="font-semibold mb-3">Rincian biaya</h2>
            <dl class="space-y-1">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Subtotal</dt>
                    <dd>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Ongkir ({{ number_format($order->total_weight_gram, 0, ',', '.') }} gram)</dt>
                    <dd>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between text-base font-bold pt-2 border-t">
                    <dt>Total</dt>
                    <dd class="text-orange-600">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</dd>
                </div>
            </dl>

                       @if ($order->paid_at)
                <p class="mt-4 rounded-md bg-green-50 border border-green-200 px-3 py-2 text-green-800">
                    Dibayar {{ $order->paid_at->format('d M Y H:i') }}
                    @if ($order->payment_type)
                        ({{ $order->payment_type }})
                    @endif
                </p>
            @endif

            @if ($order->status === 'pending')
                <div class="mt-4 space-y-2"
                     x-data="{
                        loading: false,
                        message: '',
                        async pay() {
                            this.loading = true;
                            this.message = '';
                            try {
                                const res = await fetch('{{ route('orders.pay', $order) }}', {
                                    method: 'POST',
                                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                });
                                const data = await res.json();
                                if (!res.ok) {
                                    this.message = data.message || 'Gagal memulai pembayaran.';
                                } else {
                                    window.snap.pay(data.token, {
                                        onSuccess: () => { window.location.reload(); },
                                        onPending: () => { window.location.reload(); },
                                        onError: () => { this.message = 'Pembayaran gagal. Silakan coba lagi.'; },
                                        onClose: () => { this.message = 'Pembayaran belum diselesaikan.'; }
                                    });
                                }
                            } catch (e) {
                                this.message = 'Terjadi kesalahan jaringan.';
                            }
                            this.loading = false;
                        }
                     }">
                    <button type="button" @click="pay()" :disabled="loading"
                            class="w-full rounded-md bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700 disabled:opacity-50">
                        Bayar Sekarang
                    </button>
                    <p x-show="message" x-text="message" class="text-sm text-gray-600"></p>
                </div>

                <form method="POST" action="{{ route('orders.sync', $order) }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-md border px-5 py-2 text-sm hover:bg-gray-50">
                        Cek status pembayaran
                    </button>
                </form>

                <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
            @endif
        </aside>
    </div>
</x-shop-layout>                       