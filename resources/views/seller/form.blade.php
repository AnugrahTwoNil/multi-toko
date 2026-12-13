@extends('layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Data produk</h1></div>
<form method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-emerald-100 shadow-sm p-6 space-y-4" action="{{ $product ? route('seller.update', $product->id) : route('seller.store') }}">
@csrf
<label class="block">Judul<input name="title" value="{{ old('title', $product?->title) }}" required class="mt-1 w-full rounded-lg border-gray-300"></label>
<label class="block">Deskripsi<textarea name="description" rows="4" required class="mt-1 w-full rounded-lg border-gray-300">{{ old('description', $product?->description) }}</textarea></label>
<label class="block">Harga (rupiah)<input type="number" name="price" value="{{ old('price', $product?->price) }}" required class="mt-1 w-full rounded-lg border-gray-300"></label>
<label class="block">Foto<input type="file" name="cover_image" accept="image/*" class="block mt-1"></label>
<label class="block"><input type="checkbox" name="is_active" value="1" @checked($product?->is_active ?? true)> Tampilkan di toko</label>
<button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Simpan</button>
</form>
@endsection
