<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'price', 'cover_image', 'is_active'];
    protected $casts = ['price' => 'integer', 'is_active' => 'boolean'];
    public function store() { return $this->belongsTo(Store::class); }
    public function files() { return $this->hasMany(ProductFile::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function scopeAvailable($query) { return $query->where('is_active', true)->whereRelation('store', 'status', 'approved'); }
}
