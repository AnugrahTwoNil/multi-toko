<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image_path'];

    protected static function booted(): void
    {
        static::creating(function (self $g) {
            $g->slug = $g->slug ?: \Illuminate\Support\Str::slug($g->title).'-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
        });
    }

    public function images() { return $this->hasMany(GalleryImage::class)->orderBy('sort_order'); }
    public function getCoverImageAttribute() { return $this->images->first()?->image_path ?? $this->image_path; }
    public function getRouteKeyName() { return 'slug'; }
}
