@extends('layouts.panel')
@section('title', 'Ringkasan toko')
@section('eyebrow', 'Seller workspace')
@section('heading', $store->name)

@section('content')
@php
  $sold = (int) $store->products()->sum('sold_count');
  $max = max(1, (float) $daily->max('t'));
  $statusStyle = match($store->status) {
    'approved' => 'bg-mint/10 text-mint', 'pending' => 'bg-sun/15 text-rose', default => 'bg-rose/10 text-rose',
  };
@endphp

{{-- status --}}
<div class="flex flex-wrap items-center gap-3 rounded-2xl border border-navy/8 bg-white p-4 mb-5">
  <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-accent2 to-accent text-white font-extrabold shrink-0">{{ strtoupper(substr($store->name, 0, 1)) }}</span>
  <div class="min-w-0 flex-1">
    <div class="text-sm font-extrabold text-navy flex items-center gap-1.5">
      <span class="truncate">{{ $store->name }}</span>
      @if($store->status === 'approved')<i data-lucide="badge-check" class="w-4 h-4 text-sky shrink-0"></i>@endif
    </div>
    <div class="text-[11px] text-ink/45 flex items-center gap-1.5 mt-0.5"><i data-lucide="map-pin" class="w-3 h-3"></i>{{ $store->city ?? 'Lokasi belum diisi' }} · {{ $store->products()->count() }} produk</div>
  </div>
  <span class="chip {{ $statusStyle }} capitalize"><i data-lucide="{{ $store->status === 'approved' ? 'check-circle-2' : 'clock' }}" class="w-3.5 h-3.5"></i>{{ $store->status }}</span>
  @if($store->status === 'approved')
    <a href="{{ route('store.show', $store) }}" class="btn btn-ghost text-[11px] px-3 py-2"><i data-lucide="external-link" class="w-3.5 h-3.5"></i>Halaman toko</a>
  @endif
</div>

@if($store->status !== 'approved')
  <div class="mb-5 flex items-start gap-3 rounded-2xl border border-sun/25 bg-sun/10 px-4 py-3 text-sm text-navy">
    <i data-lucide="clock" class="w-5 h-5 text-rose shrink-0 mt-0.5"></i>
    <div>
      <div class="font-extrabold">Toko masih menunggu verifikasi admin.</div>
      <p class="text-xs text-ink/55 mt-0.5">Kamu belum bisa menambah produk. Tunggu persetujuan admin, lalu unggah produk pertamamu.</p>
    </div>
  </div>
@endif

