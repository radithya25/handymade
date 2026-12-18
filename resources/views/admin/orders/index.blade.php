<x-shop-layout title="Pesanan Saya | HandyMade">
    <h1 class="text-2xl font-bold mb-6">Pesanan Saya</h1>

    @forelse ($orders as $order)
        <a href="{{ route('orders.show', $order) }}"
           class="block bg-white border rounded-lg p-4 mb-3 hover:border-orange-400">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="font-semibold">{{ $order->invoice_number }}</p>
                    <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</p>
                </div>
                <span class="rounded-full bg-orange-100 text-orange-700 px-3 py-1 text-xs font-semibold">
                    {{ $order->statusLabel() }}
                </span>
            </div>
            <div class="mt-2 flex flex-wrap justify-between gap-2 text-sm text-gray-600">
                <span>
                    {{ $order->items_count }} produk
                    @if ($order->tracking_number)
                        &middot; Resi: {{ $order->tracking_number }}
                    @endif
                </span>
                <span class="font-semibold text-gray-900">
                    Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                </span>
            </div>
        </a>
    @empty
        <p class="text-gray-600">
            Belum ada pesanan.
            <a href="{{ route('products.index') }}" class="text-orange-600 underline">Mulai belanja</a>
        </p>
    @endforelse

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</x-shop-layout>