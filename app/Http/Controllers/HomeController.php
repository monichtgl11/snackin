<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function base()
    {
        return Product::with(['images', 'store', 'category'])
            ->withAvg(['reviews' => fn ($q) => $q->where('is_visible', true)], 'rating')
            ->where('is_active', true)
            ->whereHas('store', fn ($q) => $q->where('status', 'approved'));
    }

    public function index(CatalogFilterRequest $r)
    {
        $v = $r->validated();
        $sort = $v['sort'] ?? 'terlaris';

        $q = $this->base();
        $filtering = collect(['q', 'category', 'min', 'max', 'store', 'sort'])
            ->contains(fn ($key) => $r->filled($key));

        if ($r->filled('q')) $q->where('name', 'like', '%' . $v['q'] . '%');
        if ($r->filled('category')) $q->whereHas('category', fn ($c) => $c->where('slug', $v['category']));
        if ($r->filled('min')) $q->where('price', '>=', (int) $v['min']);
        if ($r->filled('max')) $q->where('price', '<=', (int) $v['max']);
        if ($r->filled('store')) $q->whereHas('store', fn ($s) => $s->where('slug', $v['store']));

        switch ($sort) {
            case 'price_asc':
                $q->orderBy('price')->orderByDesc('id');
                break;
            case 'price_desc':
                $q->orderByDesc('price')->orderByDesc('id');
                break;
            case 'rating':
                $q->orderByDesc('reviews_avg_rating')->orderByDesc('sold_count')->orderByDesc('id');
                break;
            default:
                $q->orderByDesc('sold_count')->orderByDesc('id');
        }

        $activeCategoryCount = fn ($q) => $q->where('is_active', true)
            ->whereHas('store', fn ($s) => $s->where('status', 'approved'));

        $homeCategories = Category::withCount(['products as products_count' => $activeCategoryCount])
            ->orderBy('name')->get();

        // Kategori tampilan tambahan tanpa mengubah skema/data kategori di database.
        $displayCategories = display_categories();
        $showcaseCategories = $homeCategories
            ->reject(fn ($c) => in_array($c->slug, array_column($displayCategories, 'slug'), true))
            ->concat(collect($displayCategories)->map(
                fn ($c) => (object) array_merge($c, ['products_count' => 0])
            ))
            ->values();

        $stats = [
            'stores' => Store::where('status', 'approved')->count(),
            'sellers' => User::where('role', 'seller')->where('is_active', true)->count(),
            'products' => Product::where('is_active', true)->count(),
            'processing' => Order::whereIn('status', ['paid', 'processing', 'shipped'])->count(),
            'sold' => (int) Product::sum('sold_count'),
            'categories' => Category::count(),
        ];

        $heroSlides = [
            [
                'label' => 'Ngemil tanpa ribet',
                'title' => 'Cemilan favorit, tinggal pilih toko.',
                'subtitle' => 'Dari yang gurih sampai manis, semua ada di satu tempat.',
                'cta' => 'Mulai jajan',
                'link' => route('home') . '#produk',
                'image' => asset('hero/cemilan.jpg'),
                'image_alt' => 'Aneka camilan gurih dalam keranjang anyaman di pasar',
                'image_position' => '68% center',
                'icon' => 'cookie',
            ],
            [
                'label' => 'Untuk penjual lokal',
                'title' => 'Etalase kecilmu, jangkauan lebih luas.',
                'subtitle' => 'Upload produk, atur stok, dan layani pesanan tanpa ribet.',
                'cta' => 'Buat toko',
                'link' => route('register', ['role' => 'seller']),
                'image' => asset('hero/toko.jpg'),
                'image_alt' => 'Penjual camilan mengemas pesanan pelanggan di rumah',
                'image_position' => '62% center',
                'icon' => 'store',
            ],
            [
                'label' => 'Checkout tanpa cemas',
                'title' => 'Bayar COD atau e-wallet, pesanan terlacak.',
                'subtitle' => 'Pilih bayar di tempat atau e-wallet (GoPay, OVO/QRIS, ShopeePay). Tanpa ongkir.',
                'cta' => 'Lihat cara pesan',
                'link' => route('home') . '#bantuan',
                'image' => asset('hero/bayar.jpg'),
                'image_alt' => 'Pembeli membayar pesanan di meja kasir toko',
                'image_position' => '66% center',
                'icon' => 'wallet',
            ],
        ];

        return view('home', [
            'categories' => $homeCategories,
            'showcaseCategories' => $showcaseCategories,
            'navCategories' => $homeCategories->take(12),
            'heroSlides' => $heroSlides,
            'feedProducts' => $this->feedProducts($r),
            'cartCount' => auth()->check() && auth()->user()->role === 'customer'
                ? (auth()->user()->cart?->items()->sum('qty') ?? 0)
                : 0,
            'filtering' => $filtering,
            'sort' => $sort,
            'results' => $filtering ? $q->paginate(12)->withQueryString() : null,
            'bestsellers' => $this->base()->orderByDesc('sold_count')->take(8)->get(),
            'stores' => Store::where('status', 'approved')
                ->withCount(['products as products_count' => $activeCategoryCount])
                ->with('featuredProduct.images')
                ->take(6)->get(),
            'stats' => $stats,
        ]);
    }

    /** Query feed produk yang dipakai beranda (server-side) dan endpoint infinite scroll. */
    private function feedProducts(Request $r)
    {
        $validated = $r->validate([
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
            'tab' => ['sometimes', 'nullable', 'string', 'max:60'],
            'sort' => ['sometimes', 'nullable', 'string', 'in:terlaris,price_asc,price_desc,rating'],
        ]);

        $sort = $validated['sort'] ?? 'terlaris';
        $tab = (string) ($validated['tab'] ?? 'semua');

        $q = $this->base();
        if (! empty($validated['q'])) {
            $q->where('name', 'like', '%' . $validated['q'] . '%');
        }

        if ($tab === 'official') {
            $q->whereHas('store', fn ($s) => $s->where('is_official', true));
        } elseif ($tab !== 'semua' && Category::where('slug', $tab)->exists()) {
            $q->whereHas('category', fn ($c) => $c->where('slug', $tab));
        }

        switch ($sort) {
            case 'price_asc':
                $q->orderBy('price')->orderByDesc('id');
                break;
            case 'price_desc':
                $q->orderByDesc('price')->orderByDesc('id');
                break;
            case 'rating':
                $q->orderByDesc('reviews_avg_rating')->orderByDesc('sold_count')->orderByDesc('id');
                break;
            default:
                $q->orderByDesc('sold_count')->orderByDesc('id');
        }

        return $q->paginate(12)->withQueryString();
    }

    /** Feed produk untuk infinite scroll di beranda. */
    public function feed(Request $r)
    {
        $products = $this->feedProducts($r);

        return response()->json([
            'html' => view('products.feed', [
                'products' => $products,
            ])->render(),
            'next_page_url' => $products->nextPageUrl(),
            'total' => $products->total(),
        ]);
    }

    public function promo()
    {
        // Halaman promo tidak dipakai lagi: semua produk memakai harga normal.
        return redirect()->route('home');
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active && $product->store->status === 'approved', 404);
        $product->load(['images', 'store', 'category', 'reviews' => fn ($q) => $q->where('is_visible', true)->with('user')]);
        $related = $this->base()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get();
        return view('products.show', compact('product', 'related'));
    }

    public function store(Store $store)
    {
        abort_unless($store->status === 'approved', 404);
        $products = $store->products()->with('images')
            ->withAvg(['reviews' => fn ($q) => $q->where('is_visible', true)], 'rating')
            ->where('is_active', true)->latest()->paginate(12);
        $sold = $store->products()->sum('sold_count');
        return view('stores.show', compact('store', 'products', 'sold'));
    }
}
