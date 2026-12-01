<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Commission, Order, Payment, Product, Store, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'users' => User::where('role', 'customer')->count(),
            'sellers' => User::where('role', 'seller')->count(),
            'stores' => Store::count(),
            'products' => Product::count(),
            'transactions' => Payment::where('status', 'paid')->count(),
            'revenue' => Payment::where('status', 'paid')->sum('gross_amount'),
            'commission' => Commission::sum('amount'),
            'pending' => Store::with('user')->where('status', 'pending')->get(),
            'officialCandidates' => Store::where('status', 'approved')->orderBy('name')->get(),
            'recent' => Payment::with('user')->latest()->take(8)->get(),
            'recentOrders' => Order::with(['store', 'user', 'items'])->latest()->take(6)->get(),
            'daily' => Payment::where('status', 'paid')
                ->selectRaw('DATE(created_at) d, SUM(gross_amount) t, COUNT(*) c')
                ->groupBy('d')->orderBy('d')->take(14)->get(),
            'commissionRate' => commission_rate(),
        ]);
    }

    public function setStoreStatus(Request $r, Store $store)
    {
        $d = $r->validate(['status' => 'required|in:approved,rejected']);
        $store->update($d);

        if ($d['status'] === 'approved') {
            $store->user?->update(['is_active' => true]);
            notify_user($store->user_id, 'Toko disetujui',
                'Toko ' . $store->name . ' telah disetujui admin. Akun penjual kamu aktif dan siap dipakai.',
                'store', route('seller.dashboard'));
        } else {
            $store->user?->update(['is_active' => false]);
            notify_user($store->user_id, 'Pendaftaran toko ditolak',
                'Toko ' . $store->name . ' belum disetujui admin. Perbaiki data toko lalu hubungi admin untuk peninjauan ulang.',
                'store', route('home'));
        }

        return back()->with('ok', 'Toko ' . $store->name . ': ' . ($d['status'] === 'approved' ? 'disetujui.' : 'ditolak.'));
    }

    public function toggleOfficial(Store $store)
    {
        abort_unless($store->status === 'approved', 422, 'Hanya toko terverifikasi yang bisa ditandai sebagai Toko Resmi.');
        $store->update(['is_official' => ! $store->is_official]);

        return back()->with('ok', 'Status Toko Resmi ' . $store->name . ' diperbarui.');
    }

    public function toggleUser(User $user)
    {
        abort_if($user->isAdmin(), 403);

        if ($user->role === 'seller' && ! $user->is_active && $user->store?->status !== 'approved') {
            return back()->withErrors(['user' => 'Setujui toko penjual terlebih dahulu sebelum mengaktifkan akun.']);
        }

        $user->update(['is_active' => !$user->is_active]);
        return back()->with('ok', 'Status akun diperbarui.');
    }

    public function users() { return view('admin.users', ['users' => User::where('role', '!=', 'admin')->latest()->paginate(20)]); }
}
