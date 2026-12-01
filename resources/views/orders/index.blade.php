@extends('layouts.app')
@section('title', 'Pesanan saya — Snackin')

@section('content')
@php
  $statusLabel = \App\Models\Order::STATUS_LABELS;
  $statusTone = [
    'waiting_payment' => 'bg-sun/20 text-rose',
    'paid' => 'bg-sky/10 text-sky',
    'processing' => 'bg-grape/10 text-grape',
    'shipped' => 'bg-sky/10 text-sky',
    'completed' => 'bg-mint/10 text-mint',
    'cancelled' => 'bg-navy/8 text-ink/45',
    'disputed' => 'bg-rose/10 text-rose',
  ];
  $reviewable = \App\Models\Order::REVIEWABLE_STATUSES;
@endphp

{{-- Dashboard pembeli --}}
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy via-navysoft to-accent p-5 text-white shadow-card md:p-6">
  <div class="pointer-events-none absolute inset-0 dot-grid opacity-20"></div>
  <div class="pointer-events-none absolute -right-12 -top-16 h-44 w-44 rounded-full bg-white/15 blur-2xl"></div>

  <div class="relative flex items-start gap-3">
    <a href="{{ route('home') }}" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/15 text-white ring-1 ring-white/25 transition hover:bg-white/25" aria-label="Kembali">
      <i data-lucide="arrow-left" class="w-4 h-4"></i>
    </a>
    <div class="min-w-0 flex-1">
      <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-white/65">Dashboard pembeli</div>
      <h1 class="mt-1 truncate text-xl font-extrabold md:text-3xl">Halo, {{ auth()->user()->name }}</h1>
      <p class="mt-0.5 truncate text-[11px] text-white/70">{{ auth()->user()->email }}</p>
    </div>
    <a href="{{ route('cart.index') }}" class="relative grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25 transition hover:bg-white/25" aria-label="Keranjang">
      <i data-lucide="shopping-cart" class="w-4 h-4"></i>
      @if($cartCount ?? false)
        <span class="absolute -right-1 -top-1 min-w-[17px] h-[17px] px-1 grid place-items-center rounded-full bg-white text-[9px] font-extrabold text-navy ring-2 ring-navy">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
      @endif
    </a>
  </div>

  <div class="relative mt-4 grid grid-cols-2 gap-2">
    @foreach([
      ['star', 'Ulasan', route('reviews.index')],
      ['message-circle', 'Pesan', route('chat')],
    ] as [$icon, $label, $href])
      <a href="{{ $href }}" class="flex flex-col items-center gap-1.5 rounded-2xl bg-white/10 px-2 py-2.5 text-center ring-1 ring-white/15 transition hover:bg-white/20">
        <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
        <span class="text-[9px] font-bold text-white/85">{{ $label }}</span>
      </a>
    @endforeach
  </div>
</section>

<div class="mt-4 flex items-center justify-between gap-3">
  <div>
    <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-accent">Akun saya</div>
    <h2 class="mt-0.5 text-lg font-extrabold text-navy md:text-2xl">Pesanan saya</h2>
  </div>
  <span class="chip bg-sandsoft text-accent"><i data-lucide="package" class="w-3 h-3"></i>{{ $total }} total</span>
</div>

<form method="GET" action="{{ route('orders.index') }}" class="mt-4 flex items-center gap-2 rounded-full border border-accent/30 bg-white py-1.5 pl-4 pr-1.5 shadow-card focus-within:border-accent">
  <i data-lucide="search" class="w-4 h-4 shrink-0 text-accent"></i>
  <input name="q" value="{{ $q }}" placeholder="Cari pesanan Anda" class="min-w-0 flex-1 bg-transparent py-1.5 text-xs outline-none placeholder:text-ink/40">
  <button class="btn btn-primary px-4 py-2 text-[11px]">Cari</button>
</form>

