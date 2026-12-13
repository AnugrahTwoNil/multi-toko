<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Transaction;
use Throwable;

class PaymentController extends Controller
{
    public function finish(Request $request)
    {
        $order = Order::where('order_code', (string) $request->query('order_id'))->firstOrFail();

        return view('payment.finish', compact('order'));
    }

    public function check(string $code)
    {
        $order = Order::where('order_code', $code)->firstOrFail();
        $back = redirect()->route('payment.finish', ['order_id' => $order->order_code]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = false; // sandbox

        try {
            $this->apply((array) Transaction::status($order->order_code));
        } catch (Throwable $e) {
            report($e);

            return $back->with('error', 'Status belum bisa dicek. Coba lagi sebentar.');
        }

        return $back;
    }

    public function notification(Request $request)
    {
        $key = (string) config('services.midtrans.server_key');
        $signature = hash('sha512', $request->input('order_id').$request->input('status_code').$request->input('gross_amount').$key);

        abort_unless($key !== '' && hash_equals($signature, (string) $request->input('signature_key')), 403);

        $this->apply($request->all());

        return response()->json(['message' => 'OK']);
    }

    private function apply(array $data): void
    {
        $paidOrder = DB::transaction(function () use ($data) {
            $order = Order::where('order_code', $data['order_id'])->lockForUpdate()->firstOrFail();
            abort_unless((int) $data['gross_amount'] === $order->amount, 422);

            if ($order->status === 'paid') {
                return null;
            }

            $transaction = $data['transaction_status'];
            $status = match (true) {
                $transaction === 'settlement',
                $transaction === 'capture' && ($data['fraud_status'] ?? '') === 'accept' => 'paid',
                $transaction === 'expire' => 'expired',
                in_array($transaction, ['deny', 'cancel', 'failure']) => 'failed',
                default => 'pending',
            };

            $order->update([
                'status' => $status,
                'payment_type' => $data['payment_type'] ?? null,
                'midtrans_transaction_id' => $data['transaction_id'] ?? null,
                'paid_at' => $status === 'paid' ? now() : null,
            ]);

            if ($status !== 'paid') {
                return null;
            }

            foreach ($order->product->files as $file) {
                $order->downloadTokens()->create([
                    'product_file_id' => $file->id,
                    'token' => Str::random(64),
                    'expires_at' => now()->addDays(7),
                ]);
            }

            return $order;
        });

        if ($paidOrder) {
            rescue(fn () => Mail::to($paidOrder->buyer_email)->send(new OrderConfirmationMail($paidOrder)));
        }
    }
}