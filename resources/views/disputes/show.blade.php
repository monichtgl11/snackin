@extends('layouts.app')
@section('title', 'Detail sengketa — Snackin')

@section('content')
@php
  $meta = [
    'open' => ['Menunggu admin', 'bg-sun/15 text-rose', 'clock'],
    'refunded' => ['Dana dikembalikan', 'bg-mint/12 text-mint', 'undo-2'],
    'continued' => ['Dilanjutkan', 'bg-sky/10 text-sky', 'play'],
    'rejected' => ['Ditolak', 'bg-rose/10 text-rose', 'x-circle'],
  ];
  [$label, $cls, $ic] = $meta[$dispute->status] ?? ['Sengketa', 'bg-navy/8 text-ink/50', 'scale'];
@endphp

<div class="max-w-3xl mx-auto">
  <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
      <a href="{{ route('disputes.index') }}" class="text-[11px] font-bold text-ink/45 hover:text-accent transition inline-flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>Sengketa saya</a>
      <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-3">Detail sengketa</h1>
      <p class="text-sm text-ink/50 mt-1">{{ $dispute->order?->order_number }} · {{ $dispute->created_at->format('d M Y H:i') }}</p>
    </div>
    <span class="chip {{ $cls }}"><i data-lucide="{{ $ic }}" class="w-3 h-3"></i>{{ $label }}</span>
  </div>

  <section class="card p-5 md:p-6 mb-5">
    <div class="flex items-center gap-3 mb-4">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent"><i data-lucide="scale" class="w-5 h-5"></i></span>
      <div>
        <h2 class="font-extrabold text-navy">Laporan kamu</h2>
        <p class="text-[10px] text-ink/40">Toko {{ $dispute->store?->name ?? '—' }}</p>
      </div>
    </div>
    <p class="text-sm text-ink/65 leading-relaxed whitespace-pre-line">{{ $dispute->reason }}</p>

    @if($dispute->evidence_url)
      <div class="mt-4">
        <p class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-2">Bukti</p>
        <a href="{{ $dispute->evidence_url }}" target="_blank" rel="noopener" class="inline-block rounded-2xl border border-sand overflow-hidden">
          <img src="{{ $dispute->evidence_url }}" alt="Bukti sengketa" class="max-h-72 max-w-full object-contain">
        </a>
      </div>
    @endif

    @if($dispute->admin_note)
      <div class="mt-5 rounded-2xl {{ $dispute->status === 'refunded' ? 'bg-mint/10 border-mint/20' : 'bg-sandsoft border-sand' }} border p-4">
        <p class="text-[10px] font-extrabold uppercase tracking-wider text-ink/40 mb-1">Keputusan admin</p>
        <p class="text-xs text-ink/65 leading-relaxed">{{ $dispute->admin_note }}</p>
        @if($dispute->resolved_at)<p class="text-[10px] text-ink/35 mt-2">{{ $dispute->resolved_at->format('d M Y H:i') }}</p>@endif
      </div>
    @else
      <div class="mt-5 rounded-2xl bg-sun/10 border border-sun/25 p-4 flex items-start gap-3">
        <i data-lucide="clock" class="w-4 h-4 text-accent shrink-0 mt-0.5"></i>
        <p class="text-[11px] text-ink/60">Admin masih meninjau laporan ini. Kami akan mengirim notifikasi saat keputusan tersedia.</p>
      </div>
    @endif
  </section>

  <section class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-sand/70">
      <h2 class="font-extrabold text-navy">Pesanan terkait</h2>
      <p class="text-[10px] text-ink/40 mt-0.5">Status saat sengketa diajukan: {{ str_replace('_', ' ', $dispute->previous_status) }}</p>
    </div>
    <div class="p-5 space-y-2">
      @foreach($dispute->order?->items ?? [] as $item)
        <div class="flex items-center justify-between gap-3 text-xs">
          <span class="text-ink/60 truncate">{{ $item->product_name }} <span class="text-ink/30">×{{ $item->qty }}</span></span>
          <span class="font-bold text-navy shrink-0">{{ rupiah($item->subtotal) }}</span>
        </div>
      @endforeach
    </div>
    <div class="px-5 py-3.5 bg-ivory/50 border-t border-navy/5 flex flex-wrap items-center justify-between gap-3">
      <span class="text-[11px] text-ink/45">Total pesanan</span>
      <span class="font-extrabold text-navy">{{ rupiah($dispute->order?->total ?? 0) }}</span>
    </div>
  </section>

  <div class="mt-5 flex justify-end">
    <a href="{{ route('orders.index') }}" class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="package" class="w-3.5 h-3.5"></i>Lihat pesanan</a>
  </div>
</div>
@endsection
