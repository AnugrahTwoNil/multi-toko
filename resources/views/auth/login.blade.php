@extends('layouts.public')
@section('title', 'Masuk')
@section('content')
@if (session('error')) <script>alert(@js(session('error')))</script> @endif
<form method="POST" action="{{ route('login') }}" class="bg-white rounded-xl border border-emerald-100 shadow-sm max-w-sm mx-auto p-6 space-y-4">@csrf
<h1 class="text-2xl font-semibold">Masuk</h1>
<label class="block">Email<input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border-gray-300"></label>
<label class="block">Password<input type="password" name="password" required class="mt-1 w-full rounded-lg border-gray-300"></label>
<button class="bg-emerald-200 px-4 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300 w-full">Masuk</button>
<p class="text-sm"><a class="underline" href="{{ route('daftar') }}">Daftar pembeli</a> atau <a class="underline" href="{{ route('daftar.toko') }}">daftar toko</a></p></form>
@endsection
