<x-admin-layout title="Kategori | HandyMade Admin">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Kategori</h1>
        <a href="{{ route('admin.categories.create') }}"
           class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">
            Tambah Kategori
        </a>
    </div>

    <div class="bg-white border rounded-lg overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Slug</th>
                    <th class="px-4 py-2">Jumlah produk</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-t">
                        <td class="px-4 py-2 font-semibold">{{ $category->name }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $category->slug }}</td>
                        <td class="px-4 py-2">{{ $category->products_count }}</td>
                        <td class="px-4 py-2">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="text-orange-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>