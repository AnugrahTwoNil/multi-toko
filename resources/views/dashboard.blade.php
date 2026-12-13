@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Halo, {{ auth()->user()->name }}</h1></div>
@if ($store && $store->status !== 'approved')
<p class="rounded-lg bg-yellow-100 p-4 mb-6">Status toko: {{ $store->status === 'pending' ? 'menunggu persetujuan' : 'ditolak' }}.</p>
@endif
<div class="grid sm:grid-cols-3 gap-6">
@foreach (['Total Pendapatan' => $totalPendapatan, 'Total Produk' => $totalProducts, 'Total Order' => $totalOrders] as $label => $value)
<div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-6"><p class="text-sm">{{ $label }}</p><p class="text-3xl font-semibold">{{ number_format($value, 0, ',', '.') }}</p></div>
@endforeach
</div>
@endsection
