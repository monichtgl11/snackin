@extends('layouts.app')
@section('title', 'Sengketa saya — Snackin')

@section('content')
@php
  $meta = [
    'open' => ['Menunggu admin', 'bg-sun/15 text-rose', 'clock'],
    'refunded' => ['Dana dikembalikan', 'bg-mint/12 text-mint', 'undo-2'],
    'continued' => ['Dilanjutkan', 'bg-sky/10 text-sky', 'play'],
    'rejected' => ['Ditolak', 'bg-rose/10 text-rose', 'x-circle'],
  ];
@endphp

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Akun saya</div>
    <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-1">Sengketa saya</h1>
    <p class="text-sm text-ink/50 mt-1">Pantau laporan pesanan yang sedang ditinjau admin.</p>
  </div>
  <a href="{{ route('orders.index') }}" class="btn btn-ghost text-sm px-4 py-2.5"><i data-lucide="package" class="w-4 h-4"></i>Pesanan saya</a>
</div>

@forelse($disputes as $d)
  @php [$label, $cls, $ic] = $meta[$d->status] ?? ['Sengketa', 'bg-navy/8 text-ink/50', 'scale']; @endphp
  <article class="card overflow-hidden mb-4">
    <div class="flex flex-wrap items-center gap-3 px-5 py-3.5 bg-ivory/60 border-b border-navy/5">
      <span class="grid place-items-center w-9 h-9 rounded-xl bg-accent/10 text-accent shrink-0"><i data-lucide="scale" class="w-4 h-4"></i></span>
      <div class="min-w-0 flex-1">
        <p class="text-xs font-extrabold text-navy">{{ $d->store?->name ?? 'Toko' }}</p>
        <p class="text-[10px] text-ink/40">{{ $d->order?->order_number }} · {{ $d->created_at->format('d M Y H:i') }}</p>
      </div>
      <span class="chip {{ $cls }}"><i data-lucide="{{ $ic }}" class="w-3 h-3"></i>{{ $label }}</span>
    </div>
    <div class="p-5">
      <p class="text-xs text-ink/60 leading-relaxed line-2">{{ $d->reason }}</p>
      @if($d->admin_note)
        <div class="mt-3 rounded-xl bg-sandsoft/70 border border-sand/70 p-3 text-[11px] text-ink/60">
          <span class="font-extrabold text-navy">Catatan admin:</span> {{ $d->admin_note }}
        </div>
      @endif
      <div class="mt-4 flex flex-wrap justify-end gap-2">
        <a href="{{ route('disputes.show', $d) }}" class="btn btn-primary text-xs px-4 py-2.5"><i data-lucide="eye" class="w-3.5 h-3.5"></i>Lihat detail</a>
      </div>
    </div>
  </article>
@empty
  <div class="card p-12 md:p-16 text-center">
    <div class="w-20 h-20 rounded-4xl bg-gradient-to-br from-sandsoft to-sand grid place-items-center mx-auto text-navy/40"><i data-lucide="scale" class="w-9 h-9"></i></div>
    <h2 class="text-xl font-extrabold text-navy mt-5">Belum ada sengketa</h2>
    <p class="text-sm text-ink/50 mt-1.5 max-w-sm mx-auto">Jika ada masalah dengan pesanan, ajukan sengketa lewat halaman Pesanan saya.</p>
    <a href="{{ route('orders.index') }}" class="btn btn-primary text-sm px-5 py-2.5 mt-5"><i data-lucide="package" class="w-4 h-4"></i>Lihat pesanan</a>
  </div>
@endforelse

<div class="mt-6">{{ $disputes->links() }}</div>
@endsection
