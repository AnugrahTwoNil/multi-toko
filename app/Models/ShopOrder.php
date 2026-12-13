<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopOrder extends Model
{
    protected $guarded = [];
    public const NEXT = ['menunggu konfirmasi' => 'diproses', 'diproses' => 'dikirim', 'dikirim' => 'selesai'];
    public function store() { return $this->belongsTo(Store::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(ShopItem::class); }
}
