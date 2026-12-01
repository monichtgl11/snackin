@extends('layouts.panel')
@section('title', 'Kelola toko')
@section('eyebrow', 'Toko saya')
@section('heading', 'Kelola toko')

@section('content')
@php
  $statusChip = match($store->status) {
    'approved' => 'bg-mint/10 text-mint',
    'pending' => 'bg-sun/15 text-rose',
    default => 'bg-rose/10 text-rose',
  };
  $statusLabel = match($store->status) {
    'approved' => 'Aktif',
    'pending' => 'Menunggu verifikasi',
    default => 'Ditolak',
  };
  $me = auth()->user();
  $bannerUrl = $store->banner ? asset('storage/'.$store->banner) : null;
@endphp

<div class="flex flex-wrap items-center gap-2 mb-5">
  <span class="chip {{ $statusChip }}">{{ $statusLabel }}</span>
  <span class="chip bg-navy/8 text-navy">/{{ $store->slug }}</span>
  @if($store->is_official)<span class="chip bg-sky/10 text-sky">Toko Resmi</span>@endif
  @if($store->status === 'approved')
    <a href="{{ route('store.show', $store) }}" target="_blank" class="btn btn-ghost text-xs px-4 py-2.5 ml-auto"><i data-lucide="external-link" class="w-3.5 h-3.5"></i>Lihat halaman toko</a>
  @endif
</div>

