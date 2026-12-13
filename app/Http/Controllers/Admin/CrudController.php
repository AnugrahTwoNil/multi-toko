<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class CrudController extends Controller
{
    protected string $model;
    protected string $name;

    /** field => [label, type, rules] */
    abstract protected function fields(): array;

    public function index()
    {
        return view('admin.index', ['name' => $this->name, 'items' => $this->model::latest()->paginate(20)]);
    }

    public function create() { return $this->form(new $this->model); }
    public function edit(string $id) { return $this->form($this->model::findOrFail($id)); }
    public function store(Request $request) { return $this->save($request, new $this->model); }
    public function update(Request $request, string $id) { return $this->save($request, $this->model::findOrFail($id)); }

    public function destroy(string $id)
    {
        $item = $this->model::findOrFail($id);
        $images = array_keys(array_filter($this->fields(), fn ($f) => $f[1] === 'image'));
        $paths = array_filter(array_map(fn ($key) => $item->$key, $images));
        $item->delete();
        Storage::disk('public')->delete($paths);

        return back()->with('success', 'Data dihapus.');
    }

    private function form(Model $item)
    {
        return view('admin.form', [
            'name' => $this->name, 'item' => $item, 'fields' => $this->fields(),
            'attachments' => $item->exists ? $this->attachments($item) : [],
        ]);
    }

    private function save(Request $request, Model $item)
    {
        $fields = $this->fields();
        $rules = array_map(fn ($f) => $f[2], $fields);
        foreach ($fields as $key => $f) {
            if ($f[1] === 'multi') {
                $rules["$key.*"] = $f[3];
            }
        }
        $data = $request->validate($rules, ['required' => 'Kolom ini wajib diisi.']);

        foreach ($fields as $key => [, $type]) {
            if ($type === 'checkbox') {
                $data[$key] = $request->boolean($key);
            } elseif ($type === 'multi') {
                unset($data[$key]);
            } elseif ($type === 'image') {
                if ($request->hasFile($key)) {
                    if ($item->$key) {
                        Storage::disk('public')->delete($item->$key);
                    }
                    $data[$key] = $request->file($key)->store($key === 'cover_image' ? 'products/covers' : $this->name, 'public');
                } else {
                    unset($data[$key]);
                }
            }
        }

        if (! $item->exists && in_array('slug', $item->getFillable())) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        }

        $item->fill($this->prepare($data))->save();
        $this->after($request, $item);

        return redirect()->route("admin.{$this->name}.edit", $item->id)->with('success', 'Data disimpan.');
    }

    protected function prepare(array $data): array { return $data; }
    protected function after(Request $request, Model $item): void {}
    protected function attachments(Model $item): array { return []; }
}
