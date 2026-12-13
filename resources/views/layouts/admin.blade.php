<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Sekelik Media</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen" style="font-family:'DM Sans',sans-serif">
<div class="md:flex min-h-screen">
<aside class="md:w-60 shrink-0 bg-white border-r border-emerald-100 p-4 flex flex-wrap md:block gap-1">
<a href="{{ route('home') }}" class="block text-xl font-bold p-3">Sekelik Media</a>
@foreach (['dashboard' => 'Dashboard'] + match (auth()->user()->role) {
    'admin' => ['admin.stores.index' => 'Toko', 'admin.posts.index' => 'Blog', 'admin.portfolios.index' => 'Portfolio', 'admin.galleries.index' => 'Galeri', 'admin.clients.index' => 'Klien'],
    'seller' => ['seller.products' => 'Produk', 'seller.orders' => 'Pesanan Masuk'],
    default => ['orders.mine' => 'Pesanan Saya'],
} + ['profile.edit' => 'Profil'] as $r => $l) <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-emerald-50 {{ request()->routeIs($r) ? 'bg-emerald-200' : '' }}">{{ $l }}</a> @endforeach
<form method="POST" action="{{ route('logout') }}">@csrf<button class="px-3 py-2 text-sm text-red-600">Keluar</button></form>
</aside>
<main class="flex-1 min-w-0 p-6">
@foreach (['success' => 'bg-emerald-100', 'error' => 'bg-red-100'] as $k => $c) @if (session($k)) <p class="{{ $c }} rounded-lg p-4 mb-6">{{ session($k) }}</p> @endif @endforeach
@foreach ($errors->all() as $e) <p class="text-red-600 mb-2">{{ $e }}</p> @endforeach
@yield('content')
</main></div>
</body>
</html>
