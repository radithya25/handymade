<x-admin-layout title="Tambah Produk | HandyMade Admin">
    <h1 class="text-2xl font-bold mb-6">Tambah Produk</h1>

    <form method="POST" action="{{ route('admin.products.store') }}" class="max-w-3xl bg-white border rounded-lg p-6">
        @csrf
        @include('admin.products._form', ['product' => null])
    </form>
</x-admin-layout>