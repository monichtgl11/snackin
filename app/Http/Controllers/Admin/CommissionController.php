<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCommissionRateRequest;
use App\Models\Commission;
use App\Models\Setting;

class CommissionController extends Controller
{
    public function index()
    {
        $bySeller = Commission::query()
            ->join('stores', 'stores.id', '=', 'commissions.store_id')
            ->leftJoin('users', 'users.id', '=', 'stores.user_id')
            ->selectRaw(
                'commissions.store_id, stores.name as store_name, users.name as owner_name, ' .
                'COUNT(commissions.id) as transactions, SUM(commissions.amount) as commission, ' .
                'SUM(commissions.seller_earning) as earning'
            )
            ->groupBy('commissions.store_id', 'stores.name', 'users.name')
            ->orderByDesc('commission')
            ->get();

        $transactions = Commission::with(['order.store', 'order.user', 'store'])
            ->latest()
            ->paginate(15);

        return view('admin.commissions.index', [
            'rate' => commission_rate(),
            'totalCommission' => (int) Commission::sum('amount'),
            'totalEarning' => (int) Commission::sum('seller_earning'),
            'bySeller' => $bySeller,
            'transactions' => $transactions,
        ]);
    }

    public function updateRate(UpdateCommissionRateRequest $r)
    {
        $rate = (float) $r->validated('rate');

        Setting::updateOrCreate(
            ['key' => 'commission_rate'],
            ['value' => (string) $rate, 'label' => 'Rate komisi marketplace (persen)']
        );

        return back()->with('ok', 'Rate komisi diperbarui menjadi ' . $rate . '%. Berlaku untuk transaksi berikutnya.');
    }
}
