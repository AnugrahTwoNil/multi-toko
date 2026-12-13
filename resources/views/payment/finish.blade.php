@extends('layouts.public')
@section('title', 'Status pesanan')
@section('content')
<div class="bg-white rounded-xl border border-emerald-100 shadow-sm max-w-md mx-auto p-6 text-center space-y-4">
    <h1 class="text-xl font-semibold break-all">Pesanan {{ $order->order_code }}</h1>
    @if ($order->status === 'paid')
        <p class="rounded-lg bg-emerald-100 p-4">Pembayaran diterima. Tautan unduhan dikirim ke email Anda.</p>
    @elseif ($order->status === 'pending')
        <p class="rounded-lg bg-yellow-100 p-4">Menunggu konfirmasi pembayaran.</p>
        <form method="POST" action="{{ route('payment.check', $order->order_code) }}">
            @csrf
            <button class="inline-block bg-emerald-200 px-5 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Cek status</button>
        </form>
    @else
        <p class="rounded-lg bg-red-100 p-4">Pembayaran tidak berhasil. Silakan buat pesanan baru.</p>
    @endif
    <a href="{{ route('marketplace.index') }}" class="block underline text-sm">Kembali ke marketplace</a>
</div>
@endsection
