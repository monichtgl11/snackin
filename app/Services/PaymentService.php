<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
        // Jangan warisi URL contoh dari vendor/example Midtrans.
        Config::$appendNotifUrl = null;
        Config::$overrideNotifUrl = null;
    }

    /** Cek konfigurasi kunci Midtrans sebelum memanggil API. */
    public function configIssue(): ?string
    {
        $server = trim((string) config('midtrans.server_key'));
        $client = trim((string) config('midtrans.client_key'));
        $production = (bool) config('midtrans.is_production');

        if ($server === '' || $client === '') {
            return 'Kunci Midtrans belum diisi. Tambahkan MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env.';
        }
        if (str_contains($server, 'xxxx') || str_contains($client, 'xxxx')
            || str_contains(strtoupper($server), 'YOUR_') || str_contains(strtoupper($client), 'YOUR_')) {
            return 'Kunci Midtrans di .env masih placeholder (xxxx). Ganti dengan kunci asli dari Dashboard Midtrans Sandbox.';
        }

        $serverPrefix = $production ? 'Mid-server-' : 'SB-Mid-server-';
        $clientPrefix = $production ? 'Mid-client-' : 'SB-Mid-client-';
        if (! str_starts_with($server, $serverPrefix) || ! str_starts_with($client, $clientPrefix)) {
            return 'Kunci Midtrans tidak cocok dengan mode ' . ($production ? 'Production' : 'Sandbox')
                . '. Gunakan awalan ' . $serverPrefix . ' / ' . $clientPrefix . ' untuk mode ini.';
        }

        return null;
    }

    public function isConfigured(): bool
    {
        return $this->configIssue() === null;
    }

    public function snapToken(Payment $payment): string
    {
        if ($payment->snap_token) {
            return $payment->snap_token;
        }
        if ($issue = $this->configIssue()) {
            throw new \RuntimeException($issue);
        }
        $user = $payment->user;
        $payload = [
            'transaction_details' => ['order_id' => $payment->code, 'gross_amount' => (int) $payment->gross_amount],
            'customer_details' => ['first_name' => $user->name, 'email' => $user->email, 'phone' => $user->phone],
        ];

        // Batasi popup Snap ke metode yang dipilih pembeli di checkout.
        $enabled = match ($payment->method) {
            'bank_transfer' => ['bank_transfer', 'echannel'],
            'qris' => ['qris'],
            'ewallet' => ['gopay', 'shopeepay', 'qris'],
            'credit_card' => ['credit_card'],
            default => null,
        };
        if ($enabled) $payload['enabled_payments'] = $enabled;

        // Hindari redirect ke URL default Midtrans (example.com) setelah pembayaran.
        $callback = route('checkout.pay', $payment->code);
        $payload['callbacks'] = [
            'finish' => $callback,
            'unfinish' => $callback,
            'error' => $callback,
        ];

        $token = Snap::getSnapToken($payload);
        $payment->update(['snap_token' => $token]);
        return $token;
    }

    public function validSignature(array $p): bool
    {
        if (!isset($p['order_id'], $p['status_code'], $p['gross_amount'], $p['signature_key'])) {
            return false;
        }
        $expected = hash('sha512', $p['order_id'] . $p['status_code'] . $p['gross_amount'] . config('midtrans.server_key'));
        return hash_equals($expected, $p['signature_key']);
    }

    public function mapStatus(array $p): string
    {
        $s = $p['transaction_status'] ?? '';
        return match (true) {
            $s === 'settlement' => 'paid',
            $s === 'capture' => (($p['fraud_status'] ?? 'accept') === 'accept') ? 'paid' : 'pending',
            in_array($s, ['deny', 'cancel', 'failure']) => 'failed',
            $s === 'expire' => 'expired',
            in_array($s, ['refund', 'partial_refund', 'chargeback']) => 'refunded',
            default => 'pending',
        };
    }

    /** Idempotent: aman dipanggil berulang untuk notifikasi yang sama. */
    public function apply(Payment $payment, array $p): void
    {
        $new = $this->mapStatus($p);

        DB::transaction(function () use ($payment, $p, $new) {
            $payment = Payment::lockForUpdate()->find($payment->id);
            if ($payment->status === $new) {
                return;
            }
            // pembayaran yang sudah paid tidak boleh balik ke pending/failed/expired
            if ($payment->status === 'paid' && $new !== 'refunded') {
                return;
            }
            if (in_array($payment->status, ['failed', 'expired', 'refunded'])) {
                return;
            }

            $payment->update([
                'status' => $new,
                'method' => $p['payment_type'] ?? $payment->method,
                'transaction_id' => $p['transaction_id'] ?? $payment->transaction_id,
                'paid_at' => $new === 'paid' ? now() : $payment->paid_at,
            ]);

            $orders = $payment->orders()->with('items', 'store')->get();

            if ($new === 'paid') {
                notify_user($payment->user_id, 'Pembayaran berhasil',
                    'Pembayaran ' . $payment->code . ' sudah dikonfirmasi. Pesananmu sedang disiapkan penjual.',
                    'payment', route('orders.index'));

                $rate = commission_rate();
                foreach ($orders as $order) {
                    $order->update(['status' => 'paid']);
                    $fee = (int) round($order->subtotal * $rate / 100);
                    Commission::firstOrCreate(['order_id' => $order->id], [
                        'store_id' => $order->store_id, 'rate' => $rate,
                        'amount' => $fee, 'seller_earning' => $order->subtotal - $fee,
                    ]);
                    foreach ($order->items as $item) {
                        if ($item->product_id) {
                            DB::table('products')->where('id', $item->product_id)->increment('sold_count', $item->qty);
                        }
                    }

                    if ($order->store?->user_id) {
                        notify_user($order->store->user_id, 'Pesanan baru dibayar',
                            'Pesanan ' . $order->order_number . ' perlu diproses.',
                            'order', route('seller.orders.index'));
                    }
                }
            } elseif (in_array($new, ['failed', 'expired'])) {
                foreach ($orders as $order) {
                    $order->update(['status' => 'cancelled']);
                    foreach ($order->items as $item) {
                        if ($item->product_id) {
                            DB::table('products')->where('id', $item->product_id)->increment('stock', $item->qty);
                        }
                    }
                }
                notify_user($payment->user_id, 'Pembayaran ' . $new,
                    'Pembayaran ' . $payment->code . ' ' . $new . '. Pesanan dibatalkan dan stok dikembalikan.',
                    'payment', route('orders.index'));
            } elseif ($new === 'refunded') {
                $payment->orders()->update(['status' => 'cancelled']);
            }
        });
    }
}
