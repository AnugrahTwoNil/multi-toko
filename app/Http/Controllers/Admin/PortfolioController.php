<?php

namespace App\Http\Controllers\Admin;

class PortfolioController extends CrudController
{
    protected string $model = \App\Models\Portfolio::class;
    protected string $name = 'portfolios';

    protected function fields(): array
    {
        return [
            'title' => ['Judul', 'text', 'required|max:255'],
            'description' => ['Deskripsi', 'textarea', 'nullable'],
            'client_name' => ['Klien', 'text', 'nullable|max:255'],
            'link' => ['Tautan', 'url', 'nullable|url:http,https'],
            'image_path' => ['Gambar', 'image', 'nullable|image|max:4096'],
        ];
    }
}
