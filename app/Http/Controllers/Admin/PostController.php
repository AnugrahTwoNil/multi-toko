<?php

namespace App\Http\Controllers\Admin;

class PostController extends CrudController
{
    protected string $model = \App\Models\Post::class;
    protected string $name = 'posts';

    protected function fields(): array
    {
        return [
            'title' => ['Judul', 'text', 'required|max:255'],
            'excerpt' => ['Ringkasan', 'textarea', 'nullable'],
            'content' => ['Isi (HTML)', 'textarea', 'required'],
            'image_path' => ['Gambar', 'image', 'nullable|image|max:4096'],
            'meta_description' => ['Meta description', 'text', 'nullable|max:155'],
            'published_at' => ['Waktu terbit (kosong = draf)', 'datetime-local', 'nullable|date'],
        ];
    }

    protected function prepare(array $data): array
    {
        $html = strip_tags($data['content'], '<h2><h3><p><ul><ol><li><strong><em><br>');
        $data['content'] = preg_replace('/<(\/?)([a-z0-9]+)[^>]*>/i', '<$1$2>', $html);

        return $data;
    }
}
