@extends('layouts.public')
@section('title', 'Portfolio')
@section('content')
<div class="rounded-xl bg-emerald-100 border border-emerald-200 p-8 mb-8"><h1 class="text-2xl font-semibold">Portfolio</h1><p class="mt-1">Proyek yang sudah kami kerjakan.</p></div>
<div class="grid gap-6 sm:grid-cols-2">
    @forelse ($portfolios as $work)
        <article class="bg-white rounded-xl border border-emerald-100 shadow-sm overflow-hidden">
            @if ($work->image_path) <img src="{{ Storage::url($work->image_path) }}" alt="" class="w-full aspect-video object-cover"> @endif
            <div class="p-5">
                <h2 class="text-lg font-semibold">{{ $work->title }}</h2>
                <p class="text-sm text-gray-600">{{ $work->client_name }}</p>
                <p class="my-2">{{ $work->description }}</p>
                @if ($work->link) <a href="{{ $work->link }}" target="_blank" rel="noopener" class="inline-block bg-emerald-200 px-5 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Kunjungi situs</a> @endif
            </div>
        </article>
    @empty
        <p>Belum ada portfolio.</p>
    @endforelse
</div>
<div class="mt-8">{{ $portfolios->links() }}</div>
@if ($clients->isNotEmpty())
    <div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-6 mt-8">
        <h2 class="text-lg font-semibold mb-4">Klien kami</h2>
        <div class="flex flex-wrap gap-8 items-center">
            @foreach ($clients as $client)
                @if ($client->logo_path) <img src="{{ Storage::url($client->logo_path) }}" alt="{{ $client->name }}" class="h-12"> @else <span>{{ $client->name }}</span> @endif
            @endforeach
        </div>
    </div>
@endif
@endsection
