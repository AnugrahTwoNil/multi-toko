<?php

namespace App\Http\Controllers\Admin;

class ClientController extends CrudController
{
    protected string $model = \App\Models\Client::class;
    protected string $name = 'clients';

    protected function fields(): array
    {
        return [
            'name' => ['Nama', 'text', 'required|max:255'],
            'url' => ['Situs', 'url', 'nullable|url:http,https'],
            'logo_path' => ['Logo', 'image', 'nullable|image|max:2048'],
        ];
    }
}
