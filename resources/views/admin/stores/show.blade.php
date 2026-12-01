@extends('layouts.panel')
@section('title', 'Detail toko')
@section('eyebrow', 'Admin workspace')
@section('heading', $store->name)

@section('content')
@php
  $banner = $store->banner ? asset('storage/'.$store->banner) : null;
  $statusChip = ['approved' => 'bg-mint/10 text-mint', 'pending' => 'bg-sun/15 text-rose', 'rejected' => 'bg-rose/10 text-rose'][$store->status] ?? 'bg-navy/8 text-navy';
  $statusLabel = ['approved' => 'Disetujui', 'pending' => 'Menunggu', 'rejected' => 'Ditolak'][$store->status] ?? $store->status;
@endphp

<div class="flex flex-wrap items-center gap-2 mb-5">
  <a href="{{ route('admin.stores.index') }}" class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>Kembali</a>
  <a href="{{ route('admin.stores.edit', $store) }}" class="btn btn-navy text-xs px-4 py-2.5"><i data-lucide="pencil" class="w-3.5 h-3.5"></i>Ubah toko</a>
  <a href="{{ route('store.show', $store) }}" target="_blank" class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="external-link" class="w-3.5 h-3.5"></i>Lihat halaman publik</a>
</div>

<div class="card overflow-hidden mb-5">
  <div class="h-44 md:h-56 bg-navy relative">
    @if($banner)
      <img src="{{ $banner }}" alt="Banner {{ $store->name }}" class="w-full h-full object-cover opacity-70">
    @else
      <div class="absolute inset-0 mesh-hero"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-navy/70 to-transparent"></div>
  </div>
  <div class="px-5 pb-5 -mt-14 relative flex flex-col sm:flex-row sm:items-center gap-4">
    <span class="w-20 h-20 rounded-2xl bg-white border-4 border-white shadow-card overflow-hidden grid place-items-center text-accent shrink-0">
      @if($store->logo_url)<img src="{{ $store->logo_url }}" class="w-full h-full object-cover" alt="">@else<i data-lucide="store" class="w-8 h-8"></i>@endif
    </span>
    <div class="min-w-0 flex-1 pb-1">
      <div class="flex flex-wrap items-center gap-2">
        <h2 class="text-xl font-extrabold text-navy">{{ $store->name }}</h2>
        <span class="chip {{ $statusChip }}">{{ $statusLabel }}</span>
        @if($store->is_official)<span class="chip bg-sky/10 text-sky">Toko Resmi</span>@endif
      </div>
      <p class="text-xs text-ink/45 mt-1">/{{ $store->slug }} · {{ $store->city ?: 'Kota belum diisi' }}</p>
    </div>
  </div>
</div>

<div class="grid md:grid-cols-2 gap-5">
  <section class="card p-5">
    <h3 class="text-sm font-extrabold text-navy mb-3">Informasi toko</h3>
    <dl class="space-y-3 text-xs">
      <div><dt class="text-ink/40">Pemilik</dt><dd class="font-bold text-navy">{{ $store->user?->name ?? '—' }} ({{ $store->user?->email ?? '—' }})</dd></div>
      <div><dt class="text-ink/40">Alamat</dt><dd class="font-bold text-navy">{{ $store->address ?: '—' }}</dd></div>
      <div><dt class="text-ink/40">Deskripsi</dt><dd class="font-bold text-navy whitespace-pre-line">{{ $store->description ?: '—' }}</dd></div>
      <div><dt class="text-ink/40">Produk</dt><dd class="font-bold text-navy">{{ $store->products()->count() }} produk</dd></div>
    </dl>
  </section>

  <section class="card p-5">
    <h3 class="text-sm font-extrabold text-navy mb-3">File gambar</h3>
    <div class="space-y-4 text-xs">
      <div>
        <div class="text-ink/40 mb-2">Logo</div>
        @if($store->logo_url)
          <img src="{{ $store->logo_url }}" alt="Logo {{ $store->name }}" class="w-24 h-24 rounded-2xl object-cover border border-navy/8">
        @else
          <div class="w-24 h-24 rounded-2xl bg-sandsoft grid place-items-center text-ink/30"><i data-lucide="image-off" class="w-5 h-5"></i></div>
        @endif
      </div>
      <div>
        <div class="text-ink/40 mb-2">Banner / gambar toko</div>
        @if($banner)
          <img src="{{ $banner }}" alt="Banner {{ $store->name }}" class="w-full max-w-sm h-32 rounded-2xl object-cover border border-navy/8">
        @else
          <div class="w-full max-w-sm h-32 rounded-2xl bg-sandsoft grid place-items-center text-ink/30"><i data-lucide="image-off" class="w-5 h-5"></i></div>
        @endif
      </div>
    </div>
  </section>
</div>
@endsection
