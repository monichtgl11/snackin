@extends('layouts.app')
@section('title', 'Profil saya — Snackin')
@section('meta_description', 'Kelola data akun, alamat pengiriman, dan keamanan akun Snackin kamu.')

@section('content')
@php
  $initial = strtoupper(substr($user->name ?? 'S', 0, 1));
  $isSeller = $user->role === 'seller';
  $isAdmin = $user->role === 'admin';
  $roleBadge = $isSeller ? ['store', 'Penjual'] : ($isAdmin ? ['shield', 'Admin'] : ['user-round', 'Pembeli']);
  $homeLink = $isSeller ? route('seller.dashboard') : ($isAdmin ? route('admin.dashboard') : route('orders.index'));
  $homeLabel = $isSeller ? 'Kembali ke toko' : ($isAdmin ? 'Dashboard admin' : 'Pesanan saya');
  $homeIcon = $isSeller ? 'store' : ($isAdmin ? 'layout-dashboard' : 'package');
  $statusLabel = \App\Models\Order::STATUS_LABELS;
  $statusTone = [
    'waiting_payment' => 'bg-sun/20 text-rose',
    'paid' => 'bg-sky/10 text-sky',
    'processing' => 'bg-grape/10 text-grape',
    'shipped' => 'bg-sky/10 text-sky',
    'completed' => 'bg-mint/10 text-mint',
    'cancelled' => 'bg-navy/8 text-ink/45',
    'disputed' => 'bg-rose/10 text-rose',
  ];
@endphp

