<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\VisionSearch;
use App\Services\VisionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PhotoSearchController extends Controller
{
    public function search(Request $r, VisionService $vision)
    {
        $validator = Validator::make($r->all(), [
            'photo' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'keyword' => ['sometimes', 'nullable', 'string', 'max:100'],
        ], [
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 3 MB.',
            'keyword.max' => 'Kata kunci terlalu panjang.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $photo = $r->file('photo');
        $keyword = trim((string) $r->input('keyword', ''));

        if (! $photo && $keyword === '') {
            return back()->with('error', 'Pilih foto atau ketik nama jajanan dulu ya.');
        }

        $analysis = $vision->analyze($photo, $keyword !== '' ? $keyword : null);
        $label = $analysis['detected_label'];
        $terms = $analysis['keywords'];

        if ($keyword !== '' && ! in_array(mb_strtolower($keyword), array_map('mb_strtolower', $terms), true)) {
            array_unshift($terms, mb_strtolower($keyword));
        }

        $q = Product::with(['images', 'store', 'category'])
            ->withAvg(['reviews' => fn ($query) => $query->where('is_visible', true)], 'rating')
            ->where('is_active', true)
            ->whereHas('store', fn ($query) => $query->where('status', 'approved'));

        if ($terms) {
            $q->where(function ($w) use ($terms) {
                foreach ($terms as $term) {
                    $w->orWhere('name', 'like', '%' . $term . '%')
                        ->orWhere('description', 'like', '%' . $term . '%')
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', '%' . $term . '%'));
                }
            });
        }

        $candidates = $q->latest()->take(60)->get();

        $products = $candidates->map(function (Product $product) use ($terms) {
            $name = mb_strtolower($product->name);
            $description = mb_strtolower((string) $product->description);
            $category = mb_strtolower((string) ($product->category->name ?? ''));
            $score = 0;

            foreach ($terms as $term) {
                if ($name === $term) $score += 12;
                elseif (str_contains($name, $term)) $score += 7;
                if (str_contains($category, $term)) $score += 4;
                if (str_contains($description, $term)) $score += 2;
            }

            return ['product' => $product, 'score' => $score];
        })
            ->filter(fn ($item) => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(24)
            ->pluck('product')
            ->values();

        $imagePath = null;
        if ($photo) {
            $imagePath = $photo->store('vision-searches', 'public');
        }

        VisionSearch::create([
            'user_id' => auth()->id(),
            'image_path' => $imagePath ?? '',
            'detected_label' => $label,
            'confidence' => $analysis['confidence'],
            'matched_product_id' => $products->first()?->id,
            'results' => $products->pluck('id')->all(),
            'source' => $photo ? 'upload' : 'keyword',
        ]);

        return view('search-results', [
            'products' => $products,
            'detected' => $label,
            'term' => $label ?: ($keyword !== '' ? $keyword : null),
            'note' => $analysis['note'],
            'photoUrl' => $imagePath ? Storage::disk('public')->url($imagePath) : null,
        ]);
    }
}
