<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-600 mb-1">Nama produk</label>
        <input type="text" name="name" value="{{ old('name', $product?->name) }}"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm text-gray-600 mb-1">Kategori</label>
        <select name="category_id" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-600 mb-1">Harga (Rp)</label>
        <input type="number" name="price" min="1" value="{{ old('price', $product?->price) }}"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm text-gray-600 mb-1">Berat (gram, 1 kg = 1000)</label>
        <input type="number" name="weight_gram" min="1" value="{{ old('weight_gram', $product?->weight_gram) }}"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm text-gray-600 mb-1">Stok</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', $product?->stock ?? 0) }}"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm text-gray-600 mb-1">Deskripsi / spesifikasi</label>
        <textarea name="description" rows="5"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">{{ old('description', $product?->description) }}</textarea>
    </div>

    <div class="md:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))>
            Tampilkan di toko (aktif)
        </label>
    </div>
</div>

<div class="flex gap-3 mt-6">
    <button type="submit"
            class="rounded-md bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700">
        Simpan
    </button>
    <a href="{{ route('admin.products.index') }}" class="rounded-md border px-5 py-2 text-sm hover:bg-gray-50">
        Batal
    </a>
</div>