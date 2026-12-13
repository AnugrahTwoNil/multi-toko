@extends('layouts.admin')
@section('title', 'Pesanan Masuk')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Pesanan masuk</h1></div>
@forelse ($orders as $order)
<div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-4 mb-3">
<p class="font-semibold">#{{ $order->id }} {{ $order->user->name }} ({{ $order->status }})</p><p class="text-sm mb-2">{{ $order->address }}</p>
@foreach ($order->items as $item) <p>{{ $item->title }} x {{ $item->qty }}</p> @endforeach
<p class="font-semibold">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
@if ($next = \App\Models\ShopOrder::NEXT[$order->status] ?? null)
<form method="POST" action="{{ route('seller.advance', $order->id) }}" class="mt-2">@csrf<button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Ubah ke {{ $next }}</button></form>
@endif
</div>
@empty <p>Belum ada pesanan.</p> @endforelse
@endsection
