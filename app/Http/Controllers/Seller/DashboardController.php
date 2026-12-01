<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $store = $r->user()->store;
        if (! $store || $store->status !== 'approved') {
            return view('seller.pending', compact('store'));
        }

        $paid = $store->orders()->whereIn('status', ['paid', 'processing', 'shipped', 'completed']);
        return view('seller.dashboard', [
            'store' => $store,
            'orderCount' => $store->orders()->count(),
            'productCount' => $store->products()->count(),
            'revenue' => Commission::where('store_id', $store->id)->sum('seller_earning'),
            'recent' => $store->orders()->with('items')->latest()->take(8)->get(),
            'top' => $store->products()->orderByDesc('sold_count')->take(5)->get(),
            'daily' => (clone $paid)->selectRaw('DATE(created_at) d, SUM(total) t')->groupBy('d')->orderBy('d')->take(14)->get(),
        ]);
    }
}
