@extends('layouts.app')
@section('title', ($payment->method === 'cod' ? 'Pesanan COD ' : 'Pembayaran ') . $payment->code)

@if($payment->method !== 'cod')
@push('head')
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com' }}/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endpush
@endif

@section('content')
@php
  $statusMap = [
    'pending' => ['Menunggu pembayaran', 'bg-sun/15 text-rose', 'clock'],
    'paid' => ['Pembayaran berhasil', 'bg-mint/12 text-mint', 'check-circle-2'],
    'failed' => ['Pembayaran gagal', 'bg-rose/10 text-rose', 'x-circle'],
    'expired' => ['Pembayaran kedaluwarsa', 'bg-navy/8 text-ink/50', 'timer-off'],
    'refunded' => ['Dana dikembalikan', 'bg-grape/10 text-grape', 'undo-2'],
  ];
  [$statusLabel, $statusClass, $statusIcon] = $statusMap[$payment->status] ?? ['Status tidak dikenal', 'bg-navy/8 text-ink/50', 'help-circle'];
  if ($payment->method === 'cod') {
    [$statusLabel, $statusClass, $statusIcon] = ['COD — bayar di tempat', 'bg-sky/10 text-sky', 'truck'];
  }
  $orders = $payment->orders()->with(['store', 'items'])->get();
  $orderSubtotal = (int) $orders->sum('subtotal');
  $orderShipping = (int) $orders->sum('shipping_cost');
@endphp

