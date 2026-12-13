<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFile extends Model
{
    protected $fillable = ['product_id', 'file_path', 'file_name', 'file_size'];
    public function product() { return $this->belongsTo(Product::class); }
    public function downloadTokens() { return $this->hasMany(DownloadToken::class); }
}
