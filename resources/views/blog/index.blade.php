@extends('layouts.public')
@section('title', 'Blog')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-8 mb-8"><h1 class="text-2xl font-semibold">Blog</h1><p class="mt-1">Artikel dan kabar dari tim kami.</p></div>
<div class="grid gap-6 sm:grid-cols-2">
    @forelse ($posts as $post)
        <a href="{{ route('blog.show', $post->slug) }}" class="bg-white rounded-xl border border-emerald-100 shadow-sm p-6 hover:border-emerald-300">
            <h2 class="text-lg font-semibold">{{ $post->title }}</h2><p class="mt-2 text-gray-700">{{ $post->excerpt }}</p>
        </a>
    @empty
        <p>Belum ada artikel.</p>
    @endforelse
</div>
<div class="mt-8">{{ $posts->links() }}</div>
@endsection