{{-- stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
  @foreach([
    ['Total pesanan', $orderCount, 'shopping-bag', 'bg-sky/10 text-sky'],
    ['Total produk', $productCount, 'box', 'bg-grape/10 text-grape'],
    ['Pendapatan bersih', 'Rp '.number_format($revenue, 0, ',', '.'), 'wallet', 'bg-mint/10 text-mint'],
    ['Produk terjual', number_format($sold, 0, ',', '.'), 'trending-up', 'bg-accent/10 text-accent'],
  ] as [$label, $value, $icon, $style])
    <div class="card p-4 md:p-5 card-hover">
      <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
          <div class="text-[10.5px] md:text-xs font-bold text-ink/45 truncate">{{ $label }}</div>
          <div class="text-base md:text-2xl font-extrabold text-navy mt-1 leading-tight truncate">{{ $value }}</div>
        </div>
        <span class="grid place-items-center w-9 h-9 rounded-xl {{ $style }} shrink-0"><i data-lucide="{{ $icon }}" class="w-[18px] h-[18px]"></i></span>
      </div>
    </div>
  @endforeach
</div>

{{-- chart --}}
<section class="card p-5 md:p-6 mt-5">
  <div class="flex items-start justify-between gap-3">
    <div>
      <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">14 hari terakhir</div>
      <h2 class="font-extrabold text-navy mt-0.5">Penjualan toko</h2>
    </div>
    <span class="grid place-items-center w-9 h-9 rounded-xl bg-accent/10 text-accent"><i data-lucide="bar-chart-3" class="w-[18px] h-[18px]"></i></span>
  </div>
  <div class="mt-6 flex items-end gap-1.5 h-36 sm:h-44">
    @forelse($daily as $d)
      @php $h = max(5, round($d->t / $max * 100)); @endphp
      <div class="group flex-1 flex flex-col items-center justify-end h-full gap-1.5">
        <div class="w-full relative flex-1 flex items-end">
          <div class="w-full rounded-t-md bg-gradient-to-t from-accent2 to-accent group-hover:from-mint group-hover:to-sky transition-all duration-300" style="height: {{ $h }}%"></div>
          <div class="hidden group-hover:block absolute bottom-full mb-1 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-lg bg-navy px-2 py-1 text-[9px] font-bold text-white z-10">Rp {{ number_format($d->t, 0, ',', '.') }}</div>
        </div>
        <span class="text-[8px] text-ink/35 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($d->d)->format('d/m') }}</span>
      </div>
    @empty
      <div class="w-full h-full grid place-items-center text-center">
        <div>
          <i data-lucide="line-chart" class="w-7 h-7 text-ink/20 mx-auto"></i>
          <p class="text-xs text-ink/40 mt-2">Belum ada penjualan. Penjualan muncul setelah pembayaran berhasil.</p>
        </div>
      </div>
    @endforelse
  </div>
</section>

{{-- tables --}}
<div class="grid lg:grid-cols-2 gap-4 md:gap-5 mt-5">
  <section class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Aktivitas</div>
        <h2 class="font-extrabold text-navy mt-0.5">Pesanan terbaru</h2>
      </div>
      <a href="{{ route('seller.orders.index') }}" class="text-[11px] font-extrabold text-accent hover:underline">Lihat semua</a>
    </div>
    @forelse($recent as $o)
      <div class="px-5 py-3 flex items-center gap-3 border-b border-navy/5 last:border-0">
        <span class="grid place-items-center w-8 h-8 rounded-lg bg-ivory text-ink/45"><i data-lucide="package" class="w-3.5 h-3.5"></i></span>
        <div class="min-w-0 flex-1">
          <div class="text-[11px] font-bold text-navy truncate">{{ $o->order_number }}</div>
          <div class="text-[10px] text-ink/35">{{ $o->created_at?->diffForHumans() }} · {{ $o->items->sum('qty') }} item</div>
        </div>
        <span class="text-[11px] font-extrabold text-navy shrink-0">Rp {{ number_format($o->total, 0, ',', '.') }}</span>
        <span class="chip bg-navy/5 text-ink/50 capitalize text-[9px]">{{ str_replace('_', ' ', $o->status) }}</span>
      </div>
    @empty
      <div class="px-5 py-10 text-center text-xs text-ink/40">Belum ada pesanan masuk.</div>
    @endforelse
  </section>

  <section class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Favorit pembeli</div>
        <h2 class="font-extrabold text-navy mt-0.5">Produk terlaris</h2>
      </div>
      <a href="{{ route('seller.products.index') }}" class="text-[11px] font-extrabold text-accent hover:underline">Kelola produk</a>
    </div>
    @forelse($top as $i => $p)
      <div class="px-5 py-3 flex items-center gap-3 border-b border-navy/5 last:border-0">
        <span class="grid place-items-center w-7 h-7 rounded-lg {{ $i < 3 ? 'bg-accent text-white' : 'bg-ivory text-ink/40' }} text-[10px] font-extrabold">{{ $i + 1 }}</span>
        <div class="min-w-0 flex-1">
          <div class="text-[11px] font-bold text-navy truncate">{{ $p->name }}</div>
          <div class="text-[10px] text-ink/35">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
        </div>
        <span class="chip bg-mint/10 text-mint">{{ $p->sold_count }} terjual</span>
      </div>
    @empty
      <div class="px-5 py-10 text-center text-xs text-ink/40">Belum ada produk.</div>
    @endforelse
  </section>
</div>
@endsection
