<?php

namespace App\Http\Controllers;

use App\Models\DownloadToken;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;

class OrderController extends Controller
{
    public function checkout(string $slug)
    {
        $product = Product::where('is_active', true)->where('slug', $slug)->firstOrFail();

        return view('marketplace.checkout', compact('product'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'buyer_name' => 'required|string|max:100',
            'buyer_email' => 'required|email|max:150',
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'email' => 'Format email tidak valid.',
            'max' => 'Isian terlalu panjang.',
        ]);

        $product = Product::where('is_active', true)->findOrFail($data['product_id']);

        // Harga selalu diambil dari database, bukan dari input pembeli.
        $order = Order::create($data + [
            'order_code' => 'SKL-'.Str::upper(Str::random(12)),
            'user_id' => $request->user()?->id,
            'amount' => $product->price,
            'status' => 'pending',
        ]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {
            $snap = Snap::createTransaction([
                'transaction_details' => ['order_id' => $order->order_code, 'gross_amount' => $order->amount],
                'customer_details' => ['first_name' => $order->buyer_name, 'email' => $order->buyer_email],
                'enabled_payments' => ['gopay','other_qris'],
                'callbacks' => ['finish' => route('payment.finish')],
            ]);
        } catch (Throwable $e) {
            report($e);
            $order->update(['status' => 'failed']);

            return back()->withInput()->with('error', 'Pembayaran belum bisa diproses. Silakan coba lagi.');
        }

        return redirect()->away($snap->redirect_url);
    }

    public function downloadLink(string $token)
    {
        $download = DownloadToken::with(['order', 'productFile'])->where('token', $token)->firstOrFail();

        abort_if($download->expires_at->isPast(), 410, 'Tautan unduhan sudah kedaluwarsa.');
        abort_unless($download->order->status === 'paid', 403);

        return Storage::disk('local')->download($download->productFile->file_path, $download->productFile->file_name);
    }
}
