<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'image_path', 'meta_description', 'published_at'];
    protected $casts = ['published_at' => 'datetime'];
}
