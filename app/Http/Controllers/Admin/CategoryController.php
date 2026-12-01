<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index() { return view('admin.categories', ['categories' => Category::withCount('products')->get()]); }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:80|unique:categories,name']);
        Category::create($d + ['slug' => Str::slug($d['name'])]);
        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) return back()->with('ok', 'Kategori masih dipakai produk.');
        $category->delete();
        return back()->with('ok', 'Kategori dihapus.');
    }
}
