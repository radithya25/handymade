<x-admin-layout title="Tambah Kategori | HandyMade Admin">
    <h1 class="text-2xl font-bold mb-6">Tambah Kategori</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}"
          class="max-w-md bg-white border rounded-lg p-6 space-y-4">
        @csrf
        @include('admin.categories._form', ['category' => null])
    </form>
</x-admin-layout>