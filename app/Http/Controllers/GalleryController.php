<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        return view('gallery.index', ['galleries' => Gallery::with('images')->latest()->paginate(12)]);
    }

    public function show(Gallery $gallery)
    {
        return view('gallery.show', compact('gallery'));
    }
}
