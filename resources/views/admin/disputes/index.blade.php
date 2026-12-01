@extends('layouts.panel')
@section('title', 'Sengketa')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Sengketa')

@section('content')
@php
  $meta = [
    'open' => ['Menunggu', 'bg-sun/15 text-rose', 'clock'],
    'refunded' => ['Refund', 'bg-mint/12 text-mint', 'undo-2'],
    'continued' => ['Dilanjutkan', 'bg-sky/10 text-sky', 'play'],
    'rejected' => ['Ditolak', 'bg-rose/10 text-rose', 'x-circle'],
  ];
  $tabs = [
    ['all', 'Semua', $disputes->total()],
    ['open', 'Menunggu', $counts['open'] ?? 0],
    ['refunded', 'Refund', $counts['refunded'] ?? 0],
    ['continued', 'Dilanjutkan', $counts['continued'] ?? 0],
    ['rejected', 'Ditolak', $counts['rejected'] ?? 0],
  ];
@endphp

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-accent">Penyelesaian masalah</p>
    <h2 class="text-lg md:text-xl font-extrabold text-navy mt-1">Antrean sengketa pesanan</h2>
    <p class="text-xs text-ink/45 mt-1">Putuskan refund, kelanjutan pesanan, atau penolakan laporan.</p>
  </div>
  <a href="{{ route('admin.commissions.index') }}" class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="percent" class="w-4 h-4"></i>Lihat komisi</a>
</div>

<div class="flex gap-2 overflow-x-auto no-scrollbar pb-1 mb-5">
  @foreach($tabs as [$key, $label, $n])
    <a href="{{ route('admin.disputes.index', ['status' => $key]) }}" class="shrink-0 rounded-full px-4 py-2 text-xs font-bold transition {{ $status === $key ? 'bg-navy text-white' : 'bg-white border border-navy/10 text-ink/55 hover:border-navy/25' }}">
      {{ $label }} <span class="opacity-60">{{ $n }}</span>
    </a>
  @endforeach
</div>

<section class="card overflow-hidden">
  @if($disputes->count())
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-sandsoft/60 text-ink/45 uppercase tracking-wider text-[10px]">
          <tr>
            <th class="px-5 py-3">Pesanan</th>
            <th class="px-5 py-3">Pembeli</th>
            <th class="px-5 py-3">Toko</th>
            <th class="px-5 py-3">Alasan</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-sand/70">
          @foreach($disputes as $d)
            @php [$label, $cls, $ic] = $meta[$d->status] ?? ['Sengketa', 'bg-navy/8 text-ink/50', 'scale']; @endphp
            <tr class="hover:bg-sandsoft/40 transition">
              <td class="px-5 py-3">
                <p class="font-bold text-navy">{{ $d->order?->order_number ?? '—' }}</p>
                <p class="text-[10px] text-ink/35 mt-0.5">{{ $d->created_at->format('d M Y H:i') }}</p>
              </td>
              <td class="px-5 py-3 text-ink/60">{{ $d->user?->name ?? 'Pembeli' }}</td>
              <td class="px-5 py-3 text-ink/60">{{ $d->store?->name ?? '—' }}</td>
              <td class="px-5 py-3 max-w-[260px]"><p class="line-2 text-ink/55">{{ $d->reason }}</p></td>
              <td class="px-5 py-3"><span class="chip !px-2 !py-1 !text-[9px] {{ $cls }}"><i data-lucide="{{ $ic }}" class="w-3 h-3"></i>{{ $label }}</span></td>
              <td class="px-5 py-3 text-right">
                <a href="{{ route('admin.disputes.show', $d) }}" class="btn btn-ghost !py-1.5 !px-3 !text-[10px]"><i data-lucide="eye" class="w-3.5 h-3.5"></i>{{ $d->is_open ? 'Putuskan' : 'Detail' }}</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-sand/70">{{ $disputes->links() }}</div>
  @else
    <div class="p-12 text-center">
      <span class="grid place-items-center w-14 h-14 rounded-2xl bg-sandsoft text-accent mx-auto"><i data-lucide="scale" class="w-6 h-6"></i></span>
      <p class="text-sm font-extrabold text-navy mt-4">Tidak ada sengketa</p>
      <p class="text-xs text-ink/45 mt-1">Antrean sengketa dengan filter ini kosong.</p>
    </div>
  @endif
</section>
@endsection
