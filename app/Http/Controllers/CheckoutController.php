<?php

namespace App\Http\Controllers;

use App\Models\{Cart, Order, OrderItem, Payment, Product, UserAddress};
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $r)
    {
        $cart = Cart::firstOrCreate(['user_id' => $r->user()->id]);
        $items = $cart->items()->with('product.store')->get();
        if ($items->isEmpty()) return redirect()->route('cart.index');

        $groups = $items->groupBy(fn ($i) => $i->product->store_id);
        $subtotal = $items->sum(fn ($i) => effective_price($i->product) * $i->qty);
        $total = $subtotal;

        return view('checkout.index', [
            'groups' => $groups, 'total' => $total, 'subtotal' => $subtotal,
            'address' => $r->user()->addresses()->where('is_default', true)->first(),
        ]);
    }

    public function store(Request $r, PaymentService $svc)
    {
        $d = $r->validate([
            'recipient' => 'required|string|max:100', 'phone' => 'required|string|max:30',
            'address' => 'required|string|max:500', 'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10', 'note' => 'nullable|string|max:300',
            'payment_method' => 'required|in:cod,ewallet',
        ]);
        $user = $r->user();

        $payment = DB::transaction(function () use ($user, $d, $svc) {
            $cart = Cart::where('user_id', $user->id)->firstOrFail();
            $items = $cart->items()->get();
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Keranjang kosong.']);
            }

            UserAddress::updateOrCreate(['user_id' => $user->id, 'is_default' => true],
                collect($d)->only(['recipient', 'phone', 'address', 'city', 'postal_code'])->all());

            // Kunci produk berurutan supaya harga/stok tidak berubah di tengah checkout.
            $products = Product::with('store')->whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $byStore = $items->groupBy(fn ($i) => $products[$i->product_id]->store_id);
            $subtotal = 0;

            $payment = Payment::create([
                'user_id' => $user->id, 'code' => 'SNK-' . strtoupper(Str::random(10)),
                'gross_amount' => 0, 'discount_amount' => 0, 'shipping_discount_amount' => 0,
                'method' => $d['payment_method'],
            ]);

            foreach ($byStore as $storeId => $group) {
                $order = Order::create([
                    'payment_id' => $payment->id, 'store_id' => $storeId, 'user_id' => $user->id,
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)), 'subtotal' => 0,
                    'shipping_cost' => 0, 'total' => 0,
                    'recipient' => $d['recipient'], 'phone' => $d['phone'],
                    'shipping_address' => "{$d['address']}, {$d['city']} {$d['postal_code']}",
                    'note' => $d['note'] ?? null,
                ]);

                $storeSubtotal = 0;
                foreach ($group as $it) {
                    $p = $products[$it->product_id];
                    if (! $p->is_active || $p->store->status !== 'approved' || $p->stock < $it->qty) {
                        throw ValidationException::withMessages(['cart' => "Stok \"{$p->name}\" tidak mencukupi."]);
                    }

                    $flavors = is_array($p->flavors) ? $p->flavors : [];
                    $variant = trim((string) $it->variant);
                    if ($flavors && ($variant === '' || ! in_array($variant, $flavors, true))) {
                        throw ValidationException::withMessages(['cart' => "Pilih rasa yang tersedia untuk \"{$p->name}\"."]);
                    }
                    if (! $flavors) {
                        $variant = '';
                    }

                    // Harga selalu harga normal dari DB, bukan request.
                    $unit = (int) $p->price;
                    $p->decrement('stock', $it->qty);

                    $line = $unit * $it->qty;
                    OrderItem::create([
                        'order_id' => $order->id, 'product_id' => $p->id, 'product_name' => $p->name,
                        'variant' => $variant ?: null,
                        'price' => $unit, 'qty' => $it->qty, 'subtotal' => $line,
                    ]);
                    $storeSubtotal += $line;
                }

                $order->update(['subtotal' => $storeSubtotal, 'total' => $storeSubtotal]);
                $subtotal += $storeSubtotal;
            }

            // Total dihitung ulang dari harga produk di server. Tanpa ongkir.
            $grand = max(0, $subtotal);

            $payment->update([
                'gross_amount' => $grand,
                'discount_amount' => 0,
                'shipping_discount_amount' => 0,
            ]);

            // COD langsung aktif; e-wallet tetap pending sampai Midtrans mengonfirmasi.
            if ($d['payment_method'] === 'cod') {
                $svc->apply($payment, [
                    'transaction_status' => 'settlement',
                    'payment_type' => 'cod',
                    'gross_amount' => (string) $grand,
                ]);
            }

            $cart->items()->delete();
            return $payment;
        });

        return redirect()->route('checkout.pay', $payment->code);
    }

    public function pay(Request $r, string $code, PaymentService $svc)
    {
        $payment = Payment::where('code', $code)->where('user_id', $r->user()->id)->firstOrFail();
        $token = null; $error = null;
        $isCod = $payment->method === 'cod';
        $setupIssue = $isCod ? null : $svc->configIssue();
        if (! $isCod && $payment->status === 'pending' && ! $setupIssue) {
            try { $token = $svc->snapToken($payment); } catch (\Throwable $e) { $error = $e->getMessage(); }
        }
        return view('checkout.pay', compact('payment', 'token', 'error', 'setupIssue'));
    }

    /** Simulasi lunas untuk demo Sandbox. Tidak dipakai di mode Production. */
    public function simulate(Request $r, string $code, PaymentService $svc)
    {
        if (config('midtrans.is_production')) {
            abort(404);
        }

        $payment = Payment::where('code', $code)->where('user_id', $r->user()->id)->firstOrFail();
        if ($payment->status !== 'pending') {
            return back()->with('ok', 'Pembayaran ini sudah tidak menunggu konfirmasi.');
        }

        $svc->apply($payment, [
            'order_id' => $payment->code,
            'status_code' => '200',
            'gross_amount' => (string) $payment->gross_amount,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => $payment->method === 'cod' ? 'cod' : 'qris',
            'transaction_id' => 'DEMO-' . strtoupper(Str::random(10)),
        ]);

        return back()->with('ok', 'Simulasi pembayaran berhasil. Pesanan sekarang berstatus lunas.');
    }

    /** Dipakai saat lokal (webhook tidak bisa menjangkau localhost): tanya status ke Midtrans. */
    public function sync(Request $r, string $code, PaymentService $svc)
    {
        $payment = Payment::where('code', $code)->where('user_id', $r->user()->id)->firstOrFail();
        try {
            $status = (array) \Midtrans\Transaction::status($payment->code);
            $svc->apply($payment, $status);
        } catch (\Throwable $e) {
            return back()->with('ok', 'Belum ada transaksi di Midtrans untuk pembayaran ini.');
        }
        return back()->with('ok', 'Status diperbarui.');
    }
}
