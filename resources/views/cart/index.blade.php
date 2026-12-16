<x-shop-layout title="Keranjang | HandyMade">
    <h1 class="text-2xl font-bold mb-6">Keranjang Belanja</h1>

    @error('quantity')
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-2 text-sm text-red-700">
            {{ $message }}
        </div>
    @enderror

    @if ($items->isEmpty())
        <p class="text-gray-600">
            Keranjang masih kosong.
            <a href="{{ route('products.index') }}" class="text-orange-600 underline">Mulai belanja</a>
        </p>
    @else
        <div class="bg-white border rounded-lg divide-y">
            @foreach ($items as $item)
                <div class="p-4 flex flex-wrap items-center gap-4">
                    <div class="flex-1 min-w-48">
                        <a href="{{ route('products.show', $item->product) }}" class="font-semibold hover:text-orange-600">
                            {{ $item->product->name }}
                        </a>
                        <p class="text-sm text-gray-500">
                            Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            &middot; {{ number_format($item->product->weight_gram, 0, ',', '.') }} gram/pcs
                        </p>
                    </div>

                    <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item->quantity }}"
                               min="1" max="{{ $item->product->stock }}"
                               class="w-20 rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                        <button type="submit" class="text-sm border rounded px-3 py-1.5 hover:bg-gray-50">Ubah</button>
                    </form>

                    <p class="w-32 text-right font-semibold">
                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                    </p>

                    <form method="POST" action="{{ route('cart.destroy', $item) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6 bg-white border rounded-lg p-4 flex flex-wrap justify-between items-center gap-4">
            <p class="text-sm text-gray-600">
                Total berat:
                <span class="font-semibold">{{ number_format($totalWeight, 0, ',', '.') }} gram</span>
                ({{ number_format($totalWeight / 1000, 2, ',', '.') }} kg)
            </p>
            <p class="text-lg font-bold">
                Total: <span class="text-orange-600">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
            </p>
            <a href="{{ route('checkout.create') }}"
                class="rounded-md bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700">
                Lanjut ke Checkout
            </a>
        </div>
    @endif
</x-shop-layout>