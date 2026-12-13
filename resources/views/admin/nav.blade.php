<nav class="flex flex-wrap gap-4 underline">
    @foreach (['posts' => 'Blog', 'portfolios' => 'Portfolio', 'galleries' => 'Galeri', 'clients' => 'Klien', 'products' => 'Produk'] as $key => $label)
        <a href="{{ route("admin.$key.index") }}">{{ $label }}</a>
    @endforeach
</nav>
@if (session('success')) <p class="text-green-600">{{ session('success') }}</p> @endif
@if (session('error')) <p class="text-red-600">{{ session('error') }}</p> @endif
