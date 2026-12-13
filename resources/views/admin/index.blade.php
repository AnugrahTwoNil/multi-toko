@extends('layouts.admin')
@php($label = ['posts' => 'Blog', 'portfolios' => 'Portfolio', 'galleries' => 'Galeri', 'clients' => 'Klien', 'products' => 'Produk'][$name])
@section('title', $label)
@section('content')
    <div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-8 flex flex-wrap justify-between items-center gap-4">
        <h1 class="text-2xl font-semibold">{{ $label }}</h1>
        <a href="{{ route("admin.$name.create") }}" class="bg-white px-5 py-2 rounded-lg font-medium text-sm hover:bg-emerald-50">
            <i class="fa-solid fa-plus mr-1"></i> Tambah
        </a>
    </div>
    <div class="bg-white rounded-xl border border-emerald-100 shadow-sm divide-y divide-emerald-100">
        @forelse ($items as $item)
            <div class="flex justify-between items-center gap-4 p-4">
                <span class="font-medium">{{ $item->title ?? $item->name }}</span>
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route("admin.$name.edit", $item->id) }}" class="bg-emerald-200 px-4 py-1.5 rounded-lg text-sm">Edit</a>
                    <form method="POST" action="{{ route("admin.$name.destroy", $item->id) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="bg-red-100 text-red-700 px-4 py-1.5 rounded-lg text-sm">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-6">Belum ada data.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $items->links() }}</div>
@endsection
