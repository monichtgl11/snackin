<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMarketplaceReviewRequest;
use App\Models\MarketplaceReview;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $r)
    {
        $orders = Order::with(['store', 'items.product'])
            ->where('user_id', $r->user()->id)
            ->whereIn('status', Order::REVIEWABLE_STATUSES)
            ->latest()
            ->get();

        $reviewed = Review::where('user_id', $r->user()->id)
            ->get()
            ->keyBy(fn ($rv) => $rv->order_id . ':' . $rv->product_id);

        $mine = MarketplaceReview::where('user_id', $r->user()->id)->first();
        $reviews = MarketplaceReview::with('user')->visible()->latest()->take(10)->get();
        $stats = MarketplaceReview::visible()
            ->selectRaw('COUNT(*) as total, AVG(rating) as average')
            ->first();

        return view('reviews.index', [
            'orders' => $orders,
            'reviewed' => $reviewed,
            'mine' => $mine,
            'reviews' => $reviews,
            'reviewCount' => (int) ($stats->total ?? 0),
            'reviewAverage' => (float) ($stats->average ?? 0),
        ]);
    }

    public function storeMarketplace(StoreMarketplaceReviewRequest $r)
    {
        $data = $r->validated();
        $existing = MarketplaceReview::where('user_id', $r->user()->id)->first();

        MarketplaceReview::updateOrCreate(
            ['user_id' => $r->user()->id],
            [
                'rating' => (int) $data['rating'],
                'comment' => $data['comment'] ?? null,
                'is_visible' => $existing?->is_visible ?? true,
            ]
        );

        if (! $existing) {
            notify_role('admin', 'Ulasan marketplace baru',
                ($r->user()->name ?? 'Seorang pembeli') . ' memberi rating ' . $data['rating'] . ' bintang untuk Snackin.',
                'review', route('admin.moderation.reviews'));
        }

        return back()->with('ok', $existing
            ? 'Ulasan marketplace berhasil diperbarui.'
            : 'Terima kasih! Ulasan marketplace kamu berhasil dikirim.');
    }
}
