@extends('layouts.app')
@section('title', $store->name . ' — Toko di Snackin')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($store->description ?? ''), 150))

@section('content')
@php
  $bannerUrl = $store->banner ? asset('storage/'.$store->banner) : null;
  $logoUrl = $store->logo_url;
@endphp

{{-- ===== STORE HERO ===== --}}
<section class="relative overflow-hidden rounded-4xl md:rounded-5xl bg-navy text-white noise">
  @if($bannerUrl)
    <img src="{{ $bannerUrl }}" alt="Banner {{ $store->name }}" class="absolute inset-0 w-full h-full object-cover opacity-45">
    <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/85 to-navy/40"></div>
  @else
    <div class="absolute inset-0 mesh-hero"></div>
    <div class="absolute inset-0 dot-grid opacity-25"></div>
    <div class="absolute -right-16 -bottom-20 w-72 h-72 rounded-full bg-accent/20 blur-3xl"></div>
  @endif

  <div class="relative p-6 sm:p-9 md:p-12">
    <nav class="flex items-center gap-1.5 text-[11px] text-white/45 mb-5">
      <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
      <i data-lucide="chevron-right" class="w-3 h-3"></i>
      <span class="text-white/70">Toko</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
      @if($logoUrl)
        <img src="{{ $logoUrl }}" alt="{{ $store->name }}" class="w-20 h-20 md:w-24 md:h-24 rounded-3xl object-cover border-4 border-white/15 shadow-soft shrink-0">
      @else
        <span class="grid place-items-center w-20 h-20 md:w-24 md:h-24 rounded-3xl bg-gradient-to-br from-accent2 to-accent text-white text-3xl font-extrabold shadow-soft shrink-0">{{ strtoupper(substr($store->name, 0, 1)) }}</span>
      @endif

      <div class="flex-1 min-w-0">
        <div class="flex flex-wrap items-center gap-2">
          <span class="chip bg-white/10 border border-white/15 text-white/80 backdrop-blur"><i data-lucide="badge-check" class="w-3.5 h-3.5 text-mint"></i>Terverifikasi Snackin</span>
          <span class="chip bg-white/10 text-white/60"><i data-lucide="map-pin" class="w-3 h-3"></i>{{ $store->city ?? 'Indonesia' }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mt-2.5 leading-tight">{{ $store->name }}</h1>
        <p class="text-sm text-white/60 mt-2 max-w-2xl line-3">{{ $store->description ?: 'Toko terverifikasi di marketplace Snackin.' }}</p>

        <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3">
          @foreach([
            [number_format((float) $store->rating, 1), 'rating toko', 'star'],
            [$products->total(), 'produk aktif', 'package'],
            [number_format($sold, 0, ',', '.'), 'produk terjual', 'trending-up'],
          ] as [$val, $label, $ic])
            <div class="flex items-center gap-2.5">
              <span class="grid place-items-center w-9 h-9 rounded-xl bg-white/10 text-white/70"><i data-lucide="{{ $ic }}" class="w-4 h-4"></i></span>
              <div>
                <div class="text-lg font-extrabold text-white leading-none">{{ $val }}</div>
                <div class="text-[10px] text-white/40 mt-0.5">{{ $label }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="flex flex-wrap gap-2 shrink-0">
        @auth
          @if(auth()->user()->role === 'customer')
            <form method="POST" action="{{ route('chat.withStore', $store) }}">
              @csrf
              <input type="hidden" name="body" value="Halo, saya tertarik dengan produk di toko {{ $store->name }}.">
              <button class="btn px-5 py-3 text-sm bg-white/10 text-white border border-white/20 backdrop-blur hover:bg-white/20 transition"><i data-lucide="message-circle" class="w-4 h-4"></i>Chat penjual</button>
            </form>
          @endif
        @endauth
        <a href="{{ route('home', ['store' => $store->slug]) }}" class="btn btn-primary px-5 py-3 text-sm"><i data-lucide="sliders-horizontal" class="w-4 h-4"></i>Filter produk toko</a>
      </div>
    </div>
  </div>
</section>

{{-- ===== PRODUCTS ===== --}}
<section class="mt-8 md:mt-10">
  <div class="flex items-end justify-between gap-4 mb-5">
    <div>
      <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Etalase</div>
      <h2 class="text-xl md:text-2xl font-extrabold text-navy mt-1">Semua produk</h2>
    </div>
    <span class="text-xs text-ink/45">{{ $products->total() }} produk</span>
  </div>

  @if($products->count())
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
      @foreach($products as $p)
        @php $p->setRelation('store', $store); @endphp
        @include('partials.card', ['p' => $p])
      @endforeach
    </div>
    <div class="mt-8">{{ $products->links() }}</div>
  @else
    <div class="card p-12 text-center">
      <div class="w-16 h-16 rounded-3xl bg-sandsoft grid place-items-center mx-auto text-mblue"><i data-lucide="package-open" class="w-7 h-7"></i></div>
      <h3 class="font-extrabold text-navy mt-4">Toko ini belum menambah produk</h3>
      <p class="text-sm text-ink/50 mt-1">Cek kembali nanti atau jelajahi toko lain di Snackin.</p>
      <a href="{{ route('home') }}" class="btn btn-navy text-sm px-5 py-2.5 mt-5">Jelajahi marketplace</a>
    </div>
  @endif
</section>

{{-- ===== STORE INFO ===== --}}
<div class="grid md:grid-cols-3 gap-4 mt-10">
  @foreach([
    ['wallet', 'Metode pembayaran', 'Pilih COD bayar di tempat atau e-wallet (GoPay, OVO/QRIS, ShopeePay).', 'text-mint', 'bg-mint/10'],
    ['truck', 'Pengiriman oleh toko', 'Produk akan diantar oleh pemilik toko', 'text-sky', 'bg-sky/10'],
    ['message-square-heart', 'Ulasan asli', 'Rating toko dihitung dari ulasan pembeli yang menyelesaikan pesanan.', 'text-rose', 'bg-rose/10'],
  ] as [$ic, $title, $desc, $col, $bg])
    <div class="card p-5 flex items-start gap-3">
      <span class="grid place-items-center w-10 h-10 rounded-xl {{ $bg }} {{ $col }} shrink-0"><i data-lucide="{{ $ic }}" class="w-5 h-5"></i></span>
      <div>
        <div class="text-sm font-extrabold text-navy">{{ $title }}</div>
        <p class="text-xs text-ink/50 mt-1 leading-relaxed">{{ $desc }}</p>
      </div>
    </div>
  @endforeach
</div>
@endsection
