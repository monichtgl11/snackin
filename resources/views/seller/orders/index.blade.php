@extends('layouts.panel')
@section('title', 'Pesanan masuk')
@section('eyebrow', 'Seller workspace')
@section('heading', 'Pesanan masuk')

@section('content')
@php
  $meta = [
    'paid' => ['Perlu diproses', 'bg-sky/10 text-sky', 'wallet'],
    'processing' => ['Siap dikirim', 'bg-grape/10 text-grape', 'package'],
    'shipped' => ['Dikirim', 'bg-sky/10 text-sky', 'truck'],
    'completed' => ['Selesai', 'bg-mint/10 text-mint', 'check-circle-2'],
    'cancelled' => ['Dibatalkan', 'bg-rose/10 text-rose', 'x-circle'],
  ];
@endphp

<div class="mb-5">
  <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Isolasi data</div>
  <p class="text-xs text-ink/50 mt-1">Hanya pesanan toko kamu yang tampil. Data pribadi pembeli lain tidak bisa diakses penjual lain.</p>
</div>

@forelse($orders as $o)
  @php [$label, $cls, $ic] = $meta[$o->status] ?? ['Status', 'bg-navy/8 text-ink/50', 'help-circle']; @endphp
  <article class="card overflow-hidden mb-4">
    <div class="flex flex-wrap items-center gap-3 px-5 py-3.5 bg-ivory/60 border-b border-navy/5">
      <span class="grid place-items-center w-9 h-9 rounded-xl bg-navy text-white"><i data-lucide="receipt" class="w-4 h-4"></i></span>
      <div class="min-w-0 flex-1">
        <div class="text-xs font-extrabold text-navy">{{ $o->order_number }}</div>
        <div class="text-[10px] text-ink/35">{{ $o->created_at?->format('d M Y, H:i') }} · Rp {{ number_format($o->total, 0, ',', '.') }}</div>
      </div>
      <span class="chip {{ $cls }}"><i data-lucide="{{ $ic }}" class="w-3 h-3"></i>{{ $label }}</span>
    </div>

    <div class="grid md:grid-cols-2 gap-5 p-5">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-wider text-ink/35 mb-2">Item pesanan</div>
        <div class="space-y-2">
          @foreach($o->items as $it)
            <div class="flex items-center justify-between gap-3 text-[11px]">
              <span class="text-ink/60 truncate">
                {{ $it->product_name }} <span class="text-ink/30">×{{ $it->qty }}</span>
                @if($it->variant)<span class="block text-[10px] font-bold text-accent">Rasa: {{ $it->variant }}</span>@endif
              </span>
              <span class="font-bold text-navy shrink-0">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</span>
            </div>
          @endforeach
        </div>
        <div class="mt-3 pt-3 border-t border-navy/5 flex justify-between text-xs font-extrabold text-navy">
          <span>Total</span><span>Rp {{ number_format($o->total, 0, ',', '.') }}</span>
        </div>
      </div>

      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-wider text-ink/35 mb-2">Penerima & alamat</div>
        <div class="rounded-xl bg-ivory p-3 text-[11px] text-ink/60 leading-relaxed">
          <div class="font-bold text-navy">{{ $o->recipient }} · {{ $o->phone }}</div>
          <div class="mt-0.5">{{ $o->shipping_address }}</div>
          @if($o->note)<div class="mt-1 text-ink/40">Catatan: {{ $o->note }}</div>@endif
        </div>

        @if($o->shipment)
          <div class="mt-2.5 rounded-xl border border-navy/8 p-3 text-[11px] flex flex-wrap items-center gap-2">
            <i data-lucide="truck" class="w-3.5 h-3.5 text-sky"></i>
            <span class="font-bold text-navy">{{ $o->shipment->courier }}</span>
            <span class="text-ink/30">·</span>
            <span class="text-ink/55">Resi {{ $o->shipment->tracking_number }}</span>
            <span class="chip bg-sky/10 text-sky ml-auto">{{ $o->shipment->status }}</span>
          </div>
        @endif
      </div>
    </div>

    {{-- actions --}}
    @if(in_array($o->status, ['paid', 'processing']))
      <div class="px-5 py-3.5 border-t border-navy/5 bg-ivory/40">
        <form method="POST" action="{{ route('seller.orders.update', $o) }}" class="flex flex-wrap items-end gap-2.5">@csrf
          @if($o->status === 'paid')
            <div class="flex-1 min-w-0 text-[11px] text-ink/45">Pembayaran sudah diverifikasi. Klik proses untuk menyiapkan pengiriman.</div>
            <button class="btn btn-primary text-xs px-5 py-2.5"><i data-lucide="play" class="w-3.5 h-3.5"></i>Proses pesanan</button>
          @else
            <div class="w-full sm:w-44">
              <label class="text-[10px] font-bold uppercase tracking-wider text-ink/35 mb-1 block">Kurir</label>
              <input name="courier" placeholder="JNE / J&T / SiCepat" class="field !py-2 text-xs" required>
            </div>
            <div class="w-full sm:w-52 flex-1">
              <label class="text-[10px] font-bold uppercase tracking-wider text-ink/35 mb-1 block">Nomor resi</label>
              <input name="tracking_number" placeholder="No. resi" class="field !py-2 text-xs" required>
            </div>
            <button class="btn btn-primary text-xs px-5 py-2.5"><i data-lucide="truck" class="w-3.5 h-3.5"></i>Kirim pesanan</button>
          @endif
        </form>
      </div>
    @endif
  </article>
@empty
  <div class="card p-12 md:p-16 text-center">
    <div class="w-20 h-20 rounded-4xl bg-gradient-to-br from-sandsoft to-sand grid place-items-center mx-auto text-navy/40"><i data-lucide="inbox" class="w-9 h-9"></i></div>
    <h2 class="text-xl font-extrabold text-navy mt-5">Belum ada pesanan masuk</h2>
    <p class="text-sm text-ink/50 mt-1.5 max-w-sm mx-auto">Pesanan muncul setelah pembeli menyelesaikan checkout.</p>
  </div>
@endforelse

<div class="mt-6">{{ $orders->links() }}</div>
@endsection
