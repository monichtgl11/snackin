@extends('layouts.auth')
@section('title', 'Verifikasi email')

@section('content')
@php $targetEmail = old('email', $email ?? null); @endphp

<div class="mb-6">
  <span class="chip bg-accent/10 text-accent"><i data-lucide="mail-check" class="w-3.5 h-3.5"></i>Verifikasi email</span>
  <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-3">Cek Gmail kamu</h1>
  <p class="text-sm text-ink/50 mt-1.5">Kami mengirim link verifikasi ke alamat email yang kamu daftarkan.</p>
</div>

<div class="rounded-2xl border border-accent/20 bg-sandsoft/60 p-4">
  <div class="flex items-start gap-3">
    <span class="grid place-items-center w-10 h-10 rounded-xl bg-white text-accent shadow-card shrink-0"><i data-lucide="mail" class="w-5 h-5"></i></span>
    <div class="min-w-0 text-[12px] leading-relaxed text-ink/60">
      <p class="font-extrabold text-navy">Link verifikasi berlaku 24 jam</p>
      <p class="mt-1">Cek <b>Inbox</b>, folder <b>Spam</b>, dan tab <b>Promotions</b> di Gmail. Email dari Snackin bisa masuk ke sana karena berisi link.</p>
      @if($targetEmail)
        <p class="mt-2 text-[11px] text-ink/45">Email tujuan: <span class="font-bold text-navy">{{ $targetEmail }}</span></p>
      @endif
    </div>
  </div>
</div>

<form method="POST" action="{{ route('verification.send') }}" class="mt-4 space-y-3">
  @csrf
  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Email</label>
    <div class="relative">
      <i data-lucide="mail" class="w-4 h-4 text-ink/30 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
      <input name="email" type="email" value="{{ $targetEmail }}" placeholder="nama@email.com" class="field !pl-10" required>
    </div>
    @error('email')<p class="mt-1 text-[11px] text-rose">{{ $message }}</p>@enderror
  </div>
  <button class="btn btn-primary w-full py-3 text-sm"><i data-lucide="send" class="w-4 h-4"></i>Kirim ulang link verifikasi</button>
</form>

@if($devVerificationUrl)
  <div class="mt-4 rounded-2xl border border-accent/25 bg-sandsoft p-4">
    <div class="flex items-start gap-2.5">
      <span class="grid place-items-center w-9 h-9 rounded-xl bg-white text-accent shadow-card shrink-0"><i data-lucide="link" class="w-4 h-4"></i></span>
      <div class="min-w-0 text-[11px] leading-relaxed text-ink/55">
        <p class="font-extrabold text-navy">Link verifikasi langsung (mode lokal)</p>
        <p class="mt-1">Kalau email belum masuk, klik tombol di bawah untuk memverifikasi sekarang. Link tetap berlaku 24 jam dan hanya tampil saat aplikasi berjalan di lingkungan lokal.</p>
        <a href="{{ $devVerificationUrl }}" class="btn btn-primary w-full py-2.5 text-xs mt-3"><i data-lucide="mail-check" class="w-3.5 h-3.5"></i>Verifikasi email sekarang</a>
      </div>
    </div>
  </div>
@elseif(config('mail.default') === 'log')
  <p class="mt-3 text-center text-[10px] leading-relaxed text-ink/35">Mode lokal: link verifikasi juga tercatat di <span class="font-bold text-ink/50">storage/logs/laravel.log</span>.</p>
@endif

<div class="mt-5 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center text-xs text-ink/50">
  <a href="{{ route('login') }}" class="font-extrabold text-accent hover:underline">Kembali ke halaman masuk</a>
  <span class="text-ink/25">•</span>
  <a href="{{ route('register') }}" class="font-bold text-ink/45 hover:text-accent">Daftar akun lain</a>
</div>
@endsection
