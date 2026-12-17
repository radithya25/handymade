<div>
    <label class="block text-sm text-gray-600 mb-1">Nama kategori</label>
    <input type="text" name="name" value="{{ old('name', $category?->name) }}"
           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
</div>

<div class="flex gap-3">
    <button type="submit"
            class="rounded-md bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700">
        Simpan
    </button>
    <a href="{{ route('admin.categories.index') }}" class="rounded-md border px-5 py-2 text-sm hover:bg-gray-50">
        Batal
    </a>
</div>