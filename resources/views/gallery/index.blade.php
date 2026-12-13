@extends('layouts.public')
@section('title', 'Galeri')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-8 mb-8"><h1 class="text-2xl font-semibold">Galeri</h1><p class="mt-1">Dokumentasi kegiatan kami.</p></div>
<div class="grid gap-6 sm:grid-cols-3">
    @forelse ($galleries as $gallery)
        <a href="{{ route('gallery.show', $gallery) }}" class="bg-white rounded-xl border border-emerald-100 shadow-sm overflow-hidden hover:border-emerald-300">
            @if ($gallery->cover_image) <img src="{{ Storage::url($gallery->cover_image) }}" alt="" class="w-full aspect-square object-cover"> @endif
            <h2 class="p-4 font-semibold">{{ $gallery->title }}</h2>
        </a>
    @empty
        <p>Belum ada galeri.</p>
    @endforelse
</div>
<div class="mt-8">{{ $galleries->links() }}</div>
@endsection