{{-- ===== KARTU PROFIL ===== --}}
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy via-navysoft to-accent p-5 text-white shadow-card md:p-7">
  <div class="pointer-events-none absolute inset-0 dot-grid opacity-20"></div>
  <div class="pointer-events-none absolute -right-16 -top-24 h-56 w-56 rounded-full bg-white/15 blur-3xl"></div>
  <div class="pointer-events-none absolute -bottom-24 left-1/3 h-48 w-48 rounded-full bg-sun/15 blur-3xl"></div>

  <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center">
    <div class="relative w-20 shrink-0">
      <span class="grid h-20 w-20 place-items-center rounded-[1.75rem] bg-white/15 text-3xl font-extrabold text-white ring-1 ring-white/25 backdrop-blur">{{ $initial }}</span>
      <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-sun px-2.5 py-1 text-[9px] font-extrabold text-navy shadow-card">
        <i data-lucide="{{ $roleBadge[0] }}" class="mr-0.5 inline h-2.5 w-2.5"></i>{{ $roleBadge[1] }}
      </span>
    </div>

    <div class="min-w-0 flex-1">
      <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-white/65">Profil akun</div>
      <h1 class="mt-1 truncate text-2xl font-extrabold text-white md:text-3xl">{{ $user->name }}</h1>
      <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1.5 text-[11px] text-white/70">
        <span class="inline-flex items-center gap-1.5"><i data-lucide="mail" class="h-3.5 w-3.5"></i>{{ $user->email }}</span>
        <span class="inline-flex items-center gap-1.5"><i data-lucide="phone" class="h-3.5 w-3.5"></i>{{ $user->phone ?: 'Belum ada nomor HP' }}</span>
        <span class="inline-flex items-center gap-1.5"><i data-lucide="calendar-days" class="h-3.5 w-3.5"></i>Bergabung {{ $user->created_at?->format('d M Y') ?? '-' }}</span>
      </div>
    </div>

    <div class="flex shrink-0 flex-wrap gap-2">
      <a href="#informasi" class="btn border border-white/25 bg-white/10 px-4 py-2.5 text-xs text-white transition hover:bg-white/20">
        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>Edit profil
      </a>
      <a href="{{ $homeLink }}" class="btn bg-sun px-4 py-2.5 text-xs font-extrabold text-navy transition hover:bg-[#d9b563]">
        <i data-lucide="{{ $homeIcon }}" class="h-3.5 w-3.5"></i>{{ $homeLabel }}
      </a>
    </div>
  </div>

  @if($isSeller)
    <div class="relative mt-6 grid grid-cols-2 gap-2">
      <a href="{{ route('seller.dashboard') }}" class="rounded-2xl border border-white/15 bg-white/10 p-3.5 shadow-card backdrop-blur transition hover:bg-white/15">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 text-sun"><i data-lucide="layout-dashboard" class="h-4 w-4"></i></span>
        <div class="mt-3 text-sm font-extrabold leading-none text-white">Dasbor penjual</div>
        <div class="mt-1 text-[10px] font-bold text-white/60">Pesanan & laporan toko</div>
      </a>
      <a href="{{ route('seller.store.edit') }}" class="rounded-2xl border border-white/15 bg-white/10 p-3.5 shadow-card backdrop-blur transition hover:bg-white/15">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 text-sun"><i data-lucide="store" class="h-4 w-4"></i></span>
        <div class="mt-3 text-sm font-extrabold leading-none text-white">Pengaturan toko</div>
        <div class="mt-1 text-[10px] font-bold text-white/60">Profil & etalase toko</div>
      </a>
    </div>
  @elseif($isAdmin)
    <div class="relative mt-6 grid grid-cols-2 gap-2">
      <a href="{{ route('admin.dashboard') }}" class="rounded-2xl border border-white/15 bg-white/10 p-3.5 shadow-card backdrop-blur transition hover:bg-white/15">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 text-sun"><i data-lucide="layout-dashboard" class="h-4 w-4"></i></span>
        <div class="mt-3 text-sm font-extrabold leading-none text-white">Dasbor admin</div>
        <div class="mt-1 text-[10px] font-bold text-white/60">Ringkasan Snackin</div>
      </a>
      <a href="{{ route('admin.stores.index') }}" class="rounded-2xl border border-white/15 bg-white/10 p-3.5 shadow-card backdrop-blur transition hover:bg-white/15">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 text-sun"><i data-lucide="store" class="h-4 w-4"></i></span>
        <div class="mt-3 text-sm font-extrabold leading-none text-white">Kelola toko</div>
        <div class="mt-1 text-[10px] font-bold text-white/60">Persetujuan penjual</div>
      </a>
    </div>
  @else
    <div class="relative mt-6 grid grid-cols-2 gap-2 sm:grid-cols-4">
      @foreach([
        ['package', 'Total pesanan', $stats['orders'], route('orders.index')],
        ['truck', 'Sedang diproses', $stats['active'], route('orders.index')],
        ['check-circle-2', 'Selesai', $stats['completed'], route('orders.index')],
        ['star', 'Ulasan', $stats['reviews'], route('reviews.index')],
      ] as [$icon, $label, $value, $href])
        <a href="{{ $href }}" class="rounded-2xl border border-white/15 bg-white/10 p-3.5 shadow-card backdrop-blur transition hover:bg-white/15">
          <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 text-sun"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></span>
          <div class="mt-3 text-2xl font-extrabold leading-none text-white">{{ number_format((int) $value, 0, ',', '.') }}</div>
          <div class="mt-1 text-[10px] font-bold text-white/60">{{ $label }}</div>
        </a>
      @endforeach
    </div>
  @endif
