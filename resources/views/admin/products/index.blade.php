<x-admin-layout title="Produk | HandyMade Admin">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold">Produk</h1>
        <a href="{{ route('admin.products.create') }}"
           class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">
            Tambah Produk
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-4 max-w-sm">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama produk..."
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    </form>

    <div class="bg-white border rounded-lg overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Berat</th>
                    <th class="px-4 py-2">Stok</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t">
                        <td class="px-4 py-2 font-semibold">{{ $product->name }}</td>
                        <td class="px-4 py-2">{{ $product->category->name }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ number_format($product->weight_gram, 0, ',', '.') }} g</td>
                        <td class="px-4 py-2 {{ $product->stock <= 5 ? 'text-red-600 font-semibold' : '' }}">
                            {{ $product->stock }}
                        </td>
                        <td class="px-4 py-2">
                            @if ($product->is_active)
                                <span class="rounded bg-green-100 text-green-700 text-xs px-2 py-0.5">Aktif</span>
                            @else
                                <span class="rounded bg-gray-200 text-gray-600 text-xs px-2 py-0.5">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-orange-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Produk tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</x-admin-layout>