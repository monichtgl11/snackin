<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResolveDisputeRequest;
use App\Models\Dispute;
use App\Models\FlashSale;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisputeController extends Controller
{
    public function index(Request $r)
    {
        $this->authorize('viewAny', Dispute::class);

        $status = (string) $r->query('status', 'all');
        if (! in_array($status, ['all', 'open', 'refunded', 'continued', 'rejected'], true)) {
            $status = 'all';
        }

        $query = Dispute::with(['order.items', 'store', 'user'])->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('admin.disputes.index', [
            'disputes' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'counts' => Dispute::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Dispute $dispute)
    {
        $this->authorize('decide', $dispute);
        $dispute->load(['order.items', 'order.payment', 'store', 'user']);

        return view('admin.disputes.show', compact('dispute'));
    }

    public function decide(ResolveDisputeRequest $r, Dispute $dispute)
    {
        $this->authorize('decide', $dispute);
        $data = $r->validated();

        DB::transaction(function () use ($dispute, $data) {
            $locked = Dispute::lockForUpdate()->findOrFail($dispute->id);
            abort_unless($locked->is_open, 422, 'Sengketa ini sudah diputus.');
            abort_unless(in_array($data['decision'], ['refund', 'continue', 'rejected'], true), 422);

            $order = Order::lockForUpdate()->findOrFail($locked->order_id);
            $status = $data['decision'] === 'refund'
                ? 'refunded'
                : ($data['decision'] === 'continue' ? 'continued' : 'rejected');

            if ($data['decision'] === 'refund') {
                $order->update(['status' => 'cancelled']);
                $this->restoreItems($order);
                $order->commission()->update(['amount' => 0, 'seller_earning' => 0]);

                $others = Order::where('payment_id', $order->payment_id)
                    ->where('status', '!=', 'cancelled')
                    ->count();
                if ($others === 0) {
                    DB::table('payments')->where('id', $order->payment_id)->update(['status' => 'refunded']);
                }
            } else {
                $order->update(['status' => $locked->previous_status]);
            }

            $locked->update([
                'status' => $status,
                'admin_note' => $data['admin_note'],
                'resolved_at' => now(),
            ]);

            $this->notifyDecision($locked, $order, $status, $data['admin_note']);
        });

        return back()->with('ok', 'Keputusan sengketa berhasil disimpan.');
    }

    private function restoreItems(Order $order): void
    {
        foreach ($order->items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $qty = (int) $item->qty;
            DB::statement(
                'UPDATE products SET stock = stock + ?, sold_count = GREATEST(0, sold_count - ?) WHERE id = ?',
                [$qty, $qty, $item->product_id]
            );

            $flash = FlashSale::where('product_id', $item->product_id)
                ->where('flash_price', $item->price)
                ->where('is_active', true)
                ->latest()
                ->first();
            if ($flash && $flash->sold >= $qty) {
                $flash->decrement('sold', $qty);
            }
        }
    }

    private function notifyDecision(Dispute $dispute, Order $order, string $status, string $note): void
    {
        $label = [
            'refunded' => 'disetujui (dana dikembalikan)',
            'continued' => 'dilanjutkan',
            'rejected' => 'ditolak',
        ][$status];

        notify_user($dispute->user_id, 'Sengketa ' . $label,
            'Sengketa pesanan ' . $order->order_number . ' ' . $label . '. Catatan admin: ' . $note,
            'dispute', route('disputes.show', $dispute));

        if ($order->store?->user_id) {
            notify_user($order->store->user_id, 'Sengketa pesanan ' . $label,
                'Sengketa pesanan ' . $order->order_number . ' ' . $label . '. ' .
                ($status === 'refunded' ? 'Komisi pesanan ini dibatalkan.' : 'Status pesanan dikembalikan.'),
                'dispute', route('seller.orders.index'));
        }
    }
}
