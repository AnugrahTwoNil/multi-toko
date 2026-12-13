@extends('layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Produk toko</h1></div>
<a href="{{ route('seller.create') }}" class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300 inline-block mb-4">Tambah</a>
@forelse ($products as $product)
<div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-4 mb-3 flex items-center gap-3">
<span class="mr-auto font-medium">{{ $product->title }}</span>
<a href="{{ route('seller.edit', $product->id) }}" class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Edit</a>
<form method="POST" action="{{ route('seller.destroy', $product->id) }}" onsubmit="return confirm('Hapus produk?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
</div>
@empty <p>Belum ada produk.</p> @endforelse
@endsection
