@extends('layouts.public')
@section('title', 'Checkout')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Checkout</h1></div>
<form method="POST" action="{{ route('checkout.place') }}" class="bg-white rounded-xl border border-emerald-100 shadow-sm p-6 space-y-4">@csrf
@foreach ($items->groupBy('store_id') as $group)
<div><p class="font-semibold">{{ $group->first()->store->name }}</p>@foreach ($group as $p) <p>{{ $p->title }} x {{ $p->qty }}</p> @endforeach</div>
@endforeach
<p class="font-semibold">Total: Rp{{ number_format($items->sum(fn ($p) => $p->price * $p->qty), 0, ',', '.') }}</p>
<label class="block">Alamat pengiriman<textarea name="address" required class="mt-1 w-full rounded-lg border-gray-300">{{ old('address') }}</textarea></label>
<button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Buat pesanan</button></form>
@endsection
