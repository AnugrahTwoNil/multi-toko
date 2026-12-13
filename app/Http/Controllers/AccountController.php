<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function create(Request $request)
    {
        return view('auth.daftar', ['seller' => $request->routeIs('daftar.toko')]);
    }

    public function store(Request $request)
    {
        $seller = $request->routeIs('daftar.toko.store');
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ] + ($seller ? ['store_name' => 'required|max:100', 'description' => 'nullable|max:1000'] : []));

        $user = DB::transaction(function () use ($data, $seller) {
            $user = new User;
            $user->forceFill(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password'], 'role' => $seller ? 'seller' : 'buyer'])->save();
            if ($seller) {
                $user->store()->create(['name' => $data['store_name'], 'description' => $data['description'] ?? null]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
