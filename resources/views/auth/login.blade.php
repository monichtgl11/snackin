@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
<div class="mb-7">
  <span class="chip bg-accent/10 text-accent"><i data-lucide="log-in" class="w-3.5 h-3.5"></i>Selamat datang kembali</span>
  <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-3">Masuk ke Snackin</h1>
  <p class="text-sm text-ink/50 mt-1.5">Lanjutkan belanja atau kelola tokomu.</p>
</div>

<form method="POST" class="space-y-3.5">
  @csrf
  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Email</label>
    <div class="relative">
      <i data-lucide="mail" class="w-4 h-4 text-ink/30 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
      <input name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" class="field !pl-10" required autofocus>
    </div>
  </div>

  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Password</label>
    <div class="relative">
      <i data-lucide="lock" class="w-4 h-4 text-ink/30 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
      <input id="password" name="password" type="password" placeholder="••••••••" class="field !pl-10 !pr-10" required>
      <button type="button" onclick="togglePw('password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-ink/30 hover:text-navy transition"><i data-lucide="eye" class="w-4 h-4"></i></button>
    </div>
  </div>

  <label class="flex items-center gap-2 text-xs text-ink/55 cursor-pointer">
    <input type="checkbox" name="remember" class="rounded border-navy/20 text-accent focus:ring-accent/30"> Ingat saya
  </label>

  <button class="btn btn-primary w-full py-3.5 text-sm">Masuk <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
</form>

<p class="text-center text-xs text-ink/50 mt-4">
  Belum menerima link verifikasi? <a href="{{ route('verification.notice') }}" class="font-extrabold text-accent hover:underline">Kirim ulang</a>
</p>

<p class="text-center text-xs text-ink/50 mt-2">
  Belum punya akun? <a href="{{ route('register') }}" class="font-extrabold text-accent hover:underline">Daftar sekarang</a>
</p>

@endsection

@push('scripts')
<script>
  function togglePw(id, btn) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
    btn.classList.toggle('text-accent');
  }
</script>
@endpush