<div class="max-w-3xl mx-auto">
  <div class="text-center mb-6">
    <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Checkout step 3</div>
    <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-1">{{ $payment->method === 'cod' ? 'Pesanan COD dibuat' : 'Selesaikan pembayaran' }}</h1>
    <p class="text-sm text-ink/50 mt-1">
      @if($payment->method === 'cod')
        Bayar tunai saat barang tiba. Tanpa ongkir.
      @else
        Bayar lewat Midtrans (GoPay, OVO/QRIS, ShopeePay). Status pesanan diperbarui otomatis setelah pembayaran dikonfirmasi.
      @endif
    </p>
    <div class="mt-2 text-[11px] font-bold text-accent">
      {{ $payment->method === 'cod' ? 'COD — bayar di tempat' : 'E-wallet / QRIS' }}
    </div>
  </div>

  <div class="card overflow-hidden">
    {{-- header --}}
    <div class="relative mesh-hero noise p-6 md:p-8 text-white">
      <div class="absolute inset-0 dot-grid opacity-20"></div>
      <div class="relative flex flex-wrap items-start justify-between gap-4">
        <div>
          <div class="text-[10px] uppercase tracking-[.2em] text-white/40 font-bold">Kode pembayaran</div>
          <div class="text-lg font-extrabold text-white mt-1 tracking-wide">{{ $payment->code }}</div>
          <div class="text-[11px] text-white/40 mt-1">{{ $payment->created_at?->format('d M Y, H:i') }} WIB</div>
        </div>
        <span class="chip {{ $statusClass }} bg-white/90 backdrop-blur"><i data-lucide="{{ $statusIcon }}" class="w-3.5 h-3.5"></i>{{ $statusLabel }}</span>
      </div>
      <div class="relative mt-6">
        <div class="text-[10px] uppercase tracking-[.2em] text-white/40 font-bold">{{ $payment->method === 'cod' ? 'Total bayar di tempat' : 'Total pembayaran' }}</div>
        <div class="text-3xl md:text-4xl font-extrabold text-white mt-1">Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</div>
      </div>
    </div>

    <div class="p-5 md:p-7">
      @if($setupIssue && $payment->method !== 'cod')
        <div class="mb-5 rounded-2xl bg-sun/10 border border-sun/25 p-4 text-xs text-rose">
          <div class="flex items-start gap-2.5">
            <i data-lucide="key-round" class="w-4 h-4 shrink-0 mt-0.5"></i>
            <div class="flex-1">
              <div class="font-extrabold text-[13px] text-navy">Midtrans belum siap dipakai</div>
              <p class="mt-1">{{ $setupIssue }}</p>
              <ol class="list-decimal ml-4 mt-2 space-y-1 text-ink/60">
                <li>Ambil <b>Server Key</b> dan <b>Client Key</b> Sandbox dari Dashboard Midtrans.</li>
                <li>Isi di file <code class="rounded bg-white/70 px-1">.env</code> project kamu.</li>
                <li>Jalankan <code class="rounded bg-white/70 px-1">php artisan config:clear</code>, lalu restart <code class="rounded bg-white/70 px-1">php artisan serve</code>.</li>
              </ol>
              <div class="mt-2 rounded-xl bg-white/70 p-2.5 font-mono text-[10px] leading-relaxed text-navy">
                MIDTRANS_SERVER_KEY=SB-Mid-server-...<br>
                MIDTRANS_CLIENT_KEY=SB-Mid-client-...<br>
                MIDTRANS_IS_PRODUCTION=false
              </div>
            </div>
          </div>
        </div>
      @endif

      @if($error && $payment->method !== 'cod')
        <div class="rounded-2xl bg-rose/8 border border-rose/20 p-4 text-sm text-rose flex items-start gap-2.5">
          <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0 mt-0.5"></i>
          <div>Gagal membuat transaksi Midtrans: {{ $error }}</div>
        </div>
      @endif

      {{-- actions --}}
      @if($payment->method === 'cod')
        <div class="rounded-2xl bg-sky/8 border border-sky/20 p-4 flex items-start gap-3">
          <i data-lucide="truck" class="w-5 h-5 text-sky shrink-0 mt-0.5"></i>
          <div class="text-sm">
            <div class="font-extrabold text-navy">Pesanan COD dibuat.</div>
            <p class="text-xs text-ink/55 mt-0.5">Tidak perlu transfer atau upload bukti. Bayar tunai ke kurir saat pesanan tiba. Penjual sudah bisa menyiapkan pesananmu.</p>
          </div>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-navy w-full py-3.5 text-sm mt-4">Lihat pesanan saya <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      @elseif($payment->status === 'pending')
        @if($token)
          <button id="payButton" class="btn btn-primary w-full py-4 text-sm"><i data-lucide="credit-card" class="w-4 h-4"></i>Pilih metode & bayar sekarang</button>
          <p class="text-center text-[11px] text-ink/40 mt-2.5">GoPay, OVO lewat QRIS, dan ShopeePay tersedia di jendela Midtrans.</p>
        @elseif(! $setupIssue)
          <div class="rounded-2xl bg-sun/10 border border-sun/25 p-4 text-xs text-rose">
            Token pembayaran belum tersedia. Periksa konfigurasi <span class="font-bold">MIDTRANS_SERVER_KEY / CLIENT_KEY</span> di file .env, lalu muat ulang halaman.
          </div>
        @endif

        <form method="POST" action="{{ route('checkout.sync', $payment->code) }}" class="mt-3">@csrf
          <button class="btn btn-ghost w-full py-3 text-sm"><i data-lucide="refresh-cw" class="w-4 h-4"></i>Cek status pembayaran</button>
        </form>
        <p class="text-center text-[10px] text-ink/35 mt-2">Berguna saat webhook Midtrans tidak bisa menjangkau localhost.</p>

        @if(! config('midtrans.is_production'))
          <form method="POST" action="{{ route('checkout.simulate', $payment->code) }}" class="mt-3">@csrf
            <button class="btn btn-ghost w-full py-3 text-sm border border-dashed border-sun/50 text-ink/55"><i data-lucide="flask-conical" class="w-4 h-4"></i>Tandai lunas (demo)</button>
          </form>
          <p class="text-center text-[10px] text-ink/35 mt-2">Simulasi Sandbox — tidak memotong uang sungguhan.</p>
        @endif
      @elseif($payment->status === 'paid')
        <div class="rounded-2xl bg-mint/8 border border-mint/20 p-4 flex items-start gap-3">
          <i data-lucide="party-popper" class="w-5 h-5 text-mint shrink-0 mt-0.5"></i>
          <div class="text-sm">
            <div class="font-extrabold text-navy">Pembayaran diterima!</div>
            <p class="text-xs text-ink/55 mt-0.5">Penjual sudah bisa memproses pesananmu. Pantau status pengiriman di halaman pesanan.</p>
          </div>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-navy w-full py-3.5 text-sm mt-4">Lihat pesanan saya <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      @else
        <div class="rounded-2xl bg-navy/5 border border-navy/10 p-4 text-sm text-ink/60">
          Pembayaran berstatus <span class="font-bold text-navy">{{ $payment->status }}</span>. Buat pesanan baru dari keranjang untuk mencoba lagi.
        </div>
        <a href="{{ route('home') }}" class="btn btn-navy w-full py-3.5 text-sm mt-4">Kembali ke marketplace</a>
      @endif

      {{-- orders breakdown --}}
      <div class="mt-6">
        <div class="text-[11px] font-extrabold uppercase tracking-wider text-ink/40 mb-3">Pesanan terpisah per toko</div>
        <div class="space-y-2.5">
          @foreach($orders as $o)
            <div class="rounded-2xl border border-navy/8 p-4">
              <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                  <span class="grid place-items-center w-8 h-8 rounded-lg bg-gradient-to-br from-navy to-navysoft text-white text-[10px] font-extrabold shrink-0">{{ strtoupper(substr($o->store->name, 0, 1)) }}</span>
                  <div class="min-w-0">
                    <div class="text-xs font-extrabold text-navy truncate">{{ $o->store->name }}</div>
                    <div class="text-[10px] text-ink/40">{{ $o->order_number }}</div>
                  </div>
                </div>
                <span class="chip bg-ivory text-ink/50 capitalize">{{ str_replace('_', ' ', $o->status) }}</span>
              </div>
              <div class="mt-2.5 space-y-1 pl-10">
                @foreach($o->items as $it)
                  <div class="flex justify-between gap-3 text-[11px]">
                    <span class="text-ink/55 truncate">
                      {{ $it->product_name }} ×{{ $it->qty }}
                      @if($it->variant)<span class="block text-[10px] font-bold text-accent">Rasa: {{ $it->variant }}</span>@endif
                    </span>
                    <span class="text-navy font-semibold shrink-0">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</span>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <a href="{{ route('orders.index') }}" class="block text-center text-[11px] font-semibold text-ink/40 hover:text-navy mt-5 transition">Lihat semua pesanan</a>
    </div>
  </div>

  @if($token && $payment->status === 'pending' && ! config('midtrans.is_production'))
    <form id="demoFloatForm" method="POST" action="{{ route('checkout.simulate', $payment->code) }}" class="hidden fixed bottom-4 left-4 rounded-2xl border border-dashed border-sun/60 bg-white px-4 py-3 shadow-2xl" style="z-index: 2147483647;">@csrf
      <button type="submit" class="flex items-center gap-2 text-xs font-extrabold text-navy"><i data-lucide="flask-conical" class="w-4 h-4 text-accent"></i>Tandai lunas (demo)</button>
      <div class="text-[10px] text-ink/45 mt-1 ml-6">Setelah barcode muncul, klik untuk simulasi.</div>
    </form>
  @endif
</div>
@endsection

@push('scripts')
<script>
  @if($token && $payment->status === 'pending' && $payment->method !== 'cod')
  const demoFloat = document.getElementById('demoFloatForm');
  let demoTimer = null;

  document.getElementById('payButton')?.addEventListener('click', function () {
    if (typeof snap === 'undefined') { alert('Snap Midtrans belum termuat. Periksa koneksi atau client key.'); return; }
    if (demoFloat) demoTimer = setTimeout(function () { demoFloat.classList.remove('hidden'); }, 2500);

    snap.pay(@json($token), {
      onSuccess: function () { clearTimeout(demoTimer); demoFloat?.classList.add('hidden'); location.reload(); },
      onPending: function () { clearTimeout(demoTimer); demoFloat?.classList.add('hidden'); location.reload(); },
      onError: function () { clearTimeout(demoTimer); demoFloat?.classList.add('hidden'); alert('Pembayaran gagal diproses. Coba lagi.'); },
      onClose: function () { clearTimeout(demoTimer); demoFloat?.classList.add('hidden'); }
    });
  });
  @endif
</script>
@endpush
