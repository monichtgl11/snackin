@extends('layouts.app')
@section('title', 'Detail pesanan ' . $order->order_number . ' — Snackin')

@section('content')
@php
  $statusLabel = \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status;
  $statusTone = [
    'waiting_payment' => 'bg-sun/20 text-rose', 'paid' => 'bg-sky/10 text-sky',
    'processing' => 'bg-grape/10 text-grape', 'shipped' => 'bg-sky/10 text-sky',
    'completed' => 'bg-mint/10 text-mint', 'cancelled' => 'bg-navy/8 text-ink/45',
    'disputed' => 'bg-rose/10 text-rose',
  ][$order->status] ?? 'bg-navy/8 text-ink/50';
  $reviewable = \App\Models\Order::REVIEWABLE_STATUSES;
  $methodLabel = [
    'cod' => 'COD — bayar di tempat',
    'ewallet' => 'E-wallet — GoPay / OVO / QRIS / ShopeePay',
    'gopay' => 'GoPay',
    'shopeepay' => 'ShopeePay',
    'qris' => 'QRIS — termasuk OVO',
  ];
  $toneClass = [
    'accent' => 'bg-accent text-white', 'mint' => 'bg-mint text-white',
    'sky' => 'bg-sky text-white', 'rose' => 'bg-rose text-white',
  ];
@endphp

<div class="flex items-start gap-3">
  <a href="{{ route('orders.index') }}" class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-navy/10 bg-white text-navy transition hover:border-accent/40 hover:text-accent" aria-label="Kembali"><i data-lucide="arrow-left" class="w-4 h-4"></i></a>
  <div class="min-w-0 flex-1">
    <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-accent">Detail pesanan</div>
    <h1 class="mt-1 text-xl font-extrabold text-navy md:text-2xl">{{ $order->order_number }}</h1>
    <p class="mt-0.5 text-[11px] text-ink/45">{{ $order->created_at?->format('d M Y, H:i') }} · {{ $order->store->name }}</p>
  </div>
  <span class="chip {{ $statusTone }}">{{ $statusLabel }}</span>
</div>

