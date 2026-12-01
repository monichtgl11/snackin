<?php

namespace App\Http\Controllers;

use App\Http\Requests\OpenDisputeRequest;
use App\Models\Dispute;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisputeController extends Controller
{
    public function index(Request $r)
    {
        $disputes = Dispute::with(['order.items', 'store'])
            ->where('user_id', $r->user()->id)
            ->latest()
            ->paginate(10);

        return view('disputes.index', compact('disputes'));
    }

    public function create(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id, 403);
        $this->authorize('dispute', $order);

        return view('disputes.create', compact('order'));
    }

    public function store(OpenDisputeRequest $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id, 403);
        $this->authorize('dispute', $order);

        $data = $r->validated();
        $evidence = $r->hasFile('evidence')
            ? $r->file('evidence')->store('disputes', 'public')
            : null;

        $dispute = DB::transaction(function () use ($order, $data, $evidence) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);

            abort_unless(
                in_array($locked->status, ['paid', 'processing', 'shipped', 'completed'], true),
                422,
                'Status pesanan ini tidak bisa diajukan sengketa.'
            );
            abort_unless(! $locked->dispute()->exists(), 422, 'Pesanan ini sudah memiliki sengketa.');

            $dispute = Dispute::create([
                'order_id' => $locked->id,
                'user_id' => $locked->user_id,
                'store_id' => $locked->store_id,
                'reason' => $data['reason'],
                'evidence' => $evidence,
                'previous_status' => $locked->status,
                'status' => 'open',
            ]);

            $locked->update(['status' => 'disputed']);

            notify_role('admin', 'Sengketa baru',
                'Pesanan ' . $locked->order_number . ' dari toko ' . ($locked->store?->name ?? '—') . ' diajukan ke sengketa.',
                'dispute', route('admin.disputes.show', $dispute));

            if ($locked->store?->user_id) {
                notify_user($locked->store->user_id, 'Sengketa pesanan',
                    'Pembeli mengajukan sengketa untuk pesanan ' . $locked->order_number . '. Admin akan menindaklanjuti.',
                    'dispute', route('seller.orders.index'));
            }

            return $dispute;
        });

        return redirect()->route('disputes.show', $dispute)
            ->with('ok', 'Sengketa berhasil dikirim. Admin akan meninjau laporanmu.');
    }

    public function show(Request $r, Dispute $dispute)
    {
        $this->authorize('view', $dispute);
        $dispute->load(['order.items', 'store', 'user']);

        return view('disputes.show', compact('dispute'));
    }
}
