@extends('layouts.public')
@section('title', $post->title)
@section('content')
<article class="bg-white rounded-xl border border-emerald-100 shadow-sm max-w-3xl mx-auto p-6 md:p-8">
    <h1 class="text-3xl font-semibold">{{ $post->title }}</h1>
    <p class="mt-2 text-sm text-gray-600">{{ $post->published_at->format('d/m/Y') }}</p>
    @if ($post->image_path) <img src="{{ Storage::url($post->image_path) }}" alt="" class="my-6 w-full rounded-lg"> @endif
    <div class="mt-6 space-y-4 [&_h2]:text-2xl [&_h2]:font-semibold [&_h3]:text-xl [&_h3]:font-semibold [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6">{!! $post->content !!}</div>
</article>
@endsection
