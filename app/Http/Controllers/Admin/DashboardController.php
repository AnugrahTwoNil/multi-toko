<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopOrder;
use App\Models\Product;
use App\Models\Store;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'buyer') {
            return redirect()->route('orders.mine');
        }
        $store = $user->role === 'seller' ? $user->store : null;
        $orders = ShopOrder::query()->when($store, fn ($q) => $q->where('store_id', $store->id));

        return view('dashboard', [
            'store' => $store,
            'totalPendapatan' => (clone $orders)->where('status', 'selesai')->sum('total'),
            'totalProducts' => $store ? $store->products()->count() : Product::count(),
            'totalOrders' => $orders->count(),
        ]);
    }
}