@forelse($orders as $o)
  @php
    $latestEvent = $o->events->first();
    $latestTime = $latestEvent?->created_at ?? $o->shipment?->shipped_at ?? $o->updated_at;
    $latestText = $latestEvent?->description ?? ($o->shipment ? 'Paket diserahkan ke kurir' : 'Status pesanan diperbarui');
    $image = $o->items->first()?->product?->image_url;
  @endphp
  <article class="card mt-4 overflow-hidden">
    {{-- Toko + status --}}
    <a href="{{ route('orders.show', $o) }}" class="flex flex-wrap items-center gap-2.5 border-b border-navy/5 bg-sandsoft/60 px-4 py-3">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-navysoft to-navy text-xs font-extrabold text-white">{{ strtoupper(substr($o->store->name ?? 'S', 0, 1)) }}</span>
      <div class="min-w-0 flex-1">
        <div class="flex items-center gap-1.5 truncate text-xs font-extrabold text-navy">
          {{ $o->store->name ?? 'Toko Snackin' }}
        </div>
        <div class="text-[10px] text-ink/40">{{ $o->order_number }} · {{ $o->created_at?->format('d M Y, H:i') }}</div>
      </div>
      <span class="chip {{ $statusTone[$o->status] ?? 'bg-navy/8 text-ink/50' }}">{{ $statusLabel[$o->status] ?? $o->status }}</span>
    </a>

    {{-- Lacak terbaru --}}
    <div class="mx-4 mt-3 flex items-start gap-2.5 rounded-xl border border-sky/15 bg-sky/5 px-3 py-2.5">
      <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-sky/15 text-sky"><i data-lucide="truck" class="w-3.5 h-3.5"></i></span>
      <div class="min-w-0">
        <div class="text-[10px] font-extrabold text-navy">{{ $latestTime?->format('H:i') ?? '--:--' }} · {{ $latestText }}</div>
        @if($o->shipment)
          <div class="mt-0.5 text-[10px] text-ink/45">{{ $o->shipment->courier }} · Resi {{ $o->shipment->tracking_number }}</div>
        @endif
      </div>
    </div>

    {{-- Produk --}}
    <div class="px-4 py-3">
      <div class="flex gap-3">
        <a href="{{ route('orders.show', $o) }}" class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-sandsoft">
          @if($image)<img src="{{ $image }}" alt="{{ $o->items->first()->product_name }}" class="h-full w-full object-cover">@else<div class="grid h-full w-full place-items-center text-accent/50"><i data-lucide="cookie" class="w-6 h-6"></i></div>@endif
        </a>
        <div class="min-w-0 flex-1">
          <a href="{{ route('orders.show', $o) }}" class="line-2 text-xs font-bold leading-snug text-navy">{{ $o->items->first()->product_name }}</a>
          <div class="mt-0.5 text-[10px] text-ink/45">Rasa: <span class="font-bold text-ink/60">{{ $o->items->first()->variant ?: 'Standar' }}</span></div>
          <div class="mt-1 text-[11px] text-ink/55">{{ rupiah($o->items->first()->price) }} × {{ $o->items->first()->qty }}</div>
        </div>
        <div class="shrink-0 text-right">
          <div class="text-xs font-extrabold text-navy">{{ rupiah($o->items->first()->subtotal) }}</div>
          @if($o->items->count() > 1)
            <a href="{{ route('orders.show', $o) }}" class="mt-1 inline-block text-[10px] font-bold text-accent">+{{ $o->items->count() - 1 }} lainnya</a>
          @endif
        </div>
      </div>

      <div class="mt-3 flex items-center justify-between border-t border-navy/5 pt-3">
        <span class="flex items-center gap-1 text-[10px] text-ink/45"><i data-lucide="map-pin" class="w-3 h-3"></i>{{ $o->recipient }}</span>
        <span class="text-[11px] text-ink/45">Total <span class="ml-1 text-sm font-extrabold text-rose">{{ rupiah($o->total) }}</span></span>
      </div>
    </div>

    {{-- Aksi --}}
    <div class="flex flex-wrap items-center justify-end gap-2 border-t border-navy/5 bg-sandsoft/40 px-4 py-3">
      <a href="{{ route('orders.show', $o) }}" class="btn btn-ghost px-3.5 py-2 text-[10px]"><i data-lucide="eye" class="w-3.5 h-3.5"></i>Lihat detail</a>

      @if($o->status === 'waiting_payment' && $o->payment)
        <form method="POST" action="{{ route('orders.cancel', $o) }}">@csrf
          <button class="btn btn-ghost px-3.5 py-2 text-[10px] text-rose"><i data-lucide="x-circle" class="w-3.5 h-3.5"></i>Batalkan</button>
        </form>
        <a href="{{ route('checkout.pay', $o->payment->code) }}" class="btn btn-primary px-3.5 py-2 text-[10px]"><i data-lucide="credit-card" class="w-3.5 h-3.5"></i>Bayar sekarang</a>
      @endif

      @if($o->status === 'shipped')
        <a href="{{ route('orders.show', $o) }}#pelacakan" class="btn btn-ghost px-3.5 py-2 text-[10px]"><i data-lucide="navigation" class="w-3.5 h-3.5"></i>Lacak</a>
        <form method="POST" action="{{ route('orders.complete', $o) }}">@csrf
          <button class="btn btn-navy px-3.5 py-2 text-[10px]"><i data-lucide="package-check" class="w-3.5 h-3.5"></i>Pesanan diterima</button>
        </form>
      @endif

      @if(in_array($o->status, $reviewable))
        <a href="{{ route('orders.show', $o) }}#ulasan" class="btn btn-ghost px-3.5 py-2 text-[10px]"><i data-lucide="star" class="w-3.5 h-3.5"></i>Beri ulasan</a>
      @endif
    </div>
  </article>
@empty
  <div class="card mt-5 p-12 text-center">
    <div class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-sandsoft text-accent"><i data-lucide="package-open" class="w-7 h-7"></i></div>
    <h2 class="mt-4 text-lg font-extrabold text-navy">Belum ada pesanan</h2>
    <p class="mx-auto mt-1.5 max-w-sm text-xs text-ink/50">Semua pesanan yang kamu buat akan muncul di sini.</p>
    <a href="{{ route('home') }}#katalog" class="btn btn-primary mt-5 px-5 py-2.5 text-xs">Mulai belanja</a>
  </div>
@endforelse

@if($orders->hasPages())
  <div class="mt-6">{{ $orders->links() }}</div>
@endif

{{-- Rekomendasi --}}
<section class="mt-10">
  <div class="mb-3 flex items-end justify-between gap-3">
    <div>
      <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-accent">Rekomendasi</div>
      <h2 class="mt-1 text-lg font-extrabold text-navy md:text-2xl">Mungkin Kamu Suka</h2>
    </div>
    <a href="{{ route('home') }}#katalog" class="text-[10px] font-bold text-accent">Lihat semua</a>
  </div>
  <div class="grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-5">
    @foreach($recommendations as $p)
      @include('partials.card', ['p' => $p])
    @endforeach
  </div>
</section>
@endsection
