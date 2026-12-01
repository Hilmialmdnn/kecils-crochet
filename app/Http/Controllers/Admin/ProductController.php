<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|max:150',
            'description' => 'nullable|max:3000',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
            'extra_images' => 'nullable|array|max:5',
            'extra_images.*' => 'image|max:4096',
        ];
    }

    private function saveExtras(Request $r, Product $product): void
    {
        foreach ((array) $r->input('remove_images', []) as $id) {
            $img = $product->images()->find($id);
            if ($img) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }
        foreach ($r->file('extra_images', []) as $file) {
            $product->images()->create(['path' => $file->store('products', 'public')]);
        }
    }

    public function index()
    {
        return view('admin.products.index', ['products' => Product::latest()->paginate(20)]);
    }

    public function create() { return view('admin.products.form'); }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules());
        unset($d['extra_images']);
        $d['slug'] = Str::slug($d['name']) . '-' . Str::lower(Str::random(4));
        $d['is_preorder'] = $r->boolean('is_preorder');
        $d['is_active'] = $r->boolean('is_active');
        if ($r->hasFile('image')) $d['image'] = $r->file('image')->store('products', 'public');
        $product = Product::create($d);
        $this->saveExtras($r, $product);
        return redirect()->route('admin.products.index')->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        $product->load('images');
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $r, Product $product)
    {
        $d = $r->validate($this->rules());
        unset($d['extra_images']);
        $d['is_preorder'] = $r->boolean('is_preorder');
        $d['is_active'] = $r->boolean('is_active');
        if ($r->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $d['image'] = $r->file('image')->store('products', 'public');
        }
        $product->update($d);
        $this->saveExtras($r, $product);
        return redirect()->route('admin.products.index')->with('ok', 'Produk disimpan.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) Storage::disk('public')->delete($product->image);
        foreach ($product->images as $img) Storage::disk('public')->delete($img->path);
        $product->delete();
        return back()->with('ok', 'Produk dihapus.');
    }
}