<x-admin-layout title="Edit Produk | HandyMade Admin">
    <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

    <form method="POST" action="{{ route('admin.products.update', $product) }}"
          class="max-w-3xl bg-white border rounded-lg p-6">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['product' => $product])
    </form>
        <section class="max-w-3xl mt-6 bg-white border rounded-lg p-6">
        <h2 class="font-semibold mb-4">Foto produk</h2>

        @if ($product->images->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
                @foreach ($product->images as $image)
                    <div class="border rounded-lg overflow-hidden text-sm">
                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $product->name }}"
                             class="h-32 w-full object-cover">
                        <div class="p-2 space-y-1">
                            @if ($image->is_primary)
                                <span class="inline-block rounded bg-orange-100 text-orange-700 text-xs px-2 py-0.5">
                                    Foto utama
                                </span>
                            @else
                                <form method="POST" action="{{ route('admin.products.images.primary', $image) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-orange-600 hover:underline">Jadikan utama</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.products.images.destroy', $image) }}"
                                  onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500 mb-4">Belum ada foto.</p>
        @endif

        <form method="POST" action="{{ route('admin.products.images.store', $product) }}"
              enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
            @csrf
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="text-sm">
            <button type="submit"
                    class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">
                Unggah
            </button>
        </form>
        <p class="mt-2 text-xs text-gray-500">
            Format jpg, png, atau webp, maksimal 2 MB per foto, sampai 8 foto per produk.
        </p>
    </section>
</x-admin-layout>