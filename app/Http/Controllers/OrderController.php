<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductReviewRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $r->validate([
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        $base = Order::with(['store', 'items.product.images', 'items.product.category', 'shipment', 'payment', 'dispute', 'events'])
            ->where('user_id', $r->user()->id);

        $total = (clone $base)->count();
        $q = trim((string) $r->input('q', ''));
        if ($q !== '') {
            $base->where(function ($w) use ($q) {
                $w->where('order_number', 'like', '%' . $q . '%')
                    ->orWhereHas('store', fn ($s) => $s->where('name', 'like', '%' . $q . '%'))
                    ->orWhereHas('items', fn ($it) => $it->where('product_name', 'like', '%' . $q . '%'));
            });
        }

        $orders = $base->latest()->paginate(10)->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'total' => $total,
            'q' => $q,
            'cartCount' => (int) ($r->user()->cart?->items()->sum('qty') ?? 0),
            'recommendations' => $this->recommendations(),
        ]);
    }

    public function show(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id, 403);

        $order->load(['store', 'items.product.images', 'items.product.category', 'shipment', 'payment', 'dispute', 'events.actor']);

        return view('orders.show', [
            'order' => $order,
            'timeline' => $this->timeline($order),
            'recommendations' => $this->recommendations(),
        ]);
    }

    public function complete(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id && $order->status === 'shipped', 403);
        $order->update(['status' => 'completed']);
        $this->record($order, 'completed', 'Pesanan diterima', 'Pembeli mengonfirmasi pesanan sudah sampai.');
        if ($order->store?->user_id) {
            notify_user($order->store->user_id, 'Pesanan selesai',
                'Pembeli menyelesaikan pesanan ' . $order->order_number . '. Komisi sudah dihitung.',
                'order', route('seller.orders.index'));
        }
        return back()->with('ok', 'Pesanan selesai.');
    }

    public function cancel(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id, 403);
        abort_unless($order->status === 'waiting_payment', 422, 'Pesanan ini tidak bisa dibatalkan.');

        $order->update(['status' => 'cancelled']);
        $this->record($order, 'cancelled', 'Pesanan dibatalkan', 'Pembeli membatalkan pesanan sebelum pembayaran.');

        return back()->with('ok', 'Pesanan berhasil dibatalkan.');
    }

    public function review(StoreProductReviewRequest $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id, 403);
        $d = $r->validated();
        $existing = Review::where([
            'user_id' => $r->user()->id,
            'product_id' => $d['product_id'],
            'order_id' => $order->id,
        ])->first();

        $photo = $existing?->photo;
        $uploaded = $r->hasFile('direct_photo')
            ? $r->file('direct_photo')
            : ($r->hasFile('photo') ? $r->file('photo') : null);

        if ($uploaded) {
            $newPhoto = $uploaded->store('reviews', 'public');
            if ($existing?->photo) {
                Storage::disk('public')->delete($existing->photo);
            }
            $photo = $newPhoto;
        }

        Review::updateOrCreate(
            ['user_id' => $r->user()->id, 'product_id' => $d['product_id'], 'order_id' => $order->id],
            ['rating' => (int) $d['rating'], 'comment' => $d['comment'] ?? null, 'photo' => $photo]
        );

        $store = $order->store;
        $store->update(['rating' => round((float) Review::whereIn('product_id', $store->products()->pluck('id'))->visible()->avg('rating'), 2)]);

        if ($store->user_id) {
            notify_user($store->user_id, 'Ulasan baru',
                'Pembeli memberi rating ' . $d['rating'] . ' untuk produk di toko ' . $store->name . '.',
                'review', route('seller.dashboard'));
        }

        $this->record($order, $order->status, 'Ulasan dikirim', 'Pembeli memberi ulasan untuk produk pesanan ini.');

        return back()->with('ok', 'Terima kasih atas ulasanmu.');
    }

    private function recommendations()
    {
        return Product::with(['images', 'store'])
            ->withAvg(['reviews' => fn ($q) => $q->where('is_visible', true)], 'rating')
            ->where('is_active', true)
            ->whereHas('store', fn ($s) => $s->where('status', 'approved'))
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();
    }

    private function record(Order $order, string $status, string $title, ?string $description = null): void
    {
        $order->events()->create([
            'status' => $status,
            'title' => $title,
            'description' => $description,
            'actor_id' => auth()->id(),
        ]);
    }

    /**
     * Timeline pelacakan: event nyata dari tabel order_events + fallback
     * dari timestamp pesanan/pembayaran/pengiriman untuk data lama.
     *
     * @return \Illuminate\Support\Collection<int,array<string,mixed>>
     */
    private function timeline(Order $order)
    {
        $items = collect();
        $push = function ($time, string $title, string $description, string $icon, string $tone = 'accent') use ($items) {
            if (! $time) return;
            $items->push([
                'time' => $time,
                'title' => $title,
                'description' => $description,
                'icon' => $icon,
                'tone' => $tone,
            ]);
        };

        $push($order->created_at, 'Pesanan dibuat', 'Pesanan ' . $order->order_number . ' berhasil dibuat.', 'receipt-text');

        if (in_array($order->status, ['paid', 'processing', 'shipped', 'completed'], true)) {
            $push($order->payment?->paid_at ?? $order->updated_at, 'Pembayaran diterima', 'Pembayaran untuk pesanan ini sudah dikonfirmasi.', 'wallet', 'mint');
        }
        if (in_array($order->status, ['processing', 'shipped', 'completed'], true)) {
            $push($order->updated_at, 'Pesanan dikemas', 'Penjual sedang menyiapkan pesanan.', 'package');
        }
        if ($order->shipment) {
            $push($order->shipment->shipped_at ?? $order->updated_at, 'Paket diserahkan ke kurir',
                $order->shipment->courier . ' · resi ' . $order->shipment->tracking_number, 'truck', 'sky');
        }
        if ($order->status === 'completed') {
            $push($order->updated_at, 'Pesanan selesai', 'Pesanan diterima pembeli.', 'check-circle-2', 'mint');
        }
        if ($order->status === 'cancelled') {
            $push($order->updated_at, 'Pesanan dibatalkan', 'Pesanan tidak dilanjutkan.', 'x-circle', 'rose');
        }
        if ($order->status === 'disputed') {
            $push($order->dispute?->created_at ?? $order->updated_at, 'Pengembalian diajukan',
                'Pembeli mengajukan sengketa pesanan.', 'scale', 'rose');
        }

        foreach ($order->events as $event) {
            $push($event->created_at, $event->title, $event->description, 'map-pin');
        }

        return $items->sortBy('time')->values();
    }
}
