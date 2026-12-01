@extends('layouts.app')
@section('title', 'Snackin — Marketplace cemilan')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-20 text-center">
  <span class="chip bg-accent/10 text-accent"><i data-lucide="cookie" class="w-3.5 h-3.5"></i>Snackin</span>
  <h1 class="mt-4 text-3xl md:text-4xl font-extrabold text-navy">Marketplace cemilan pilihan</h1>
  <p class="mt-3 text-sm text-ink/55">Belanja camilan dari banyak toko dalam satu keranjang.</p>
  <a href="{{ route('home') }}" class="btn btn-primary mt-6 px-6 py-3 text-sm">Ke marketplace <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
</div>
@endsection
