<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function items()
    {
        $cart = session('cart', []);

        return Product::available()->with('store')->findMany(array_keys($cart))
            ->each(fn ($p) => $p->qty = $cart[$p->id]);
    }

    public function index() { return view('cart.index', ['items' => $this->items()]); }
    public function checkout() { return view('cart.checkout', ['items' => $this->items()]); }

    public function update(Request $request, int $id)
    {
        $qty = $request->validate(['qty' => 'required|integer|min:0|max:99'])['qty'];
        $cart = session('cart', []);
        if ($qty == 0) {
            unset($cart[$id]);
        } else {
            Product::available()->findOrFail($id);
            $cart[$id] = (int) $qty;
        }
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function place(Request $request)
    {
        $data = $request->validate(['address' => 'required|max:500']);
        $items = $this->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        DB::transaction(function () use ($items, $data, $request) {
            foreach ($items->groupBy('store_id') as $storeId => $group) {
                $order = ShopOrder::create($data + [
                    'user_id' => $request->user()->id, 'store_id' => $storeId,
                    'total' => $group->sum(fn ($p) => $p->price * $p->qty),
                ]);
                foreach ($group as $p) {
                    $order->items()->create(['product_id' => $p->id, 'title' => $p->title, 'price' => $p->price, 'qty' => $p->qty]);
                }
            }
        });
        session()->forget('cart');

        return redirect()->route('orders.mine');
    }

    public function mine(Request $request)
    {
        return view('cart.orders', ['orders' => ShopOrder::with('store', 'items')->where('user_id', $request->user()->id)->latest()->get()]);
    }
}
