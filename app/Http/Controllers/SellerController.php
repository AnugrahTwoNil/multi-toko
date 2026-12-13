<?php

namespace App\Http\Controllers;

use App\Models\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    private function shop()
    {
        $store = auth()->user()->store;
        abort_unless($store?->status === 'approved', 403, 'Toko Anda belum disetujui.');

        return $store;
    }

    public function index() { return view('seller.products', ['products' => $this->shop()->products()->latest()->get()]); }
    public function create() { $this->shop(); return view('seller.form', ['product' => null]); }
    public function edit(int $id) { return view('seller.form', ['product' => $this->shop()->products()->findOrFail($id)]); }

    public function save(Request $request, ?int $id = null)
    {
        $product = $id ? $this->shop()->products()->findOrFail($id) : $this->shop()->products()->make();
        $data = $request->validate([
            'title' => 'required|max:255', 'description' => 'required', 'price' => 'required|integer|min:1000|max:1000000000',
            'cover_image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('products/covers', 'public');
        } else {
            unset($data['cover_image']);
        }
        $product->fill($data + ['is_active' => $request->boolean('is_active')]);
        $product->slug ??= Str::slug($data['title']).'-'.Str::lower(Str::random(6));
        $product->save();

        return redirect()->route('seller.products')->with('success', 'Produk disimpan.');
    }

    public function destroy(int $id)
    {
        $this->shop()->products()->findOrFail($id)->delete();

        return back()->with('success', 'Produk dihapus.');
    }

    public function orders()
    {
        return view('seller.orders', ['orders' => $this->shop()->orders()->with('user', 'items')->latest()->get()]);
    }

    public function advance(int $id)
    {
        $order = $this->shop()->orders()->findOrFail($id);
        if ($next = ShopOrder::NEXT[$order->status] ?? null) {
            $order->update(['status' => $next]);
        }

        return back()->with('success', 'Status diperbarui.');
    }
}
