<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Banner, Coupon, FlashSale, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PromotionController extends Controller
{
    public function index()
    {
        return view('admin.promotions', [
            'flashSales' => FlashSale::with('product')->latest()->get(),
            'products' => Product::with('store')->where('is_active', true)->orderBy('name')->get(),
            'coupons' => Coupon::latest()->get(),
            'banners' => Banner::latest()->get(),
        ]);
    }

    public function storeFlash(Request $r)
    {
        $d = $r->validate([
            'product_id' => 'required|exists:products,id',
            'flash_price' => 'required|integer|min:100',
            'quota' => 'required|integer|min:1|max:10000',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
        ]);

        $product = Product::findOrFail($d['product_id']);
        if ((int) $d['flash_price'] >= (int) $product->price) {
            throw ValidationException::withMessages([
                'flash_price' => 'Harga flash sale harus lebih rendah dari harga normal (' . rupiah($product->price) . ').',
            ]);
        }

        FlashSale::updateOrCreate(
            ['product_id' => $d['product_id']],
            [
                'flash_price' => (int) $d['flash_price'],
                'quota' => (int) $d['quota'],
                'starts_at' => $d['starts_at'],
                'ends_at' => $d['ends_at'],
                'sold' => 0,
                'is_active' => true,
            ]
        );

        return back()->with('ok', "Flash sale untuk \"{$product->name}\" disimpan.");
    }

    public function toggleFlash(FlashSale $flashSale)
    {
        $flashSale->update(['is_active' => ! $flashSale->is_active]);
        return back()->with('ok', 'Status flash sale diperbarui.');
    }

    public function destroyFlash(FlashSale $flashSale)
    {
        $flashSale->delete();
        return back()->with('ok', 'Flash sale dihapus.');
    }

    public function storeCoupon(Request $r)
    {
        $d = $r->validate([
            'code' => 'required|string|max:30|unique:coupons,code',
            'type' => 'required|in:percent,fixed,shipping',
            'value' => 'required|integer|min:1',
            'min_purchase' => 'nullable|integer|min:0',
            'quota' => 'required|integer|min:1|max:10000',
            'expires_at' => 'nullable|date|after:now',
        ]);

        if (in_array($d['type'], ['percent', 'shipping'], true) && (int) $d['value'] > 100) {
            throw ValidationException::withMessages(['value' => $d['type'] === 'shipping'
                ? 'Persen ongkir maksimal 100 (100 = gratis ongkir).'
                : 'Diskon persen maksimal 100.']);
        }

        Coupon::create([
            'code' => strtoupper($d['code']),
            'type' => $d['type'],
            'value' => (int) $d['value'],
            'min_purchase' => (int) ($d['min_purchase'] ?? 0),
            'quota' => (int) $d['quota'],
            'used_count' => 0,
            'expires_at' => $d['expires_at'] ?: null,
            'is_active' => true,
        ]);

        return back()->with('ok', "Voucher {$d['code']} dibuat.");
    }

    public function toggleCoupon(Coupon $coupon)
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);
        return back()->with('ok', 'Status voucher diperbarui.');
    }

    public function destroyCoupon(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('ok', 'Voucher dihapus.');
    }

    public function storeBanner(Request $r)
    {
        $d = $r->validate([
            'title' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:250',
            'link' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#)/i'],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $d['image'] = $r->hasFile('image') ? $r->file('image')->store('banners', 'public') : null;
        $d['is_active'] = true;
        Banner::create($d);
        return back()->with('ok', 'Banner promosi ditambahkan.');
    }

    public function toggleBanner(Banner $banner)
    {
        $banner->update(['is_active' => ! $banner->is_active]);
        return back()->with('ok', 'Status banner diperbarui.');
    }

    public function destroyBanner(Banner $banner)
    {
        if ($banner->image) Storage::disk('public')->delete($banner->image);
        $banner->delete();
        return back()->with('ok', 'Banner dihapus.');
    }
}
