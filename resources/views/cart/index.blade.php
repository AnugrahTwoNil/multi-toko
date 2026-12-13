@extends('layouts.public')
@section('title', 'Keranjang')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Keranjang</h1></div>
@forelse ($items as $p)
<div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-4 mb-3 flex flex-wrap items-center gap-3">
<div class="mr-auto"><p class="font-semibold">{{ $p->title }}</p><p class="text-sm">{{ $p->store->name }}, Rp{{ number_format($p->price, 0, ',', '.') }}</p></div>
<form method="POST" action="{{ route('cart.update', $p->id) }}" class="flex gap-2">@csrf<input type="number" name="qty" value="{{ $p->qty }}" min="0" max="99" class="w-20 rounded-lg border-gray-300"><button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Ubah</button></form>
</div>
@empty <p>Keranjang kosong.</p> @endforelse
@if ($items->isNotEmpty())
<p class="my-4 text-sm">Isi jumlah 0 untuk menghapus.</p>
<a href="{{ route('checkout') }}" class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300 inline-block">Checkout</a>
@endif
@endsection
