@extends('layouts.panel')
@section('title', 'Detail sengketa')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Detail sengketa')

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

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <a href="{{ route('admin.disputes.index') }}" class="text-[11px] font-bold text-ink/45 hover:text-accent transition inline-flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>Kembali ke antrean</a>
    <h2 class="text-lg md:text-xl font-extrabold text-navy mt-3">{{ $dispute->order?->order_number }}</h2>
    <p class="text-xs text-ink/45 mt-1">Diajukan {{ $dispute->created_at->format('d M Y H:i') }} · status awal {{ str_replace('_', ' ', $dispute->previous_status) }}</p>
  </div>
  <span class="chip {{ $cls }}"><i data-lucide="{{ $ic }}" class="w-3 h-3"></i>{{ $label }}</span>
</div>

<div class="grid lg:grid-cols-[1.35fr_.85fr] gap-5 items-start">
  <section class="card p-5 md:p-6">
    <div class="flex items-center gap-3 mb-4">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent"><i data-lucide="file-text" class="w-5 h-5"></i></span>
      <div>
        <h3 class="font-extrabold text-navy">Laporan pembeli</h3>
        <p class="text-[10px] text-ink/40">{{ $dispute->user?->name ?? 'Pembeli' }} · {{ $dispute->store?->name ?? 'Toko' }}</p>
      </div>
    </div>
    <p class="text-sm text-ink/65 leading-relaxed whitespace-pre-line">{{ $dispute->reason }}</p>

    @if($dispute->evidence_url)
      <div class="mt-4">
        <p class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-2">Bukti terlampir</p>
        <a href="{{ $dispute->evidence_url }}" target="_blank" rel="noopener" class="inline-block rounded-2xl border border-sand overflow-hidden">
          <img src="{{ $dispute->evidence_url }}" alt="Bukti sengketa" class="max-h-80 max-w-full object-contain">
        </a>
      </div>
    @endif

    <div class="mt-6 pt-5 border-t border-sand/70">
      <h3 class="font-extrabold text-navy mb-3">Item pesanan</h3>
      <div class="space-y-2">
        @foreach($dispute->order?->items ?? [] as $item)
          <div class="flex items-center justify-between gap-3 text-xs">
            <span class="text-ink/60 truncate">{{ $item->product_name }} <span class="text-ink/30">×{{ $item->qty }}</span></span>
            <span class="font-bold text-navy shrink-0">{{ rupiah($item->subtotal) }}</span>
          </div>
        @endforeach
      </div>
      <div class="mt-3 pt-3 border-t border-navy/5 flex items-center justify-between text-xs font-extrabold text-navy">
        <span>Total pesanan</span><span>{{ rupiah($dispute->order?->total ?? 0) }}</span>
      </div>
    </div>
  </section>

  <div class="space-y-5">
    @if($dispute->is_open)
      <section class="card p-5 md:p-6">
        <div class="mb-4">
          <p class="text-[10px] font-extrabold uppercase tracking-widest text-accent">Keputusan</p>
          <h3 class="font-extrabold text-navy mt-0.5">Tindak lanjut sengketa</h3>
        </div>

        <form method="POST" action="{{ route('admin.disputes.decide', $dispute) }}" class="space-y-4" onsubmit="return confirm('Simpan keputusan ini? Tindakan refund akan membatalkan pesanan dan komisi.')">
          @csrf @method('PATCH')
          <div class="space-y-2">
            @foreach([
              ['refund', 'Refund', 'Batalkan pesanan, kembalikan stok, dan hapus komisi.', 'undo-2'],
              ['continue', 'Lanjutkan', 'Pesanan kembali ke status sebelumnya, komisi tetap.', 'play'],
              ['rejected', 'Tolak', 'Laporan tidak diterima, pesanan kembali normal.', 'x-circle'],
            ] as [$value, $title, $desc, $icon])
              <label class="flex items-start gap-3 rounded-2xl border border-navy/10 p-3 cursor-pointer hover:border-accent/40 transition has-[:checked]:border-accent has-[:checked]:bg-accent/5">
                <input type="radio" name="decision" value="{{ $value }}" required class="mt-0.5 accent-accent">
                <span class="grid place-items-center w-8 h-8 rounded-xl bg-sandsoft text-accent shrink-0"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></span>
                <span class="min-w-0">
                  <span class="block text-xs font-extrabold text-navy">{{ $title }}</span>
                  <span class="block text-[10px] text-ink/45 mt-0.5">{{ $desc }}</span>
                </span>
              </label>
            @endforeach
          </div>
          @error('decision')<p class="text-[11px] text-rose">{{ $message }}</p>@enderror

          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Catatan admin</label>
            <textarea name="admin_note" rows="4" minlength="10" maxlength="2000" required placeholder="Jelaskan dasar keputusan…" class="field resize-none">{{ old('admin_note') }}</textarea>
            @error('admin_note')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror
          </div>

          <button class="btn btn-primary w-full py-2.5 text-xs"><i data-lucide="check-check" class="w-3.5 h-3.5"></i>Simpan keputusan</button>
        </form>
      </section>
    @else
      <section class="card p-5 md:p-6">
        <p class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Keputusan admin</p>
        <h3 class="font-extrabold text-navy mt-0.5">{{ $label }}</h3>
        <div class="mt-3 rounded-2xl bg-sandsoft/70 border border-sand/70 p-3 text-xs text-ink/60 leading-relaxed">{{ $dispute->admin_note }}</div>
        @if($dispute->resolved_at)<p class="text-[10px] text-ink/35 mt-2">Diputuskan {{ $dispute->resolved_at->format('d M Y H:i') }}</p>@endif
      </section>
    @endif

    <section class="card p-5">
      <h3 class="font-extrabold text-navy mb-3">Informasi pembayaran</h3>
      <div class="space-y-2.5 text-[11px]">
        <div class="flex items-center justify-between gap-3"><span class="text-ink/45">Kode pembayaran</span><span class="font-bold text-navy">{{ $dispute->order?->payment?->code ?? '—' }}</span></div>
        <div class="flex items-center justify-between gap-3"><span class="text-ink/45">Status pembayaran</span><span class="font-bold text-navy capitalize">{{ $dispute->order?->payment?->status ?? '—' }}</span></div>
        <div class="flex items-center justify-between gap-3"><span class="text-ink/45">Metode</span><span class="font-bold text-navy uppercase">{{ $dispute->order?->payment?->method ?? '—' }}</span></div>
      </div>
      <p class="text-[10px] text-ink/40 mt-4 leading-relaxed">Refund dicatat di sistem. Untuk pembayaran gateway, lakukan refund juga di dashboard Midtrans Sandbox.</p>
    </section>
  </div>
</div>
@endsection
