@extends('layouts.public')
@section('title', 'Checkout')
@section('content')
<form method="POST" action="{{ route('orders.store') }}" class="bg-white rounded-xl border border-emerald-100 shadow-sm max-w-md mx-auto p-6 space-y-4">
    @csrf
    <h1 class="text-2xl font-semibold">{{ $product->title }}</h1>
    <p class="rounded-lg bg-emerald-100 p-3">Total: Rp{{ number_format($product->price, 0, ',', '.') }}</p>
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    @foreach (['buyer_name' => ['Nama', 'text'], 'buyer_email' => ['Email', 'email']] as $field => [$label, $type])
        <label class="block text-sm font-medium">{{ $label }}
            <input name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" required class="mt-1 w-full rounded-lg border-gray-300">
        </label>
        @error($field) <p class="text-red-600">{{ $message }}</p> @enderror
    @endforeach
    <button class="inline-block bg-emerald-200 px-5 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300 w-full">Lanjut ke pembayaran</button>
</form>
@endsection
