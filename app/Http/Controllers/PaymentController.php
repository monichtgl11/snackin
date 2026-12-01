<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentNotification;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function notification(Request $r, PaymentService $svc)
    {
        $p = $r->json()->all() ?: $r->all();
        $valid = $svc->validSignature($p);
        $payment = Payment::where('code', $p['order_id'] ?? '')->first();

        PaymentNotification::create(['payment_id' => $payment?->id, 'signature_valid' => $valid, 'payload' => $p]);

        if (!$valid || !$payment) {
            return response()->json(['message' => 'invalid'], 403);
        }
        // cek nominal agar tidak bisa dimanipulasi
        if ((int) floatval($p['gross_amount']) !== (int) $payment->gross_amount) {
            return response()->json(['message' => 'amount mismatch'], 422);
        }
        $svc->apply($payment, $p);
        return response()->json(['message' => 'ok']);
    }
}
