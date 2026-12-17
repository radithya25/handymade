<x-shop-layout :title="$product->name . ' | HandyMade'">
    <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-orange-600">
        &larr; Kembali ke katalog
    </a>

    <div class="mt-4 grid md:grid-cols-2 gap-8 bg-white border rounded-lg p-6">
        <div>
            @php
                $images = $product->images;
                $main = $images->firstWhere('is_primary', true) ?? $images->first();
            @endphp

            @if ($main)
                <div x-data="{ active: '{{ asset('storage/' . $main->path) }}' }">
                    <img :src="active" alt="{{ $product->name }}" class="w-full rounded-lg object-cover">

                    @if ($images->count() > 1)
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($images as $img)
                                <button type="button"
                                        @click="active = '{{ asset('storage/' . $img->path) }}'"
                                        class="border rounded overflow-hidden">
                                    <img src="{{ asset('storage/' . $img->path) }}" alt=""
                                         class="h-16 w-16 object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="h-72 bg-gray-200 rounded-lg flex items-center justify-center text-gray-500">
                    Belum ada foto
                </div>
            @endif
        </div>

        <div>
            <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
            <h1 class="text-2xl font-bold mt-1">{{ $product->name }}</h1>

            <p class="text-3xl font-bold text-orange-600 mt-4">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <dl class="mt-4 text-sm grid grid-cols-[auto_1fr] gap-x-4 gap-y-2">
                <dt class="text-gray-500">Berat</dt>
                <dd>{{ number_format($product->weight_gram, 0, ',', '.') }} gram</dd>
                <dt class="text-gray-500">Stok</dt>
                <dd>{{ $product->stock > 0 ? $product->stock . ' tersedia' : 'Stok Habis' }}</dd>
            </dl>

            @if ($product->stock > 0)
                <form method="POST" action="{{ route('cart.store') }}" class="mt-6 flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                           class="w-20 rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <button type="submit"
                            class="rounded-md bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700">
                        Tambah ke Keranjang
                    </button>
                </form>
                @error('quantity')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            @else
                <p class="mt-6 text-sm font-semibold text-red-600">Stok habis</p>
            @endif

            <div class="mt-6">
                <h2 class="font-semibold">Deskripsi</h2>
                <p class="mt-1 text-gray-700 whitespace-pre-line">{{ $product->description }}</p>
            </div>
        </div>
    </div>
</x-shop-layout>