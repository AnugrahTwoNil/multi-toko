<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_code', 'user_id', 'buyer_name', 'buyer_email', 'product_id', 'amount', 'status', 'payment_type', 'midtrans_transaction_id', 'paid_at'];
    protected $casts = ['amount' => 'integer', 'paid_at' => 'datetime'];
    public function product() { return $this->belongsTo(Product::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function downloadTokens() { return $this->hasMany(DownloadToken::class); }
}
