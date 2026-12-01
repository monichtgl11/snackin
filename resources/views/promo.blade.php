@extends('layouts.app')
@section('title', 'Promo & Flash Sale — Snackin')
@section('meta_description', 'Promo Snackin dalam satu halaman: flash sale, harga spesial, dan banner promo terbaru.')

@section('content')
@php $activeFlash = $flashSales->first(); @endphp

{{-- breadcrumb ringkas --}}
<div class="mb-4 flex items-center gap-2 text-[11px] font-semibold text-ink/40">
  <a href="{{ route('home') }}" class="hover:text-accent transition">Beranda</a>
  <i data-lucide="chevron-right" class="w-3 h-3"></i>
  <span class="text-navy">Promo &amp; Flash Sale</span>
</div>

{{-- ================= FLASH SALE — gaya banner Shopee ================= --}}
<section id="flash-sale" class="scroll-mt-36">
  <div class="overflow-hidden rounded-3xl border border-accent/20 bg-gradient-to-r from-navy via-navysoft to-accent shadow-soft">
    <div class="relative flex flex-col gap-5 p-5 sm:p-6 md:flex-row md:items-center md:justify-between">
      <div class="pointer-events-none absolute inset-0 dot-grid opacity-20"></div>

      <div class="relative flex items-center gap-3.5">
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
          <i data-lucide="zap" class="w-6 h-6"></i>
        </span>
        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[.18em] text-white/65">Promo pilihan</span>
            <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-extrabold tracking-wide text-white ring-1 ring-white/20">HARGA SPESIAL</span>
          </div>
          <h1 class="mt-1 text-xl sm:text-2xl md:text-[28px] font-extrabold leading-tight text-white">Harga spesial, kuota terbatas</h1>
          <p class="mt-1 text-[11px] sm:text-xs text-white/70">Harga khusus otomatis dipakai saat checkout.</p>
        </div>
      </div>

      <div class="relative flex flex-wrap items-center gap-3">
        @if($activeFlash)
          <div data-flash-countdown="{{ $activeFlash->ends_at->toIso8601String() }}">
            <div class="text-[10px] font-extrabold uppercase tracking-widest text-white/65">Berakhir dalam</div>
            <div class="mt-1.5 flex items-center gap-1.5">
              <span class="grid h-9 w-10 place-items-center rounded-lg bg-white text-sm font-extrabold tabular-nums text-navy shadow-card ring-1 ring-sun/40" data-flash-part="h">--</span>
              <span class="text-sm font-extrabold text-white/60">:</span>
              <span class="grid h-9 w-10 place-items-center rounded-lg bg-white text-sm font-extrabold tabular-nums text-navy shadow-card ring-1 ring-sun/40" data-flash-part="m">--</span>
              <span class="text-sm font-extrabold text-white/60">:</span>
              <span class="grid h-9 w-10 place-items-center rounded-lg bg-white text-sm font-extrabold tabular-nums text-navy shadow-card ring-1 ring-sun/40" data-flash-part="s">--</span>
            </div>
          </div>
          <div class="hidden h-10 w-px bg-white/25 sm:block"></div>
          <div class="rounded-xl bg-white/15 px-3 py-2 text-[11px] font-bold text-white ring-1 ring-white/20">
            Sesi {{ $activeFlash->starts_at->format('H.i') }}–{{ $activeFlash->ends_at->format('H.i') }}
          </div>
        @else
          <div>
            <div class="text-[10px] font-extrabold uppercase tracking-widest text-white/65">Sesi berikutnya</div>
            <div class="mt-1.5 flex items-center gap-1.5">
              <span class="grid h-9 w-10 place-items-center rounded-lg bg-white/70 text-sm font-extrabold tabular-nums text-navy/45 ring-1 ring-white/30">--</span>
              <span class="text-sm font-extrabold text-white/50">:</span>
              <span class="grid h-9 w-10 place-items-center rounded-lg bg-white/70 text-sm font-extrabold tabular-nums text-navy/45 ring-1 ring-white/30">--</span>
              <span class="text-sm font-extrabold text-white/50">:</span>
              <span class="grid h-9 w-10 place-items-center rounded-lg bg-white/70 text-sm font-extrabold tabular-nums text-navy/45 ring-1 ring-white/30">--</span>
            </div>
          </div>
          <div class="hidden h-10 w-px bg-white/25 sm:block"></div>
          <div class="rounded-xl bg-white/15 px-3 py-2 text-[11px] font-bold text-white ring-1 ring-white/20">Segera diumumkan</div>
        @endif
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 border-t border-white/15 bg-navy/25 px-5 py-2.5 text-[11px] text-white/75">
      <i data-lucide="clock-3" class="w-3.5 h-3.5"></i>
      <span class="font-bold text-white">{{ $flashSales->count() ? 'Sesi berjalan' : 'Menunggu sesi' }}</span>
      <span class="h-1 w-1 rounded-full bg-sun"></span>
      <span>{{ $flashSales->count() }} produk</span>
      <span class="ml-auto hidden sm:inline">Kuota terbatas · harga khusus per produk</span>
    </div>
  </div>

  @if($flashSales->count())
    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 md:gap-4">
      @foreach($flashSales as $f)
        @php $p = $f->product; @endphp
        <a href="{{ route('product.show', $p) }}" class="group overflow-hidden rounded-2xl border border-navy/10 bg-white shadow-card transition hover:-translate-y-1 hover:border-accent/40 hover:shadow-lift">
          <div class="relative aspect-square overflow-hidden bg-sandsoft">
            @if($p?->image_url)
              <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.06]">
            @else
              <div class="relative grid h-full w-full place-items-center bg-gradient-to-br from-sandsoft via-sand/60 to-sandsoft">
                <div class="absolute inset-0 dot-grid-gold opacity-70"></div>
                <span class="relative grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-navysoft to-navy text-sun shadow-soft"><i data-lucide="cookie" class="w-8 h-8"></i></span>
              </div>
            @endif
            <span class="absolute left-0 top-0 rounded-br-2xl bg-gradient-to-r from-accent to-rose px-2.5 py-1 text-[10px] font-extrabold text-white shadow-soft">
              <i data-lucide="zap" class="mr-0.5 inline w-3 h-3"></i>{{ $f->discount_percent > 0 ? $f->discount_percent.'% OFF' : 'Harga khusus' }}
            </span>
            @if($f->remaining <= 10)
              <span class="absolute bottom-2 left-2 rounded-full bg-rose px-2 py-0.5 text-[9px] font-extrabold text-white">Segera habis</span>
            @endif
          </div>

          <div class="p-3">
            <div class="flex items-center gap-1 truncate text-[10px] text-ink/40"><i data-lucide="store" class="w-3 h-3 shrink-0"></i>{{ $p?->store?->name ?? 'Snackin' }}</div>
            <div class="mt-1 line-2 min-h-[2.2rem] text-[12px] font-extrabold leading-snug text-navy">{{ $p?->name }}</div>
            <div class="mt-2 flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5">
              <span class="text-[15px] font-extrabold tabular-nums text-rose">{{ rupiah($f->flash_price) }}</span>
              <span class="text-[10px] text-ink/35 line-through">{{ rupiah($p?->price ?? 0) }}</span>
            </div>
            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-sand">
              <div class="h-full rounded-full bg-gradient-to-r from-accent via-coral to-rose" style="width: {{ $f->progress }}%"></div>
            </div>
            <div class="mt-1.5 flex items-center justify-between gap-2 text-[9px] font-bold">
              <span class="truncate text-ink/45">Terjual {{ $f->sold }}/{{ $f->quota }}</span>
              <span class="shrink-0 tabular-nums text-rose" data-countdown="{{ $f->ends_at->toIso8601String() }}">--:--:--</span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  @else
    <div class="mt-5 rounded-2xl border border-dashed border-accent/30 bg-white/70 px-5 py-10 text-center">
      <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-accent/10 text-accent"><i data-lucide="zap" class="w-5 h-5"></i></span>
      <div class="mt-3 text-sm font-extrabold text-navy">Belum ada flash sale aktif</div>
      <p class="mx-auto mt-1 max-w-sm text-xs text-ink/45">Promo spesial akan muncul di sini saat admin menjadwalkan sesi baru.</p>
      <a href="{{ route('home') }}#katalog" class="btn btn-ghost mt-4 px-4 py-2 text-xs"><i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>Lihat produk</a>
    </div>
  @endif
