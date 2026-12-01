<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private function mine(Request $r) { return $r->user()->store; }

    private function own(Request $r, Product $p): Product
    {
        abort_unless($p->store_id === $this->mine($r)->id, 403);
        return $p;
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150', 'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:5000', 'price' => 'required|integer|min:100',
            'stock' => 'required|integer|min:0', 'is_active' => 'nullable|boolean',
            'flavors' => 'nullable|array|max:10', 'flavors.*' => 'nullable|string|max:50',
            'images' => 'nullable|array|max:6', 'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(Request $r)
    {
        return view('seller.products.index', ['products' => $this->mine($r)->products()->with('category', 'images')->latest()->paginate(10)]);
    }

    public function create(Request $r)
    {
        abort_unless($this->mine($r)->status === 'approved', 403, 'Toko belum disetujui admin.');
        return view('seller.products.form', ['product' => new Product, 'categories' => Category::all()]);
    }

    public function store(Request $r)
    {
        $store = $this->mine($r);
        abort_unless($store->status === 'approved', 403, 'Toko belum disetujui admin.');
        $d = $r->validate($this->rules());
        $p = $store->products()->create([
            'category_id' => $d['category_id'], 'name' => $d['name'], 'slug' => Str::slug($d['name']) . '-' . Str::lower(Str::random(5)),
            'description' => $d['description'] ?? null, 'flavors' => $this->cleanFlavors($d['flavors'] ?? []),
            'price' => $d['price'], 'stock' => $d['stock'], 'is_active' => $r->boolean('is_active', true),
        ]);
        $this->saveImages($r, $p);
        return redirect()->route('seller.products.index')->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Request $r, Product $product)
    {
        return view('seller.products.form', ['product' => $this->own($r, $product)->load('images'), 'categories' => Category::all()]);
    }

    public function update(Request $r, Product $product)
    {
        $this->own($r, $product);
        $d = $r->validate($this->rules());
        $product->update(['category_id' => $d['category_id'], 'name' => $d['name'], 'description' => $d['description'] ?? null,
            'flavors' => $this->cleanFlavors($d['flavors'] ?? []),
            'price' => $d['price'], 'stock' => $d['stock'], 'is_active' => $r->boolean('is_active')]);
        $this->saveImages($r, $product);
        return redirect()->route('seller.products.index')->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Request $r, Product $product)
    {
        $this->own($r, $product);
        foreach ($product->images as $img) Storage::disk('public')->delete($img->path);
        $product->delete();
        return back()->with('ok', 'Produk dihapus.');
    }

    private function cleanFlavors(array $flavors): array
    {
        return collect($flavors)
            ->flatMap(fn ($f) => preg_split('/[,\\n]+/', (string) $f) ?: [])
            ->map(fn ($f) => trim($f))
            ->filter()
            ->unique(fn ($f) => mb_strtolower($f))
            ->take(10)
            ->values()
            ->all();
    }

    private function saveImages(Request $r, Product $p): void
    {
        foreach ($r->file('images', []) as $i => $file) {
            ProductImage::create(['product_id' => $p->id, 'path' => $file->store('products', 'public'), 'sort' => $i]);
        }
    }
}
