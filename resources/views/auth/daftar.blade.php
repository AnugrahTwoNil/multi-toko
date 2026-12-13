@extends('layouts.public')
@section('title', $seller ? 'Daftar Toko' : 'Daftar')
@section('content')
<form method="POST" action="{{ route($seller ? 'daftar.toko.store' : 'daftar.store') }}" class="bg-white rounded-xl border border-emerald-100 shadow-sm max-w-md mx-auto p-6 space-y-4">@csrf
<h1 class="text-2xl font-semibold">{{ $seller ? 'Daftar Toko' : 'Daftar Pembeli' }}</h1>
@foreach (['name' => ['Nama', 'text'], 'email' => ['Email', 'email'], 'password' => ['Password (min. 8)', 'password'], 'password_confirmation' => ['Ulangi password', 'password']] + ($seller ? ['store_name' => ['Nama toko', 'text'], 'description' => ['Deskripsi toko', 'text']] : []) as $key => [$label, $type])
<label class="block">{{ $label }}<input type="{{ $type }}" name="{{ $key }}" value="{{ $type === 'password' ? '' : old($key) }}" @required($key !== 'description') class="mt-1 w-full rounded-lg border-gray-300"></label>
@endforeach
<button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300 w-full">Daftar</button></form>
@endsection
