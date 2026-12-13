@extends('layouts.public')
@section('title', 'Pesanan Saya')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Pesanan Saya</h1></div>
@forelse ($orders as $order)
<div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-4 mb-3"><p class="font-semibold">#{{ $order->id }} {{ $order->store->name }}</p><p class="inline-block bg-emerald-100 rounded px-2 my-2">{{ $order->status }}</p>
@foreach ($order->items as $item) <p>{{ $item->title }} x {{ $item->qty }}</p> @endforeach
<p class="font-semibold">Rp{{ number_format($order->total, 0, ',', '.') }}</p></div>
@empty <p>Belum ada pesanan.</p> @endforelse
<script>setTimeout(() => location.reload(), 10000)</script>
@endsection
