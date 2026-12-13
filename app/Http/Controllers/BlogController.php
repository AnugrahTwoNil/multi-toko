<?php

namespace App\Http\Controllers;

use App\Models\Post;

class BlogController extends Controller
{
    private function published()
    {
        return Post::whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function index()
    {
        return view('blog.index', ['posts' => $this->published()->latest('published_at')->paginate(9)]);
    }

    public function show(string $slug)
    {
        return view('blog.show', ['post' => $this->published()->where('slug', $slug)->firstOrFail()]);
    }
}
