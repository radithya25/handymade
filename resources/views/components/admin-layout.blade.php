@props(['title' => 'Admin | HandyMade'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 antialiased">
    @php
        $menu = [
            ['admin.dashboard', 'Dashboard'],
            ['admin.products.index', 'Produk'],
            ['admin.categories.index', 'Kategori'],
            ['admin.orders.index', 'Pesanan'],
        ];
    @endphp

    <div class="min-h-screen md:flex">
        <aside class="md:w-56 bg-gray-900 text-gray-100 md:min-h-screen p-4 flex flex-wrap items-center gap-3 md:block">
            <a href="{{ route('admin.dashboard') }}" class="block text-lg font-bold md:mb-6">
                Handy<span class="text-orange-500">Made</span>
                <span class="text-xs font-normal text-gray-400">Admin</span>
            </a>

            <nav class="flex flex-wrap gap-2 md:block md:space-y-1 text-sm">
                @foreach ($menu as [$routeName, $label])
                    @if (Route::has($routeName))
                        <a href="{{ route($routeName) }}"
                           class="block rounded px-3 py-2 {{ request()->routeIs(\Illuminate\Support\Str::beforeLast($routeName, '.') . '.*') ? 'bg-orange-600 text-white' : 'hover:bg-gray-800' }}">
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="ml-auto flex gap-3 text-sm md:ml-0 md:mt-8 md:block md:space-y-2">
                <a href="{{ route('products.index') }}" class="block text-gray-300 hover:text-white">Lihat toko</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-300 hover:text-white">Keluar</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 border border-green-200 px-4 py-2 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-2 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>