<div class="mt-5 grid gap-4 lg:grid-cols-[1.25fr_.75fr] lg:items-start">
  <div class="space-y-4">
    {{-- Timeline --}}
    <section id="pelacakan" class="card p-4 md:p-5">
      <div class="flex items-center gap-2">
        <span class="grid h-8 w-8 place-items-center rounded-xl bg-sky/10 text-sky"><i data-lucide="route" class="w-4 h-4"></i></span>
        <div>
          <h2 class="text-sm font-extrabold text-navy">Pelacakan pesanan</h2>
          <p class="text-[10px] text-ink/45">Riwayat status dan pengiriman</p>
        </div>
      </div>

      <div class="mt-4 space-y-0">
        @forelse($timeline as $i => $event)
          <div class="flex gap-3">
            <div class="flex flex-col items-center">
              <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full {{ $toneClass[$event['tone']] ?? $toneClass['accent'] }}"><i data-lucide="{{ $event['icon'] }}" class="w-3.5 h-3.5"></i></span>
              @if($i < $timeline->count() - 1)<span class="my-1 w-px flex-1 bg-navy/10"></span>@endif
            </div>
            <div class="min-w-0 flex-1 pb-5">
              <div class="flex flex-wrap items-baseline justify-between gap-2">
                <div class="text-xs font-extrabold text-navy">{{ $event['title'] }}</div>
                <div class="text-[10px] tabular-nums text-ink/40">{{ $event['time']?->format('d M Y, H:i') }}</div>
              </div>
              @if($event['description'])<p class="mt-0.5 text-[11px] text-ink/50">{{ $event['description'] }}</p>@endif
              @if($i === $timeline->count() - 1)<span class="mt-1.5 inline-block rounded-full bg-accent/10 px-2 py-0.5 text-[9px] font-extrabold text-accent">Status terkini</span>@endif
            </div>
          </div>
        @empty
          <p class="py-6 text-center text-xs text-ink/45">Belum ada riwayat pelacakan.</p>
        @endforelse
      </div>
    </section>

    {{-- Produk --}}
    <section class="card p-4 md:p-5">
      <h2 class="text-sm font-extrabold text-navy">Produk pesanan</h2>
      <div class="mt-3 space-y-3">
        @foreach($order->items as $it)
          <div class="flex gap-3">
            <a href="{{ $it->product ? route('product.show', $it->product) : '#' }}" class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-sandsoft">
              @if($it->product?->image_url)<img src="{{ $it->product->image_url }}" alt="{{ $it->product_name }}" class="h-full w-full object-cover">@else<div class="grid h-full w-full place-items-center text-accent/50"><i data-lucide="cookie" class="w-6 h-6"></i></div>@endif
            </a>
            <div class="min-w-0 flex-1">
              <div class="text-xs font-bold text-navy">{{ $it->product_name }}</div>
              <div class="mt-0.5 text-[10px] text-ink/45">Rasa: <span class="font-bold text-ink/60">{{ $it->variant ?: 'Standar' }}</span></div>
              <div class="mt-1 text-[11px] text-ink/55">{{ rupiah($it->price) }} × {{ $it->qty }}</div>
            </div>
            <div class="shrink-0 text-xs font-extrabold text-navy">{{ rupiah($it->subtotal) }}</div>
          </div>
        @endforeach
      </div>
    </section>

    {{-- Ulasan --}}
    @if(in_array($order->status, $reviewable))
      <section id="ulasan" class="card p-4 md:p-5">
        <div class="flex items-center gap-2">
          <span class="grid h-8 w-8 place-items-center rounded-xl bg-sun/20 text-rose"><i data-lucide="star" class="w-4 h-4"></i></span>
          <div><h2 class="text-sm font-extrabold text-navy">Beri ulasan</h2><p class="text-[10px] text-ink/45">Bagikan pengalamanmu tentang camilan ini.</p></div>
        </div>
        <div class="mt-4 space-y-4">
          @foreach($order->items as $it)
            @continue(! $it->product_id)
            @php $reviewed = \App\Models\Review::where(['user_id' => auth()->id(), 'product_id' => $it->product_id, 'order_id' => $order->id])->first(); @endphp
            @if($reviewed)
              <div class="flex flex-wrap items-center gap-2 rounded-xl bg-mint/10 px-3 py-2.5 text-[11px]">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-mint"></i>
                <span class="font-bold text-navy">{{ $it->product_name }}</span> sudah diulas
                <span class="ml-auto">@include('partials.stars', ['rating' => $reviewed->rating, 'size' => 'w-3 h-3'])</span>
              </div>
            @else
              <form method="POST" action="{{ route('orders.review', $order) }}" enctype="multipart/form-data" class="rounded-xl border border-navy/8 bg-sandsoft/40 p-3 space-y-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $it->product_id }}">
                <div class="text-[11px] font-bold text-navy">Ulas {{ $it->product_name }}</div>
                @include('partials.star-picker', ['name' => 'rating', 'value' => 5, 'size' => 'w-7 h-7'])
                <input name="comment" maxlength="500" placeholder="Tulis ulasanmu…" class="field !py-2 text-xs">
                @include('partials.review-photo')
                <div class="flex justify-end"><button class="btn btn-navy px-4 py-2 text-[10px]"><i data-lucide="send" class="w-3.5 h-3.5"></i>Kirim ulasan</button></div>
                @error('rating')<p class="text-[11px] text-rose">{{ $message }}</p>@enderror
              </form>
            @endif
          @endforeach
        </div>
      </section>
    @endif
  </div>

  {{-- Ringkasan --}}
  <div class="space-y-4">
    <section class="card p-4 md:p-5">
      <h2 class="text-sm font-extrabold text-navy">Ringkasan belanja</h2>
      <div class="mt-3 space-y-2 text-xs">
        <div class="flex justify-between"><span class="text-ink/45">Subtotal</span><span class="font-bold text-navy">{{ rupiah($order->subtotal) }}</span></div>
        <div class="flex justify-between"><span class="text-ink/45">Ongkir</span><span class="font-bold text-mint">Gratis</span></div>
        @if($order->payment?->discount_amount)
          <div class="flex justify-between"><span class="text-ink/45">Diskon</span><span class="font-bold text-mint">-{{ rupiah($order->payment->discount_amount + ($order->payment->shipping_discount_amount ?? 0)) }}</span></div>
        @endif
        <div class="flex justify-between border-t border-navy/5 pt-2.5"><span class="font-bold text-navy">Total</span><span class="text-base font-extrabold text-rose">{{ rupiah($order->total) }}</span></div>
      </div>
      @if($order->payment)
        <div class="mt-3 rounded-xl bg-sandsoft px-3 py-2.5 text-[10px] text-ink/50">
          <div class="flex justify-between"><span>Metode</span><span class="font-bold text-navy text-right">{{ $methodLabel[$order->payment->method] ?? strtoupper((string) $order->payment->method) }}</span></div>
          <div class="mt-1 flex justify-between"><span>Kode bayar</span><span class="font-bold text-navy">{{ $order->payment->code }}</span></div>
        </div>
      @endif
    </section>

    <section class="card p-4 md:p-5">
      <h2 class="text-sm font-extrabold text-navy">Alamat pengiriman</h2>
      <p class="mt-2 text-[11px] leading-relaxed text-ink/55"><span class="font-bold text-navy">{{ $order->recipient }}</span> · {{ $order->phone }}<br>{{ $order->shipping_address }}</p>
      @if($order->note)<p class="mt-2 rounded-xl bg-sandsoft px-3 py-2 text-[10px] text-ink/50">Catatan: {{ $order->note }}</p>@endif
    </section>

    @if($order->shipment)
      <section class="card p-4 md:p-5">
        <h2 class="text-sm font-extrabold text-navy">Info pengiriman</h2>
        <div class="mt-2 space-y-1.5 text-[11px] text-ink/55">
          <div>Kurir: <span class="font-bold text-navy">{{ $order->shipment->courier }}</span></div>
          <div>No. resi: <span class="font-bold text-navy">{{ $order->shipment->tracking_number }}</span></div>
          <div>Status: <span class="font-bold text-navy">{{ $order->shipment->status }}</span></div>
        </div>
      </section>
    @endif

    <div class="space-y-2">
      @if($order->status === 'waiting_payment' && $order->payment)
        <a href="{{ route('checkout.pay', $order->payment->code) }}" class="btn btn-primary w-full py-3 text-xs"><i data-lucide="credit-card" class="w-4 h-4"></i>Bayar sekarang</a>
        <form method="POST" action="{{ route('orders.cancel', $order) }}">@csrf
          <button class="btn btn-ghost w-full py-3 text-xs text-rose"><i data-lucide="x-circle" class="w-4 h-4"></i>Batalkan pesanan</button>
        </form>
      @endif
      @if($order->status === 'shipped')
        <form method="POST" action="{{ route('orders.complete', $order) }}">@csrf
          <button class="btn btn-navy w-full py-3 text-xs"><i data-lucide="package-check" class="w-4 h-4"></i>Pesanan diterima</button>
        </form>
      @endif
    </div>
  </div>
</div>

<section class="mt-10">
  <div class="mb-3 flex items-end justify-between gap-3">
    <div><div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-accent">Rekomendasi</div><h2 class="mt-1 text-lg font-extrabold text-navy md:text-2xl">Mungkin Kamu Suka</h2></div>
    <a href="{{ route('home') }}#katalog" class="text-[10px] font-bold text-accent">Lihat semua</a>
  </div>
  <div class="grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-5">
    @foreach($recommendations as $p) @include('partials.card', ['p' => $p]) @endforeach
  </div>
</section>
@endsection
