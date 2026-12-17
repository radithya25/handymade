<x-admin-layout title="Edit Kategori | HandyMade Admin">
    <h1 class="text-2xl font-bold mb-6">Edit Kategori</h1>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}"
          class="max-w-md bg-white border rounded-lg p-6 space-y-4">
        @csrf
        @method('PUT')
        @include('admin.categories._form', ['category' => $category])
    </form>
</x-admin-layout>