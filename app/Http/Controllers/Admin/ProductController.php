<?php

namespace App\Http\Controllers\Admin;

class ProductController extends CrudController
{
    protected string $model = \App\Models\Product::class;
    protected string $name = 'products';

    protected function fields(): array
    {
        return [
            'title' => ['Judul', 'text', 'required|max:255'],
            'description' => ['Deskripsi', 'textarea', 'required'],
            'price' => ['Harga (rupiah)', 'number', 'required|integer|min:1000'],
            'cover_image' => ['Sampul', 'image', 'nullable|image|max:4096'],
            'is_active' => ['Tampilkan di toko', 'checkbox', 'boolean'],
            'uploads' => ['Tambah file produk', 'multi', 'nullable|array', 'file|max:51200'],
        ];
    }

    protected function after(\Illuminate\Http\Request $request, \Illuminate\Database\Eloquent\Model $item): void
    {
        foreach ($request->file('uploads', []) as $file) {
            $item->files()->create([
                'file_path' => $file->store('products/files', 'local'),
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    protected function attachments(\Illuminate\Database\Eloquent\Model $item): array
    {
        return $item->files->map(fn ($f) => [$f->file_name, route('admin.products.files.destroy', $f)])->all();
    }

    public function destroy(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        if ($product->orders()->exists()) {
            return back()->with('error', 'Produk sudah punya pesanan. Nonaktifkan saja.');
        }
        $paths = $product->files->pluck('file_path')->all();
        $response = parent::destroy($id);
        \Illuminate\Support\Facades\Storage::disk('local')->delete($paths);

        return $response;
    }

    public function destroyFile(\App\Models\ProductFile $file)
    {
        if ($file->downloadTokens()->exists()) {
            return back()->with('error', 'File sudah dibeli, tidak bisa dihapus.');
        }
        \Illuminate\Support\Facades\Storage::disk('local')->delete($file->file_path);
        $file->delete();

        return back()->with('success', 'File dihapus.');
    }
}
