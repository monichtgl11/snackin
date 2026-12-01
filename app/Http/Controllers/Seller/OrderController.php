<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $orders = $r->user()->store->orders()->with('items', 'shipment', 'dispute')->where('status', '!=', 'waiting_payment')->latest()->paginate(10);
        return view('seller.orders.index', compact('orders'));
    }

    public function update(Request $r, Order $order)
    {
        abort_unless($order->store_id === $r->user()->store->id, 403); // isolasi antar-seller

        if ($order->status === 'paid') {
            $order->update(['status' => 'processing']);
            $order->events()->create(['status' => 'processing', 'title' => 'Pesanan dikemas', 'description' => 'Penjual mulai menyiapkan pesanan.']);
            notify_user($order->user_id, 'Pesanan diproses',
                'Pesanan ' . $order->order_number . ' sedang disiapkan oleh penjual.',
                'order', route('orders.index'));
        } elseif ($order->status === 'processing') {
            $d = $r->validate(['courier' => 'required|string|max:50', 'tracking_number' => 'required|string|max:80']);
            $order->shipment()->updateOrCreate([], $d + ['status' => 'shipped', 'shipped_at' => now()]);
            $order->update(['status' => 'shipped']);
            $order->events()->create([
                'status' => 'shipped',
                'title' => 'Paket diserahkan',
                'description' => $d['courier'] . ' · resi ' . $d['tracking_number'],
                'metadata' => $d,
            ]);
            notify_user($order->user_id, 'Pesanan dikirim',
                'Pesanan ' . $order->order_number . ' dikirim via ' . $d['courier'] . ' · resi ' . $d['tracking_number'] . '.',
                'order', route('orders.index'));
        } else {
            abort(422, 'Status tidak bisa diubah.');
        }
        return back()->with('ok', 'Status pesanan diperbarui.');
    }
}
