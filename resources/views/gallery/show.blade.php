@extends('layouts.public')
@section('title', $gallery->title)
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-8 mb-8"><h1 class="text-2xl font-semibold">{{ $gallery->title }}</h1><p class="mt-1">{{ $gallery->description }}</p></div>
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ($gallery->images as $image)
        <figure class="bg-white rounded-xl border border-emerald-100 shadow-sm overflow-hidden">
            <img src="{{ Storage::url($image->image_path) }}" alt="{{ $image->caption ?? $gallery->title }}" class="w-full">
            @if ($image->caption) <figcaption class="p-3">{{ $image->caption }}</figcaption> @endif
        </figure>
    @endforeach
</div>
@endsection
