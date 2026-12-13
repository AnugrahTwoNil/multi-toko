<?php

namespace App\Http\Controllers;

use App\Models\Product;

class MarketplaceController extends Controller
{
    public function index()
    {
        return view('marketplace.index', ['products' => Product::available()->with('store')->latest()->paginate(12)]);
    }

    public function show(string $slug)
    {
        return view('marketplace.show', ['product' => Product::available()->where('slug', $slug)->firstOrFail()]);
    }
}
