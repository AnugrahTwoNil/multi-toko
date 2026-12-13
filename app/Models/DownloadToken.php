<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadToken extends Model
{
    protected $fillable = ['order_id', 'product_file_id', 'token', 'expires_at'];
    protected $casts = ['expires_at' => 'datetime'];
    public function order() { return $this->belongsTo(Order::class); }
    public function productFile() { return $this->belongsTo(ProductFile::class); }
}
