@extends('layouts.admin')
@section('title', 'Profil')
@section('content')
    <div class="rounded-xl bg-emerald-100 border border-emerald-200 p-6 mb-8">
        <h1 class="text-2xl font-semibold">Profil</h1>
    </div>
    <div class="space-y-6">
        @foreach (['update-profile-information-form', 'update-password-form', 'delete-user-form'] as $partial)
            <div class="bg-white rounded-xl border border-emerald-100 shadow-sm p-6">
                @include("profile.partials.$partial")
            </div>
        @endforeach
    </div>
@endsection