<div class="grid lg:grid-cols-3 gap-5">
  {{-- ===== FORM TOKO ===== --}}
  <section class="lg:col-span-2 card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5">
      <h2 class="font-extrabold text-navy text-sm">Profil toko</h2>
      <p class="text-[11px] text-ink/45 mt-0.5">Nama, alamat, keterangan, logo, dan gambar toko yang tampil di marketplace.</p>
    </div>

    <form method="POST" action="{{ route('seller.store.update') }}" enctype="multipart/form-data" class="p-5 space-y-4">
      @csrf @method('PUT')

      <div class="rounded-2xl overflow-hidden border border-navy/8 bg-sandsoft">
        <div class="relative h-36 md:h-44 bg-navy">
          @if($bannerUrl)
            <img id="bannerPreview" src="{{ $bannerUrl }}" alt="Gambar toko" class="w-full h-full object-cover opacity-75">
          @else
            <div id="bannerPreview" class="absolute inset-0 mesh-hero"></div>
          @endif
          <div class="absolute inset-0 bg-gradient-to-t from-navy/60 to-transparent pointer-events-none"></div>
        </div>
        <div class="relative -mt-16 pb-4 px-4 flex flex-col items-center text-center">
          <span class="w-24 h-24 rounded-2xl bg-white border-4 border-white shadow-card overflow-hidden grid place-items-center text-accent">
            @if($store->logo_url)
              <img id="logoPreview" src="{{ $store->logo_url }}" alt="Logo toko" class="w-full h-full object-cover">
            @else
              <img id="logoPreview" src="" alt="Logo toko" class="w-full h-full object-cover hidden">
              <i data-lucide="store" class="w-7 h-7"></i>
            @endif
          </span>
          <div class="mt-2 text-sm font-extrabold text-navy">{{ $store->name }}</div>
          <div class="text-[10px] text-ink/45">{{ $store->city ?: 'Kota belum diisi' }}</div>
        </div>
      </div>

      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Nama toko</label>
          <input name="name" value="{{ old('name', $store->name) }}" class="field text-xs" placeholder="Nama toko" required>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Kota</label>
          <input name="city" value="{{ old('city', $store->city) }}" class="field text-xs" placeholder="Contoh: Medan">
        </div>
      </div>

      <div>
        <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Alamat toko</label>
        <textarea name="address" rows="2" class="field text-xs" placeholder="Alamat lengkap toko">{{ old('address', $store->address) }}</textarea>
      </div>

      <div>
        <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Keterangan toko</label>
        <textarea name="description" rows="4" class="field text-xs" placeholder="Ceritakan keunggulan toko, produk andalan, jam operasional, dan lain-lain.">{{ old('description', $store->description) }}</textarea>
        <p class="text-[10px] text-ink/35 mt-1">Tampil sebagai deskripsi di halaman toko publik.</p>
      </div>

      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Logo toko</label>
          <input name="logo" type="file" accept="image/*" data-preview="logoPreview" class="field text-[11px] !py-2">
          <p class="text-[10px] text-ink/35 mt-1">JPG/PNG/WebP, maksimal 2 MB.</p>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Gambar / banner toko</label>
          <input name="banner" type="file" accept="image/*" data-preview="bannerPreview" class="field text-[11px] !py-2">
          <p class="text-[10px] text-ink/35 mt-1">JPG/PNG/WebP, maksimal 4 MB. Rasio lebar disarankan.</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2 pt-1">
        <button class="btn btn-primary text-xs px-5 py-3"><i data-lucide="save" class="w-3.5 h-3.5"></i>Simpan perubahan</button>
        <a href="{{ route('seller.dashboard') }}" class="btn btn-ghost text-xs px-5 py-3">Kembali</a>
        @if($store->status !== 'approved')
          <span class="text-[10px] text-ink/40">Data toko tetap bisa diperbaiki. Admin akan meninjau ulang.</span>
        @endif
      </div>
    </form>
  </section>

  {{-- ===== AKUN PENJUAL ===== --}}
  <aside class="space-y-5">
    <section class="card p-5">
      <div class="flex items-center gap-3">
        <span class="w-11 h-11 rounded-full bg-gradient-to-br from-accent2 to-accent text-white grid place-items-center font-extrabold shrink-0">{{ strtoupper(substr($me->name, 0, 1)) }}</span>
        <div class="min-w-0">
          <div class="text-sm font-extrabold text-navy truncate">{{ $me->name }}</div>
          <div class="text-[10px] text-ink/45 capitalize">Akun penjual</div>
        </div>
      </div>
      <dl class="mt-4 space-y-2.5 text-xs">
        <div><dt class="text-ink/40">Email</dt><dd class="font-bold text-navy break-all">{{ $me->email }}</dd></div>
        <div><dt class="text-ink/40">Telepon</dt><dd class="font-bold text-navy">{{ $me->phone ?: 'Belum diisi' }}</dd></div>
        <div><dt class="text-ink/40">Status akun</dt><dd class="font-bold {{ $me->is_active ? 'text-mint' : 'text-rose' }}">{{ $me->is_active ? 'Aktif' : 'Menunggu persetujuan' }}</dd></div>
      </dl>
      <a href="{{ route('profile.index') }}" class="btn btn-navy w-full mt-4 text-xs py-2.5"><i data-lucide="user-round" class="w-3.5 h-3.5"></i>Kelola akun & password</a>
    </section>

    <section class="card p-5">
      <h3 class="text-sm font-extrabold text-navy">Tips tampilan toko</h3>
      <ul class="mt-2.5 space-y-2 text-[11px] text-ink/55 leading-relaxed">
        <li class="flex gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-mint shrink-0 mt-0.5"></i>Gunakan logo persegi agar tidak terpotong.</li>
        <li class="flex gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-mint shrink-0 mt-0.5"></i>Banner lebar membuat halaman toko lebih menarik.</li>
        <li class="flex gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-mint shrink-0 mt-0.5"></i>Tulis alamat & keterangan jelas supaya pembeli percaya.</li>
      </ul>
    </section>
  </aside>
</div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('[data-preview]').forEach(input => {
    input.addEventListener('change', () => {
      const target = document.getElementById(input.dataset.preview);
      if (!target || !input.files[0]) return;
      if (target.tagName === 'IMG') {
        target.src = URL.createObjectURL(input.files[0]);
        target.classList.remove('hidden');
      } else {
        target.style.backgroundImage = 'url(' + URL.createObjectURL(input.files[0]) + ')';
        target.style.backgroundSize = 'cover';
        target.style.backgroundPosition = 'center';
      }
    });
  });
</script>
@endpush
