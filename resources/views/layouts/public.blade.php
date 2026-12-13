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
<header class="bg-white border-b border-emerald-100"><nav class="max-w-5xl mx-auto p-4 flex flex-wrap gap-2 items-center">
<a href="{{ route('home') }}" class="text-xl font-bold mr-auto">Sekelik Media</a>
@foreach (['marketplace.index' => 'Produk', 'blog.index' => 'Blog', 'portfolio.index' => 'Portfolio', 'gallery.index' => 'Galeri'] as $r => $l) <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-emerald-50 {{ request()->routeIs($r) ? 'bg-emerald-200' : '' }}">{{ $l }}</a> @endforeach
@php($r = 'cart.index') @php($l = 'Keranjang ('.array_sum(session('cart', [])).')') <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-emerald-50 {{ request()->routeIs($r) ? 'bg-emerald-200' : '' }}">{{ $l }}</a>
@auth @php($r = auth()->user()->role === 'buyer' ? 'orders.mine' : 'dashboard') @php($l = auth()->user()->role === 'buyer' ? 'Pesanan Saya' : 'Dashboard') <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-emerald-50 {{ request()->routeIs($r) ? 'bg-emerald-200' : '' }}">{{ $l }}</a> <form method="POST" action="{{ route('logout') }}">@csrf<button class="px-3 py-2 text-sm text-red-600">Keluar</button></form>
@else @php($r = 'login') @php($l = 'Masuk') <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-emerald-50 {{ request()->routeIs($r) ? 'bg-emerald-200' : '' }}">{{ $l }}</a> @php($r = 'daftar.toko') @php($l = 'Daftar Toko') <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-emerald-50 {{ request()->routeIs($r) ? 'bg-emerald-200' : '' }}">{{ $l }}</a><a href="{{ route('daftar') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-emerald-50 {{ request()->routeIs('daftar') ? 'bg-emerald-200' : '' }}">Daftar Pembeli</a> @endauth
</nav></header>
<main class="max-w-5xl mx-auto p-4 py-8">
@foreach (['success' => 'bg-emerald-100', 'error' => 'bg-red-100'] as $k => $c) @if (session($k)) <p class="{{ $c }} rounded-lg p-4 mb-6">{{ session($k) }}</p> @endif @endforeach
@foreach ($errors->all() as $e) <p class="text-red-600 mb-2">{{ $e }}</p> @endforeach
@yield('content')
</main>
</body>
</html>
