@extends('layouts.auth')
@section('title', 'Daftar')

@section('content')
@php $selectedRole = old('role', request('role', 'customer')); @endphp
<div class="mb-6">
  <span class="chip bg-mint/10 text-mint"><i data-lucide="user-plus" class="w-3.5 h-3.5"></i>Akun baru</span>
  <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-3">Buat akun Snackin</h1>
  <p class="text-sm text-ink/50 mt-1.5">Belanja dari banyak toko, atau buka tokomu sendiri.</p>
</div>

<form method="POST" class="space-y-3.5">
  @csrf

  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Daftar sebagai</label>
    <div class="grid grid-cols-2 gap-2.5">
      <label class="role-card cursor-pointer">
        <input type="radio" name="role" value="customer" class="sr-only" @checked($selectedRole === 'customer')>
        <div class="role-box rounded-2xl border-2 border-accent bg-accent/5 p-3.5 flex items-start gap-2.5 transition">
          <span class="grid place-items-center w-9 h-9 rounded-xl bg-accent/15 text-accent shrink-0"><i data-lucide="shopping-bag" class="w-4 h-4"></i></span>
          <span>
            <span class="block text-xs font-extrabold text-navy">Pembeli</span>
            <span class="block text-[10px] text-ink/45 mt-0.5">Belanja produk</span>
          </span>
        </div>
      </label>
      <label class="role-card cursor-pointer">
        <input type="radio" name="role" value="seller" class="sr-only" @checked($selectedRole === 'seller')>
        <div class="role-box rounded-2xl border-2 border-navy/8 bg-white p-3.5 flex items-start gap-2.5 transition">
          <span class="grid place-items-center w-9 h-9 rounded-xl bg-navy/5 text-navy/50 shrink-0"><i data-lucide="store" class="w-4 h-4"></i></span>
          <span>
            <span class="block text-xs font-extrabold text-navy">Penjual</span>
            <span class="block text-[10px] text-ink/45 mt-0.5">Buka toko</span>
          </span>
        </div>
      </label>
    </div>
  </div>

  <div id="storeField" class="{{ $selectedRole === 'seller' ? '' : 'hidden' }}">
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Nama toko</label>
    <div class="relative">
      <i data-lucide="store" class="w-4 h-4 text-ink/30 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
      <input name="store_name" id="storeName" value="{{ old('store_name') }}" placeholder="Contoh: Atelier Kain" class="field !pl-10">
    </div>
    <p class="text-[10px] text-ink/35 mt-1">Toko dibuat dengan status menunggu verifikasi admin setelah email kamu terverifikasi.</p>
  </div>

  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Nama lengkap</label>
    <input name="name" value="{{ old('name') }}" placeholder="Nama kamu" class="field" required>
  </div>

  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Email</label>
    <div class="relative">
      <i data-lucide="mail" class="w-4 h-4 text-ink/30 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
      <input name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" class="field !pl-10" required>
    </div>
  </div>

  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">No. HP <span class="font-normal normal-case tracking-normal text-ink/30">(opsional)</span></label>
    <input name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="field">
  </div>

  <div class="grid sm:grid-cols-2 gap-3">
    <div>
      <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Password</label>
      <input name="password" type="password" placeholder="Min. 8 karakter" class="field" required>
    </div>
    <div>
      <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Ulangi password</label>
      <input name="password_confirmation" type="password" placeholder="••••••••" class="field" required>
    </div>
  </div>

  <div class="rounded-2xl border border-accent/20 bg-sandsoft/60 p-3.5">
    <div class="flex items-start gap-2.5">
      <span class="grid place-items-center w-8 h-8 rounded-xl bg-accent/10 text-accent shrink-0"><i data-lucide="mail-check" class="w-4 h-4"></i></span>
      <div class="text-[11px] leading-relaxed text-ink/55">
        <span class="block font-extrabold text-navy">Verifikasi email wajib</span>
        Setelah daftar, kami kirim link verifikasi ke email (Gmail). Akun baru aktif setelah email diverifikasi.
        <span class="block mt-1 text-ink/45">Khusus penjual: toko juga harus disetujui admin sebelum akun bisa dipakai.</span>
      </div>
    </div>
  </div>

  <button class="btn btn-primary w-full py-3.5 text-sm mt-1">Buat akun <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
</form>

<p class="text-center text-xs text-ink/50 mt-5">
  Sudah punya akun? <a href="{{ route('login') }}" class="font-extrabold text-accent hover:underline">Masuk</a>
</p>
@endsection

@push('scripts')
<script>
  function syncRole() {
    const seller = document.querySelector('input[name="role"][value="seller"]').checked;
    document.getElementById('storeField').classList.toggle('hidden', !seller);
    document.getElementById('storeName').required = seller;
    document.querySelectorAll('.role-card').forEach(card => {
      const on = card.querySelector('input').checked;
      const box = card.querySelector('.role-box');
      box.classList.toggle('border-accent', on);
      box.classList.toggle('bg-accent/5', on);
      box.classList.toggle('border-navy/8', !on);
      box.classList.toggle('bg-white', !on);
      const icon = card.querySelector('.role-box > span:first-child');
      icon.classList.toggle('bg-accent/15', on);
      icon.classList.toggle('text-accent', on);
      icon.classList.toggle('bg-navy/5', !on);
      icon.classList.toggle('text-navy/50', !on);
    });
  }
  document.querySelectorAll('input[name="role"]').forEach(el => el.addEventListener('change', syncRole));
  syncRole();
</script>
@endpush
