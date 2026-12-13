@extends('layouts.public')
@section('title', 'Marketplace')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-8 mb-8"><h1 class="text-2xl font-semibold">Produk digital</h1><p class="mt-1">Template, plugin, dan aset digital.</p></div>
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($products as $product)
        <a href="{{ route('marketplace.show', $product->slug) }}" class="bg-white rounded-xl border border-emerald-100 shadow-sm overflow-hidden hover:border-emerald-300">
            @if ($product->cover_image) <img src="{{ Storage::url($product->cover_image) }}" alt="" class="w-full aspect-video object-cover"> @else <div class="aspect-video bg-emerald-100"></div> @endif
            <div class="p-4"><h2 class="font-semibold">{{ $product->title }}</h2><p>Rp{{ number_format($product->price, 0, ',', '.') }}</p></div>
        </a>
    @empty
        <p>Belum ada produk.</p>
    @endforelse
</div>
<div class="mt-8">{{ $products->links() }}</div>
@endsection
