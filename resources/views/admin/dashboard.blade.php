<x-admin-layout title="Dashboard | HandyMade Admin">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="bg-white border rounded-lg p-4">
            <p class="text-sm text-gray-500">Total pesanan masuk</p>
            <p class="text-2xl font-bold mt-1">{{ $totalOrders }}</p>
        </div>
        <div class="bg-white border rounded-lg p-4">
            <p class="text-sm text-gray-500">Menunggu pembayaran</p>
            <p class="text-2xl font-bold mt-1">{{ $pendingOrders }}</p>
        </div>
        <div class="bg-white border rounded-lg p-4">
            <p class="text-sm text-gray-500">Perlu diproses (sudah dibayar)</p>
            <p class="text-2xl font-bold mt-1 text-orange-600">{{ $toProcess }}</p>
        </div>
        <div class="bg-white border rounded-lg p-4">
            <p class="text-sm text-gray-500">Jumlah produk</p>
            <p class="text-2xl font-bold mt-1">{{ $totalProducts }}</p>
        </div>
        <div class="bg-white border rounded-lg p-4 sm:col-span-2">
            <p class="text-sm text-gray-500">Total pendapatan (pesanan sudah dibayar, termasuk ongkir)</p>
            <p class="text-2xl font-bold mt-1">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="bg-white border rounded-lg p-4">
            <h2 class="font-semibold mb-3">Stok menipis (5 atau kurang)</h2>
            @forelse ($lowStock as $product)
                <div class="flex justify-between border-t py-2 text-sm first:border-t-0">
                    <span>{{ $product->name }}</span>
                    <span class="font-semibold {{ $product->stock === 0 ? 'text-red-600' : '' }}">
                        {{ $product->stock }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Semua stok aman.</p>
            @endforelse
        </section>

        <section class="bg-white border rounded-lg p-4">
            <h2 class="font-semibold mb-3">Pesanan terbaru</h2>
            @forelse ($latestOrders as $order)
                <div class="flex justify-between gap-2 border-t py-2 text-sm first:border-t-0">
                    <span>
                        <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-orange-600">{{ $order->invoice_number }}</a>
                        <span class="block text-xs text-gray-500">{{ $order->user->name }}</span>
                    </span>
                    <span class="text-right">
                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                        <span class="block text-xs text-gray-500">{{ $order->statusLabel() }}</span>
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada pesanan.</p>
            @endforelse
        </section>
    </div>
</x-admin-layout>