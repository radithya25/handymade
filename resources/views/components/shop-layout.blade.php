@props(['title' => 'HandyMade'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('products.index') }}" class="text-xl font-bold">
                Handy<span class="text-orange-600">Made</span>
            </a>

            <form method="GET" action="{{ route('products.index') }}" class="flex-1 max-w-md">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="search" name="q" value="{{ request('q') }}"
                       placeholder="Cari produk..."
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </form>

            <nav class="flex items-center gap-4 text-sm">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="font-semibold text-orange-600">Admin</a>
                    @endif
                    <a href="{{ route('cart.index') }}" class="hover:text-orange-600">
                        Keranjang ({{ auth()->user()->carts()->count() }})
                    </a>
                    <a href="{{ route('orders.index') }}" class="hover:text-orange-600">Pesanan</a>
                    <a href="{{ route('addresses.index') }}" class="hover:text-orange-600">Alamat</a>
                    <a href="{{ route('dashboard') }}" class="hover:text-orange-600">Akun</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:text-orange-600">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-orange-600">Masuk</a>
                    <a href="{{ route('register') }}" class="hover:text-orange-600">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if (session('status'))
            <div class="mb-4 rounded-md bg-green-50 border border-green-200 px-4 py-2 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>