</section>

{{-- ================= PROMO BANNERS ================= --}}
@if($promoBanners->count())
  <section class="mt-6 md:mt-8 grid sm:grid-cols-2 gap-4">
    @foreach($promoBanners as $i => $b)
      @php $gradient = ['from-sky to-grape', 'from-mint to-sky', 'from-accent2 to-accent', 'from-grape to-rose'][$i % 4]; @endphp
      <a href="{{ $b->link ?: route('home') }}" class="group relative overflow-hidden rounded-4xl bg-gradient-to-br {{ $gradient }} p-6 md:p-7 text-white min-h-[170px] flex flex-col justify-between shadow-card hover:shadow-lift transition">
        @if($b->image)
          <img src="{{ asset('storage/'.$b->image) }}" alt="{{ $b->title }}" class="absolute inset-0 w-full h-full object-cover opacity-25 group-hover:scale-105 transition duration-500">
        @endif
        <div class="absolute inset-0 dot-grid opacity-25"></div>
        <div class="relative">
          <span class="chip bg-white/15 backdrop-blur text-white/85"><i data-lucide="sparkles" class="w-3 h-3 text-sun"></i>Promo Snackin</span>
          <h3 class="text-lg md:text-xl font-extrabold mt-3 leading-tight max-w-[90%]">{{ $b->title }}</h3>
          @if($b->subtitle)<p class="text-xs text-white/70 mt-1.5 max-w-sm">{{ $b->subtitle }}</p>@endif
        </div>
        <span class="relative mt-4 inline-flex items-center gap-1.5 text-xs font-extrabold">Lihat promo <i data-lucide="arrow-up-right" class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition"></i></span>
      </a>
    @endforeach
  </section>
