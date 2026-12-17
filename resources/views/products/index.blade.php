<x-shop-layout title="Katalog Produk | HandyMade">
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('products.index', array_filter(['q' => $search])) }}"
           class="px-3 py-1.5 rounded-full text-sm border {{ $activeCategory ? 'bg-white text-gray-700' : 'bg-orange-600 text-white border-orange-600' }}">
            Semua
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('products.index', array_filter(['category' => $category->slug, 'q' => $search])) }}"
               class="px-3 py-1.5 rounded-full text-sm border {{ $activeCategory === $category->slug ? 'bg-orange-600 text-white border-orange-600' : 'bg-white text-gray-700' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <p class="text-gray-600">Produk tidak ditemukan.</p>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($products as $product)
                @php $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first(); @endphp
                <div class="bg-white rounded-lg border overflow-hidden flex flex-col">
                    @if ($image)
                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $product->name }}"
                             class="h-40 w-full object-cover">
                    @else
                        <div class="h-40 bg-gray-200 flex items-center justify-center text-gray-500 text-sm">
                            Belum ada foto
                        </div>
                    @endif

                    <div class="p-3 flex-1 flex flex-col">
                        <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                        <h2 class="font-semibold text-sm mt-1">
                        <a href="{{ route('products.show', $product) }}" class="hover:text-orange-600">{{ $product->name }}</a>
                        </h2>
                        <p class="text-orange-600 font-bold mt-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Stok Habis' }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
</x-shop-layout>