<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $r)
    {
        $cart = Cart::firstOrCreate(['user_id' => $r->user()->id]);
        $items = $cart->items()->with('product.images', 'product.store')->get();
        return view('cart.index', ['groups' => $items->groupBy(fn ($i) => $i->product->store->name), 'items' => $items]);
    }

    public function add(Request $r, Product $product)
    {
        $r->validate([
            'qty' => 'nullable|integer|min:1|max:99',
        ]);
        abort_unless($product->is_active && $product->stock > 0, 422, 'Produk tidak tersedia.');

        $variant = '';

        $cart = Cart::firstOrCreate(['user_id' => $r->user()->id]);
        $item = $cart->items()->firstOrNew(['product_id' => $product->id, 'variant' => $variant]);
        $item->qty = min(($item->qty ?? 0) + (int) $r->input('qty', 1), $product->stock);
        $item->save();
        return $r->boolean('buy_now') ? redirect()->route('checkout.index') : back()->with('ok', 'Masuk keranjang.');
    }

    public function update(Request $r, int $id)
    {
        $r->validate(['qty' => 'required|integer|min:1|max:99']);
        $item = Cart::where('user_id', $r->user()->id)->firstOrFail()->items()->with('product')->findOrFail($id);
        $item->update(['qty' => min((int) $r->qty, $item->product->stock)]);
        return back();
    }

    public function destroy(Request $r, int $id)
    {
        Cart::where('user_id', $r->user()->id)->firstOrFail()->items()->findOrFail($id)->delete();
        return back();
    }

    public function wishlist(Request $r, Product $product)
    {
        $w = Wishlist::where(['user_id' => $r->user()->id, 'product_id' => $product->id])->first();
        $w ? $w->delete() : Wishlist::create(['user_id' => $r->user()->id, 'product_id' => $product->id]);
        return back();
    }
}
