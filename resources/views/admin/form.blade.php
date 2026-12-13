@extends('layouts.admin')
@section('title', $item->exists ? 'Edit data' : 'Tambah data')
@section('content')
    <div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-8">
        <h1 class="text-2xl font-semibold">{{ $item->exists ? 'Edit data' : 'Tambah data' }}</h1>
    </div>
    @foreach ($errors->all() as $error) <p class="text-red-600 mb-2">{{ $error }}</p> @endforeach
    <form method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-emerald-100 shadow-sm p-6 space-y-5"
          action="{{ $item->exists ? route("admin.$name.update", $item->id) : route("admin.$name.store") }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        @foreach ($fields as $key => $field)
            @php([$label, $type] = $field)
            @php($value = old($key, $type === 'datetime-local' ? $item->$key?->format('Y-m-d\TH:i') : ($type === 'multi' ? null : $item->$key)))
            <label class="block text-sm font-medium">{{ $label }}
                @if ($type === 'textarea')
                    <textarea name="{{ $key }}" rows="{{ $key === 'content' ? 16 : 4 }}" class="mt-1 block w-full rounded-lg border-gray-300">{{ $value }}</textarea>
                @elseif ($type === 'checkbox')
                    <input type="checkbox" name="{{ $key }}" value="1" class="ml-2 rounded text-emerald-500" @checked($item->exists ? $value : true)>
                @elseif ($type === 'image' || $type === 'multi')
                    <input type="file" name="{{ $type === 'multi' ? $key.'[]' : $key }}" @if ($type === 'multi') multiple @else accept="image/*" @endif class="mt-1 block">
                @else
                    <input type="{{ $type }}" name="{{ $key }}" value="{{ $value }}" class="mt-1 block w-full rounded-lg border-gray-300">
                @endif
            </label>
        @endforeach
        <div class="flex gap-3">
            <button class="bg-emerald-200 px-5 py-2 rounded-lg font-medium text-sm hover:bg-emerald-300">Simpan</button>
            <a href="{{ route("admin.$name.index") }}" class="bg-gray-300 px-5 py-2 rounded-lg font-medium text-sm">Kembali</a>
        </div>
    </form>
    @foreach ($attachments as [$label, $url])
        <form method="POST" action="{{ $url }}" class="flex justify-between gap-4 bg-white rounded-xl border border-emerald-100 p-4 mt-3">
            @csrf @method('DELETE')
            <span class="break-all">{{ $label }}</span><button class="text-red-600">Hapus</button>
        </form>
    @endforeach
@endsection
