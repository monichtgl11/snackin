@extends('layouts.panel')
@section('title', 'Laporan Penjualan')
@section('eyebrow', 'Seller workspace')
@section('heading', 'Laporan Penjualan')

@section('content')
@php
  $statusLabel = [
    'paid' => 'Dibayar', 'processing' => 'Diproses', 'shipped' => 'Dikirim',
    'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
  ];
  $maxRevenue = max(1, (int) $daily->max('revenue'));
@endphp

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-accent">Periode laporan</p>
    <h2 class="text-lg md:text-xl font-extrabold text-navy mt-1">Performa {{ $store->name }}</h2>
    <p class="text-xs text-ink/45 mt-1">Omzet dihitung dari pesanan dibayar dalam rentang tanggal dipilih.</p>
  </div>
  <form method="GET" class="card px-4 py-3 flex flex-wrap items-end gap-3">
    <div>
      <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Dari</label>
      <input type="date" name="from" value="{{ $from }}" class="field !py-2 text-xs">
    </div>
    <div>
      <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Sampai</label>
      <input type="date" name="to" value="{{ $to }}" class="field !py-2 text-xs">
    </div>
    <button class="btn btn-primary !py-2 text-xs"><i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>Terapkan</button>
    <a href="{{ route('seller.reports') }}" class="btn btn-ghost !py-2 text-xs"><i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>Reset</a>
  </form>
</div>

<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
  @foreach([
    ['wallet', 'Omzet kotor', rupiah($gross), 'Total nilai pesanan'],
    ['shopping-bag', 'Pesanan', $orderCount, 'Pesanan dibayar'],
    ['package-check', 'Produk terjual', $unitSold, 'Total unit keluar'],
    ['banknote', 'Pendapatan bersih', rupiah($net), 'Setelah komisi '.rupiah($platformFee)],
  ] as [$icon, $label, $value, $note])
    <div class="card p-5">
      <div class="flex items-start justify-between gap-3">
        <div>
          <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-ink/35">{{ $label }}</p>
          <p class="text-xl font-extrabold text-navy mt-2 tabular-nums">{{ $value }}</p>
          <p class="text-[10px] text-ink/40 mt-1">{{ $note }}</p>
        </div>
        <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent shrink-0"><i data-lucide="{{ $icon }}" class="w-5 h-5"></i></span>
      </div>
    </div>
  @endforeach
</div>

<div class="mt-6 grid lg:grid-cols-[1.5fr_.9fr] gap-5">
  <section class="card p-5 md:p-6">
    <div class="flex items-center justify-between gap-3 mb-5">
      <div>
        <h3 class="font-extrabold text-navy">Omzet harian</h3>
        <p class="text-[10px] text-ink/40 mt-0.5">{{ $daily->count() }} hari dengan transaksi</p>
      </div>
      <span class="chip bg-accent/10 text-accent"><i data-lucide="chart-column" class="w-3.5 h-3.5"></i>{{ rupiah($gross) }}</span>
    </div>

    @if($daily->count())
      <div class="h-52 flex items-end gap-2 overflow-x-auto pb-1">
        @foreach($daily as $d)
          <div class="min-w-[42px] flex-1 flex flex-col items-center justify-end gap-2 group">
            <span class="text-[9px] font-bold text-ink/40 tabular-nums opacity-0 group-hover:opacity-100 transition">{{ rupiah($d->revenue) }}</span>
            <div class="w-full rounded-t-lg bg-gradient-to-t from-accent/60 to-accent transition group-hover:from-accent group-hover:to-navy" style="height: {{ max(8, (int) round($d->revenue / $maxRevenue * 150)) }}px"></div>
            <span class="text-[9px] text-ink/40 tabular-nums">{{ \Illuminate\Support\Carbon::parse($d->day)->format('d/m') }}</span>
          </div>
        @endforeach
      </div>
    @else
      <div class="h-52 grid place-items-center rounded-2xl border border-dashed border-sand text-center">
        <div>
          <i data-lucide="chart-column" class="w-7 h-7 text-ink/25 mx-auto"></i>
          <p class="text-xs text-ink/45 mt-2">Belum ada penjualan di periode ini.</p>
        </div>
      </div>
    @endif
  </section>

  <section class="card p-5 md:p-6">
    <div class="mb-5">
      <h3 class="font-extrabold text-navy">Produk terlaris</h3>
      <p class="text-[10px] text-ink/40 mt-0.5">Berdasarkan omzet di periode ini</p>
    </div>
    @if($top->count())
      <div class="space-y-3">
        @foreach($top as $i => $item)
          <div class="flex items-center gap-3">
            <span class="grid place-items-center w-7 h-7 rounded-lg {{ $i === 0 ? 'bg-accent text-white' : 'bg-sandsoft text-ink/50' }} text-[11px] font-extrabold shrink-0">{{ $i + 1 }}</span>
            <div class="min-w-0 flex-1">
              <p class="text-xs font-bold text-navy truncate">{{ $item->product?->name ?? 'Produk dihapus' }}</p>
              <p class="text-[10px] text-ink/40">{{ $item->qty }} unit · {{ rupiah($item->revenue) }}</p>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-xs text-ink/45">Belum ada produk terjual.</p>
    @endif
  </section>
</div>

<section class="card mt-5 overflow-hidden">
  <div class="px-5 md:px-6 py-4 border-b border-sand/70 flex items-center justify-between">
    <div>
      <h3 class="font-extrabold text-navy">Pesanan terakhir</h3>
      <p class="text-[10px] text-ink/40 mt-0.5">Maksimal 8 pesanan terbaru pada periode ini</p>
    </div>
    <a href="{{ route('seller.orders.index') }}" class="text-[11px] font-extrabold text-accent hover:text-navy transition">Semua pesanan</a>
  </div>
  @if($recent->count())
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-sandsoft/60 text-ink/45 uppercase tracking-wider text-[10px]">
          <tr><th class="px-5 py-3">Pesanan</th><th class="px-5 py-3">Pembeli</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-sand/70">
          @foreach($recent as $o)
            <tr class="hover:bg-sandsoft/40 transition">
              <td class="px-5 py-3 font-bold text-navy">{{ $o->order_number }}<span class="block font-normal text-ink/35 text-[10px]">{{ $o->created_at->format('d M Y H:i') }}</span></td>
              <td class="px-5 py-3 text-ink/60">{{ $o->user?->name ?? 'Pembeli' }}</td>
              <td class="px-5 py-3 font-bold text-navy tabular-nums">{{ rupiah($o->total) }}</td>
              <td class="px-5 py-3"><span class="chip !px-2 !py-1 !text-[9px] bg-accent/10 text-accent">{{ $statusLabel[$o->status] ?? $o->status }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="p-8 text-center text-xs text-ink/45">Belum ada pesanan pada periode ini.</div>
  @endif
</section>
@endsection
