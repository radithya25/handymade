<x-admin-layout title="Pesanan | HandyMade Admin">
    <h1 class="text-2xl font-bold mb-4">Pesanan</h1>

    <div class="flex flex-wrap gap-2 mb-4 text-sm">
        <a href="{{ route('admin.orders.index', array_filter(['q' => $search])) }}"
           class="px-3 py-1.5 rounded-full border {{ $status ? 'bg-white' : 'bg-orange-600 text-white border-orange-600' }}">
            Semua
        </a>
        @foreach ($statuses as $value => $label)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $value, 'q' => $search])) }}"
               class="px-3 py-1.5 rounded-full border {{ $status === $value ? 'bg-orange-600 text-white border-orange-600' : 'bg-white' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-4 max-w-sm">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari invoice atau nama penerima..."
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    </form>

    <div class="bg-white border rounded-lg overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-2">Invoice</th>
                    <th class="px-4 py-2">Pelanggan</th>
                    <th class="px-4 py-2">Total</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t">
                        <td class="px-4 py-2 font-semibold">{{ $order->invoice_number }}</td>
                        <td class="px-4 py-2">
                            {{ $order->user->name }}
                            <span class="block text-xs text-gray-500">Penerima: {{ $order->recipient_name }}</span>
                        </td>
                        <td class="px-4 py-2">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">
                            <span class="rounded bg-orange-100 text-orange-700 text-xs px-2 py-0.5">
                                {{ $order->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="text-orange-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Pesanan tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</x-admin-layout>