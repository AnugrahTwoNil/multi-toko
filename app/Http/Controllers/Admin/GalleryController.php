<?php

namespace App\Http\Controllers\Admin;

class GalleryController extends CrudController
{
    protected string $model = \App\Models\Gallery::class;
    protected string $name = 'galleries';

    protected function fields(): array
    {
        return [
            'title' => ['Judul', 'text', 'required|max:255'],
            'description' => ['Deskripsi', 'textarea', 'nullable'],
            'images' => ['Tambah foto', 'multi', 'nullable|array', 'image|max:4096'],
        ];
    }

    protected function after(\Illuminate\Http\Request $request, \Illuminate\Database\Eloquent\Model $item): void
    {
        $order = (int) $item->images()->max('sort_order');
        foreach ($request->file('images', []) as $file) {
            $item->images()->create(['image_path' => $file->store('galleries', 'public'), 'sort_order' => ++$order]);
        }
    }

    protected function attachments(\Illuminate\Database\Eloquent\Model $item): array
    {
        return $item->images->map(fn ($i) => [basename($i->image_path), route('admin.galleries.images.destroy', $i)])->all();
    }

    public function destroy(string $id)
    {
        $paths = \App\Models\Gallery::findOrFail($id)->images->pluck('image_path')->all();
        $response = parent::destroy($id);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($paths);

        return $response;
    }

    public function destroyImage(\App\Models\GalleryImage $image)
    {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Foto dihapus.');
    }
}
