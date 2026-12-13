@extends('layouts.admin')
@section('title', 'Toko')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-6"><h1 class="text-2xl font-semibold">Pendaftaran toko</h1></div>
@forelse ($stores as $store)
<div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-4 mb-3 flex flex-wrap items-center gap-3">
<div class="mr-auto"><p class="font-semibold">{{ $store->name }}</p><p class="text-sm">{{ $store->user->email }}, {{ $store->status }}</p></div>
@foreach (['approved' => 'Setujui', 'rejected' => 'Tolak'] as $status => $label)
<form method="POST" action="{{ route('admin.stores.update', $store) }}">@csrf<input type="hidden" name="status" value="{{ $status }}"><button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">{{ $label }}</button></form>
@endforeach
</div>
@empty <p>Belum ada toko.</p> @endforelse
@endsection
