@extends('layouts.app')
@section('title', 'Hasil pencarian foto — Snackin')

@section('content')
<div class="mb-6">
  <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-ink/50 transition hover:text-accent">
    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke beranda
  </a>
  <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
    <div>
      <div class="text-[11px] font-extrabold uppercase tracking-[.18em] text-accent">Pencarian pintar</div>
      <h1 class="mt-1 text-2xl md:text-3xl font-extrabold text-navy">
        @if($detected)<span class="text-gradient">Terdeteksi: {{ $detected }}</span>@else Hasil pencarian @endif
      </h1>
      <p class="mt-1.5 text-sm text-ink/50">
        @if($term) Produk paling mirip untuk “{{ $term }}” · {{ $products->count() }} produk ditemukan. @else Produk serupa tidak ditemukan. @endif
      </p>
    </div>
    @if($photoUrl)
      <img src="{{ $photoUrl }}" alt="Foto yang dicari" class="h-16 w-16 rounded-2xl object-cover ring-2 ring-white shadow-card">
    @endif
  </div>

  @if($note)
    <div class="mt-4 flex items-start gap-3 rounded-2xl border border-sun/40 bg-sandsoft px-4 py-3 text-xs text-ink/70">
      <i data-lucide="info" class="mt-0.5 w-4 h-4 shrink-0 text-accent"></i>
      <span>{{ $note }}</span>
    </div>
  @endif
</div>

@if($products->count())
  <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
    @foreach($products as $p)
      @include('partials.card', ['p' => $p])
    @endforeach
  </div>
@else
  <div class="card p-12 text-center">
    <div class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-sandsoft text-accent"><i data-lucide="search-x" class="w-7 h-7"></i></div>
    <h2 class="mt-4 text-lg font-extrabold text-navy">Produk serupa tidak ditemukan</h2>
    <p class="mx-auto mt-1.5 max-w-md text-sm text-ink/50">Coba foto yang lebih jelas atau ketik nama jajanan, misalnya “keripik kentang”.</p>
    <button type="button" data-photo-search-open class="btn btn-primary mt-5 px-5 py-2.5 text-sm"><i data-lucide="camera" class="w-4 h-4"></i>Coba lagi dengan foto</button>
  </div>
@endif
@endsection