</section>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[1.12fr_.88fr]">
  <div class="space-y-5">
    {{-- ===== INFORMASI AKUN ===== --}}
    <section id="informasi" class="card scroll-mt-28 p-5 md:p-6">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h2 class="flex items-center gap-2 font-extrabold text-navy"><i data-lucide="user-round-cog" class="h-4 w-4 text-accent"></i>Informasi akun</h2>
          <p class="mt-1 text-xs text-ink/45">Perbarui nama, email, dan nomor HP yang dipakai di Snackin.</p>
        </div>
        <span class="chip bg-mint/10 text-[10px] text-mint"><i data-lucide="shield-check" class="h-3 w-3"></i>Akun aman</span>
      </div>

      @if(! $user->email_verified_at)
        <div class="mt-4 flex items-start gap-2.5 rounded-2xl border border-sun/30 bg-sun/10 p-3 text-[11px] text-ink/60">
          <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>
          <div>
            <span class="block font-extrabold text-navy">Email belum terverifikasi</span>
            Cek Gmail untuk link verifikasi, atau <a href="{{ route('verification.notice', ['email' => $user->email]) }}" class="font-extrabold text-accent hover:underline">kirim ulang link</a>.
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('profile.update') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
        @csrf
        @method('PATCH')

        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-ink/40">Nama lengkap</label>
          <input name="name" value="{{ old('name', $user->name) }}" required maxlength="100" placeholder="Nama lengkap" class="field">
          @error('name')<p class="mt-1 text-[11px] text-rose">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-ink/40">Email</label>
          <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="150" placeholder="nama@email.com" class="field">
          @error('email')<p class="mt-1 text-[11px] text-rose">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-ink/40">Nomor HP</label>
          <input name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" placeholder="08xxxxxxxxxx" class="field">
          @error('phone')<p class="mt-1 text-[11px] text-rose">{{ $message }}</p>@enderror
        </div>

        <div class="sm:col-span-2 flex justify-end">
          <button class="btn btn-primary px-5 py-2.5 text-xs"><i data-lucide="save" class="h-3.5 w-3.5"></i>Simpan perubahan</button>
        </div>
      </form>
    </section>

    {{-- ===== GANTI PASSWORD ===== --}}
    <section class="card p-5 md:p-6">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 class="flex items-center gap-2 font-extrabold text-navy"><i data-lucide="lock-keyhole" class="h-4 w-4 text-accent"></i>Keamanan akun</h2>
          <p class="mt-1 text-xs text-ink/45">Ganti password secara berkala supaya akun tetap aman.</p>
        </div>
      </div>

      <div class="mt-4 rounded-2xl border border-accent/20 bg-sandsoft/50 p-3.5">
        <div class="flex items-start gap-2.5">
          <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-white text-accent shadow-card"><i data-lucide="mail-check" class="h-4 w-4"></i></span>
          <div class="min-w-0 flex-1">
            <p class="text-[11px] font-extrabold text-navy">Verifikasi lewat Gmail</p>
            <p class="mt-0.5 text-[10px] leading-relaxed text-ink/50">Minta kode 6 digit ke {{ $user->email }} sebelum menyimpan password baru.</p>
          </div>
        </div>
        <form method="POST" action="{{ route('profile.password.otp') }}" class="mt-2.5">@csrf
          <button class="btn btn-ghost w-full py-2 text-[11px]"><i data-lucide="send" class="h-3.5 w-3.5"></i>Kirim kode ke Gmail</button>
        </form>
      </div>

      <form method="POST" action="{{ route('profile.password') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
        @csrf
        @method('PUT')

        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-ink/40">Password sekarang</label>
          <input type="password" name="current_password" required autocomplete="current-password" placeholder="Masukkan password sekarang" class="field">
          @error('current_password')<p class="mt-1 text-[11px] text-rose">{{ $message }}</p>@enderror
        </div>

        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-ink/40">Kode verifikasi Gmail</label>
          <input name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required placeholder="6 digit kode dari email" class="field font-bold tracking-[.3em]">
          @error('otp')<p class="mt-1 text-[11px] text-rose">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-ink/40">Password baru</label>
          <input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="field">
          @error('password')<p class="mt-1 text-[11px] text-rose">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-ink/40">Ulangi password baru</label>
          <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Ulangi password baru" class="field">
        </div>

        <div class="sm:col-span-2 flex justify-end">
          <button class="btn btn-navy px-5 py-2.5 text-xs"><i data-lucide="shield-check" class="h-3.5 w-3.5"></i>Perbarui password</button>
        </div>
      </form>
    </section>

    {{-- ===== ALAMAT ===== --}}
    <section id="alamat" class="card scroll-mt-28 overflow-hidden">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sand/70 px-5 py-4">
        <div>
          <h2 class="flex items-center gap-2 font-extrabold text-navy"><i data-lucide="map-pin" class="h-4 w-4 text-accent"></i>Alamat pengiriman</h2>
          <p class="mt-0.5 text-[11px] text-ink/40">{{ $addresses->count() }} alamat tersimpan · dipakai saat checkout</p>
        </div>
        <span class="chip bg-accent/10 !px-2.5 !py-1 !text-[10px] text-accent"><i data-lucide="wallet" class="h-3 w-3"></i>COD + e-wallet</span>
      </div>

      <div class="p-5">
        @forelse($addresses as $address)
          <div class="rounded-2xl border p-4 {{ $address->is_default ? 'border-accent/30 bg-accent/5' : 'border-navy/10 bg-white' }}">
            <div class="flex flex-wrap items-start justify-between gap-2">
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-sm font-extrabold text-navy">{{ $address->label }}</span>
                  @if($address->is_default)
                    <span class="chip bg-mint/10 !px-2 !py-0.5 !text-[9px] text-mint"><i data-lucide="check" class="h-2.5 w-2.5"></i>Utama</span>
                  @endif
                </div>
                <p class="mt-1 text-xs font-bold text-navy">{{ $address->recipient }} · {{ $address->phone }}</p>
                <p class="mt-1 text-[11px] leading-relaxed text-ink/55">{{ $address->address }}</p>
                <p class="text-[11px] text-ink/45">{{ $address->city }} {{ $address->postal_code }}</p>
              </div>

              <div class="flex items-center gap-1.5">
                @unless($address->is_default)
                  <form method="POST" action="{{ route('profile.addresses.default', $address) }}">@csrf
                    <button class="grid h-8 w-8 place-items-center rounded-full bg-white text-accent ring-1 ring-accent/20 transition hover:bg-accent hover:text-white" title="Jadikan alamat utama"><i data-lucide="star" class="h-3.5 w-3.5"></i></button>
                  </form>
                @endunless
                <form method="POST" action="{{ route('profile.addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')">@csrf
                  @method('DELETE')
                  <button class="grid h-8 w-8 place-items-center rounded-full bg-white text-rose ring-1 ring-rose/20 transition hover:bg-rose hover:text-white" title="Hapus alamat"><i data-lucide="trash-2" class="h-3.5 w-3.5"></i></button>
                </form>
              </div>
            </div>

            <details class="mt-3">
              <summary class="inline-flex cursor-pointer list-none items-center gap-1 text-[10px] font-bold text-accent transition hover:text-navy">Edit alamat <i data-lucide="chevron-down" class="h-3 w-3"></i></summary>
              <form method="POST" action="{{ route('profile.addresses.update', $address) }}" class="mt-3 grid gap-3 sm:grid-cols-2">
                @csrf
                @method('PATCH')

                <div>
                  <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Label</label>
                  <input name="label" value="{{ $address->label }}" required maxlength="30" placeholder="Rumah / Kantor" class="field !py-2 text-xs">
                </div>
                <div>
                  <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Nama penerima</label>
                  <input name="recipient" value="{{ $address->recipient }}" required maxlength="100" class="field !py-2 text-xs">
                </div>
                <div>
                  <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">No. HP</label>
                  <input name="phone" value="{{ $address->phone }}" required maxlength="30" class="field !py-2 text-xs">
                </div>
                <div>
                  <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Kota / Kabupaten</label>
                  <input name="city" value="{{ $address->city }}" required maxlength="100" class="field !py-2 text-xs">
                </div>
                <div class="sm:col-span-2">
                  <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Alamat lengkap</label>
                  <textarea name="address" rows="2" required maxlength="500" class="field resize-none !py-2 text-xs">{{ $address->address }}</textarea>
                </div>
                <div>
                  <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Kode pos</label>
                  <input name="postal_code" value="{{ $address->postal_code }}" required maxlength="10" class="field !py-2 text-xs">
                </div>
                <label class="flex items-end gap-2 pb-2 text-[11px] font-bold text-ink/60">
                  <input type="checkbox" name="is_default" value="1" @checked($address->is_default) @disabled($address->is_default) class="h-4 w-4 rounded border-navy/20 text-accent focus:ring-accent">
                  Jadikan alamat utama
                </label>
                <div class="sm:col-span-2 flex justify-end">
                  <button class="btn btn-primary px-4 py-2 text-[11px]"><i data-lucide="save" class="h-3.5 w-3.5"></i>Simpan alamat</button>
                </div>
              </form>
            </details>
          </div>
        @empty
          <div class="rounded-2xl border border-dashed border-navy/15 bg-sandsoft/40 p-6 text-center">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-white text-accent shadow-card"><i data-lucide="map-pin-off" class="h-5 w-5"></i></span>
            <p class="mt-3 text-sm font-extrabold text-navy">Belum ada alamat</p>
            <p class="mt-1 text-xs text-ink/45">Tambahkan alamat supaya checkout berikutnya lebih cepat.</p>
          </div>
        @endforelse

        <details class="mt-4 rounded-2xl border border-dashed border-accent/30 bg-sandsoft/40 p-4" @if($errors->hasAny(['label', 'recipient', 'phone', 'address', 'city', 'postal_code'])) open @endif>
          <summary class="flex cursor-pointer list-none items-center gap-2 text-xs font-extrabold text-accent">
            <span class="grid h-7 w-7 place-items-center rounded-full bg-accent text-white"><i data-lucide="plus" class="h-4 w-4"></i></span>
            Tambah alamat baru
          </summary>

          <form method="POST" action="{{ route('profile.addresses.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
            @csrf

            <div>
              <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Label</label>
              <input name="label" value="{{ old('label', 'Rumah') }}" required maxlength="30" placeholder="Rumah / Kantor" class="field !py-2 text-xs">
            </div>
            <div>
              <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Nama penerima</label>
              <input name="recipient" value="{{ old('recipient', $user->name) }}" required maxlength="100" class="field !py-2 text-xs">
            </div>
            <div>
              <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">No. HP</label>
              <input name="phone" value="{{ old('phone', $user->phone) }}" required maxlength="30" placeholder="08xxxxxxxxxx" class="field !py-2 text-xs">
            </div>
            <div>
              <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Kota / Kabupaten</label>
              <input name="city" value="{{ old('city') }}" required maxlength="100" placeholder="Contoh: Medan" class="field !py-2 text-xs">
            </div>
            <div class="sm:col-span-2">
              <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Alamat lengkap</label>
              <textarea name="address" rows="3" required maxlength="500" placeholder="Jalan, nomor rumah, kelurahan, kecamatan…" class="field resize-none !py-2 text-xs">{{ old('address') }}</textarea>
            </div>
            <div>
              <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Kode pos</label>
              <input name="postal_code" value="{{ old('postal_code') }}" required maxlength="10" placeholder="20112" class="field !py-2 text-xs">
            </div>
            <label class="flex items-end gap-2 pb-2 text-[11px] font-bold text-ink/60">
              <input type="checkbox" name="is_default" value="1" class="h-4 w-4 rounded border-navy/20 text-accent focus:ring-accent">
              Jadikan alamat utama
            </label>
            <div class="sm:col-span-2 flex justify-end">
              <button class="btn btn-primary px-4 py-2 text-[11px]"><i data-lucide="plus" class="h-3.5 w-3.5"></i>Tambah alamat</button>
            </div>
          </form>
        </details>
      </div>
    </section>
  </div>

  <aside class="space-y-5">

    {{-- ===== PESANAN TERAKHIR ===== --}}
    <section class="card overflow-hidden">
      <div class="flex items-center justify-between gap-3 border-b border-sand/70 px-5 py-4">
        <div>
          <h2 class="font-extrabold text-navy">Pesanan terakhir</h2>
          <p class="mt-0.5 text-[10px] text-ink/40">Pantau status pesananmu.</p>
        </div>
        <a href="{{ route('orders.index') }}" class="text-[10px] font-bold text-accent">Lihat semua</a>
      </div>

      @forelse($recentOrders as $order)
        @php $tone = $statusTone[$order->status] ?? 'bg-navy/8 text-ink/45'; @endphp
        <a href="{{ route('orders.show', $order) }}" class="flex items-start gap-3 border-b border-navy/5 px-5 py-3.5 last:border-0 transition hover:bg-sandsoft/40">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-navysoft to-navy text-xs font-extrabold text-white">{{ strtoupper(substr($order->store?->name ?? 'S', 0, 1)) }}</span>
          <span class="min-w-0 flex-1">
            <span class="block truncate text-xs font-extrabold text-navy">{{ $order->store?->name ?? 'Toko Snackin' }}</span>
            <span class="mt-0.5 block text-[10px] text-ink/40">{{ $order->order_number }} · {{ $order->created_at?->format('d M Y') }}</span>
            <span class="mt-1 flex flex-wrap items-center gap-2">
              <span class="rounded-full px-2 py-0.5 text-[9px] font-extrabold {{ $tone }}">{{ $statusLabel[$order->status] ?? ucfirst($order->status) }}</span>
              <span class="text-[10px] font-bold text-navy">{{ rupiah($order->total) }}</span>
            </span>
          </span>
          <i data-lucide="chevron-right" class="mt-1 h-4 w-4 shrink-0 text-ink/30"></i>
        </a>
      @empty
        <div class="p-6 text-center">
          <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-sandsoft text-accent"><i data-lucide="package-open" class="h-5 w-5"></i></span>
          <p class="mt-3 text-sm font-extrabold text-navy">Belum ada pesanan</p>
          <p class="mt-1 text-xs text-ink/45">Yuk mulai belanja camilan favoritmu.</p>
          <a href="{{ route('home') }}#katalog" class="btn btn-primary mt-3 px-4 py-2 text-[11px]">Mulai belanja</a>
        </div>
      @endforelse
    </section>

    {{-- ===== INFO PEMBAYARAN ===== --}}
    <section class="relative overflow-hidden rounded-3xl border border-accent/15 bg-gradient-to-br from-sandsoft via-ivory to-mblue/70 p-5 shadow-card">
      <div class="pointer-events-none absolute -right-8 -top-10 h-28 w-28 rounded-full bg-accent/10 blur-2xl"></div>
      <span class="relative grid h-11 w-11 place-items-center rounded-2xl bg-white text-accent shadow-card ring-1 ring-accent/10"><i data-lucide="wallet" class="h-5 w-5"></i></span>
      <h3 class="relative mt-3 font-extrabold text-navy">Pembayaran fleksibel</h3>
      <p class="relative mt-1 text-[11px] leading-relaxed text-ink/55">Pilih COD bayar di tempat atau e-wallet (GoPay, OVO/QRIS, ShopeePay). Tanpa ongkir.</p>
      <a href="{{ route('home') }}#bantuan" class="relative mt-3 inline-flex items-center gap-1 text-[11px] font-extrabold text-accent">Pelajari cara pesan <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i></a>
    </section>

    <form method="POST" action="{{ route('logout') }}" class="card p-4">@csrf
      <button class="btn w-full border border-rose/20 bg-rose/5 px-4 py-2.5 text-xs text-rose transition hover:bg-rose hover:text-white"><i data-lucide="log-out" class="h-3.5 w-3.5"></i>Keluar dari akun</button>
    </form>
  </aside>
</div>
@endsection
