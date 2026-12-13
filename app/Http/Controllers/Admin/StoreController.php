<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index() { return view('admin.stores', ['stores' => Store::with('user')->latest()->get()]); }

    public function update(Request $request, Store $store)
    {
        $store->forceFill($request->validate(['status' => 'required|in:approved,rejected']))->save();

        return back()->with('success', 'Status toko diperbarui.');
    }
}
