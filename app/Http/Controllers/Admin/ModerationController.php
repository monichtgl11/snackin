<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModerationRequest;
use App\Models\MarketplaceReview;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Support\Facades\Storage;

class ModerationController extends Controller
{
    public function products()
    {
        $this->authorize('moderate', Product::class);
        $products = Product::with(['store', 'category'])->latest()->paginate(15);
        return view('admin.moderation.products', compact('products'));
    }

    public function toggleProduct(ModerationRequest $r, Product $product)
    {
        $this->authorize('moderate', Product::class);

        $wasActive = (bool) $product->is_active;
        if ($wasActive) {
            $r->validate([
                'reason' => 'required|string|max:255',
            ], [
                'reason.required' => 'Alasan penonaktifan wajib diisi agar seller tahu penyebabnya.',
                'reason.max' => 'Alasan maksimal 255 karakter.',
            ]);
        }

        $product->update(['is_active' => !$wasActive]);

        if ($wasActive && $product->store?->user_id) {
            notify_user(
                $product->store->user_id,
                'Produk dinonaktifkan',
                'Produk "' . $product->name . '" dinonaktifkan oleh admin. Alasan: ' . $r->reason,
                'product',
                route('seller.products.edit', $product)
            );
        }

        return back()->with('ok', 'Status produk "' . $product->name . '" diubah menjadi ' . ($product->is_active ? 'aktif' : 'nonaktif') . '.');
    }

    public function destroyProduct(ModerationRequest $r, Product $product)
    {
        $this->authorize('moderate', Product::class);
        foreach ($product->images as $img) Storage::disk('public')->delete($img->path);
        $name = $product->name;
        $product->delete();
        return back()->with('ok', 'Produk "' . $name . '" dihapus.');
    }

    public function reviews()
    {
        $this->authorize('moderate', Review::class);
        $reviews = Review::with(['user', 'product.store'])->latest()->paginate(15);
        $marketplaceReviews = MarketplaceReview::with('user')->latest()->paginate(10, ['*'], 'marketplace_page');
        return view('admin.moderation.reviews', compact('reviews', 'marketplaceReviews'));
    }

    public function toggleReview(ModerationRequest $r, Review $review)
    {
        $this->authorize('moderate', Review::class);
        $review->update(['is_visible' => !$review->is_visible]);
        $this->refreshRating($review->product_id);
        if ($review->product?->store?->user_id) {
            notify_user($review->product->store->user_id, 'Ulasan ' . ($review->is_visible ? 'ditampilkan' : 'disembunyikan'),
                'Admin mengubah tampilan ulasan pada produk ' . $review->product->name . '.',
                'review', route('seller.dashboard'));
        }
        return back()->with('ok', 'Ulasan ' . ($review->is_visible ? 'ditampilkan' : 'disembunyikan') . '.');
    }

    public function destroyReview(ModerationRequest $r, Review $review)
    {
        $this->authorize('moderate', Review::class);
        $store = $review->product?->store;
        $storeId = $store?->id;
        $review->delete();
        if ($storeId) $this->refreshRating(null, $storeId);
        if ($store?->user_id) {
            notify_user($store->user_id, 'Ulasan dihapus admin',
                'Sebuah ulasan pada toko ' . $store->name . ' dihapus oleh admin.',
                'review', route('seller.dashboard'));
        }
        return back()->with('ok', 'Ulasan dihapus.');
    }

    public function toggleMarketplaceReview(MarketplaceReview $marketplaceReview)
    {
        $this->authorize('moderate', MarketplaceReview::class);
        $marketplaceReview->update(['is_visible' => ! $marketplaceReview->is_visible]);

        return back()->with('ok', 'Ulasan marketplace ' . ($marketplaceReview->is_visible ? 'ditampilkan' : 'disembunyikan') . '.');
    }

    public function destroyMarketplaceReview(MarketplaceReview $marketplaceReview)
    {
        $this->authorize('moderate', MarketplaceReview::class);
        $marketplaceReview->delete();

        return back()->with('ok', 'Ulasan marketplace dihapus.');
    }

    private function refreshRating(?int $productId = null, ?int $storeId = null): void
    {
        if ($productId && !$storeId) $storeId = Product::find($productId)?->store_id;
        if (!$storeId) return;

        $productIds = Product::where('store_id', $storeId)->pluck('id');
        $avg = Review::whereIn('product_id', $productIds)->visible()->avg('rating');
        Store::where('id', $storeId)->update(['rating' => round((float) $avg, 2)]);
    }
}