@endif

{{-- ================= BESTSELLERS ================= --}}
@if($bestsellers->count())
  <section class="mt-12 md:mt-16">
    <div class="flex items-end justify-between gap-4 mb-5">
      <div>
        <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Paling dicari</div>
        <h2 class="text-xl md:text-2xl font-extrabold text-navy mt-1">Cemilan favorit pembeli</h2>
      </div>
      <a href="{{ route('home') }}#terlaris" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-extrabold text-navy hover:text-accent transition">Lihat semua <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
      @foreach($bestsellers as $p)
        @include('partials.card', ['p' => $p])
      @endforeach
    </div>
  </section>
@endif
@endsection

@push('scripts')
<script>
  // Countdown besar di banner flash sale, mengikuti sesi aktif pertama.
  (function () {
    var wrap = document.querySelector('[data-flash-countdown]');
    if (!wrap) return;

    var parts = {
      h: wrap.querySelector('[data-flash-part="h"]'),
      m: wrap.querySelector('[data-flash-part="m"]'),
      s: wrap.querySelector('[data-flash-part="s"]')
    };
    var target = new Date(wrap.dataset.flashCountdown).getTime();
    if (!Number.isFinite(target)) return;

    function pad(n) { return String(n).padStart(2, '0'); }
    function tick() {
      var total = Math.max(0, Math.floor((target - Date.now()) / 1000));
      parts.h.textContent = pad(Math.floor(total / 3600));
      parts.m.textContent = pad(Math.floor((total % 3600) / 60));
      parts.s.textContent = pad(total % 60);
    }
    tick();
    setInterval(tick, 1000);
  })();
</script>
@endpush
