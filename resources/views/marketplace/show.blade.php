@extends('layouts.public')
@section('title', $product->title)
@section('content')
<article class="bg-white rounded-xl border border-emerald-100 shadow-sm max-w-2xl mx-auto p-6">
@if ($product->cover_image) <img src="{{ Storage::url($product->cover_image) }}" alt="" class="w-full rounded-lg mb-4"> @endif
<h1 class="text-2xl font-semibold">{{ $product->title }}</h1><p class="text-sm">{{ $product->store->name }}</p>
<p class="text-3xl font-semibold mt-2">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
<p class="my-4 whitespace-pre-line">{{ $product->description }}</p>
<form method="POST" action="{{ route('cart.update', $product->id) }}">@csrf<input type="hidden" name="qty" value="{{ min(99, (session('cart')[$product->id] ?? 0) + 1) }}"><button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Tambah ke keranjang</button></form>
</article>
@endsection
