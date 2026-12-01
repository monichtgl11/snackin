<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\SellerReportRequest;
use App\Models\Commission;
use App\Models\Order;
use App\Models\OrderItem;

class ReportController extends Controller
{
    public function index(SellerReportRequest $r)
    {
        $store = $r->user()->store;
        abort_unless($store, 403, 'Akun ini belum memiliki toko.');
        $this->authorize('viewReports', $store);

        $v = $r->validated();
        $from = $v['from'] ?? now()->startOfMonth()->toDateString();
        $to = $v['to'] ?? now()->toDateString();

        $orders = Order::query()
            ->where('store_id', $store->id)
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->with('items')
            ->latest()
            ->get();

        $ids = $orders->pluck('id');
        $commissions = Commission::whereIn('order_id', $ids)->get();

        $top = OrderItem::query()
            ->whereIn('order_id', $ids)
            ->selectRaw('product_id, SUM(qty) as qty, SUM(subtotal) as revenue')
            ->groupBy('product_id')
            ->with('product')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();

        $daily = Order::query()
            ->where('store_id', $store->id)
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('seller.reports', [
            'store' => $store,
            'from' => $from,
            'to' => $to,
            'orderCount' => $orders->count(),
            'unitSold' => (int) $orders->flatMap->items->sum('qty'),
            'gross' => (int) $orders->sum('total'),
            'platformFee' => (int) $commissions->sum('amount'),
            'net' => (int) $commissions->sum('seller_earning'),
            'top' => $top,
            'daily' => $daily,
            'recent' => $orders->take(8),
        ]);
    }
}
