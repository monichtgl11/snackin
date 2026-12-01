@extends('layouts.panel')
@section('title', 'Kelola toko')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Data toko')

@section('content')
@php
  $s = $editing;
  $formAction = $s ? route('admin.stores.update', $s) : route('admin.stores.store');
@endphp

<div class="flex flex-wrap items-center gap-2 mb-5">
  <span class="chip bg-navy/8 text-navy">{{ $stores->count() }} toko terdaftar</span>
  <span class="chip bg-sun/15 text-rose">{{ $stores->where('status', 'pending')->count() }} menunggu verifikasi</span>
  <span class="chip bg-mint/10 text-mint">{{ $stores->where('status', 'approved')->count() }} aktif</span>
</div>

<div class="grid lg:grid-cols-3 gap-5">
  {{-- ===== FORM ===== --}}
  <div class="lg:col-span-1">
    <div id="form" class="card p-5 lg:sticky lg:top-32 panel-scroll">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent">
        <i data-lucide="{{ $s ? 'pencil' : 'store' }}" class="w-5 h-5"></i>
      </span>
      <h2 class="font-extrabold text-navy mt-3">{{ $s ? 'Ubah toko' : 'Tambah toko baru' }}</h2>
      <p class="text-[11px] text-ink/45 mt-1">
        {{ $s ? 'Perbarui data, logo, dan gambar toko.' : 'Buat toko beserta akun penjualnya, lengkap dengan logo dan banner.' }}
      </p>

      <form method="POST" enctype="multipart/form-data" action="{{ $formAction }}" class="mt-4 space-y-3">
        @csrf
        @if($s) @method('PUT') @endif

        @unless($s)
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Pemilik toko</label>
            <select name="owner_mode" id="ownerMode" class="field text-xs">
              <option value="existing" {{ old('owner_mode') === 'new' ? '' : 'selected' }}>Penjual yang sudah terdaftar</option>
              <option value="new" {{ old('owner_mode') === 'new' ? 'selected' : '' }}>Buat akun penjual baru</option>
            </select>
          </div>
          <div data-owner="existing">
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Pilih penjual</label>
            <select name="user_id" class="field text-xs">
              <option value="">Pilih penjual…</option>
              @foreach($sellers as $u)
                <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} — {{ $u->email }}</option>
              @endforeach
            </select>
            @if($sellers->isEmpty())
              <p class="text-[10px] text-rose mt-1">Semua penjual sudah punya toko. Pilih "Buat akun penjual baru".</p>
            @endif
          </div>
          <div data-owner="new" class="hidden space-y-3">
            <div>
              <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Nama penjual</label>
              <input name="owner_name" value="{{ old('owner_name') }}" class="field text-xs" placeholder="Nama pemilik toko">
            </div>
            <div>
              <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Email penjual</label>
              <input name="owner_email" type="email" value="{{ old('owner_email') }}" class="field text-xs" placeholder="penjual@gmail.com">
            </div>
            <div>
              <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Password <span class="normal-case tracking-normal text-ink/30">(opsional, default: password)</span></label>
              <input name="owner_password" type="text" value="{{ old('owner_password') }}" class="field text-xs" placeholder="Minimal 6 karakter">
            </div>
          </div>
        @else
          <div class="rounded-xl bg-sand/60 border border-navy/5 px-3 py-2.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-ink/40">Pemilik toko</div>
            <div class="text-xs font-bold text-navy">{{ $s->user?->name ?? '—' }}</div>
            <div class="text-[10px] text-ink/45">{{ $s->user?->email ?? 'Akun tidak ditemukan' }}</div>
          </div>
        @endunless

        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Nama toko</label>
          <input name="name" value="{{ old('name', $s?->name) }}" class="field text-xs" placeholder="Contoh: U Bite" required>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Slug <span class="normal-case tracking-normal text-ink/30">(opsional)</span></label>
          <input name="slug" value="{{ old('slug', $s?->slug) }}" class="field text-xs" placeholder="u-bite">
          <p class="text-[10px] text-ink/35 mt-1">Huruf kecil, angka, dan tanda hubung. Dibuat otomatis jika kosong.</p>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Kota</label>
            <input name="city" value="{{ old('city', $s?->city) }}" class="field text-xs" placeholder="Medan">
          </div>
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Status</label>
            <select name="status" class="field text-xs">
              @foreach(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $val => $label)
                <option value="{{ $val }}" {{ old('status', $s?->status ?? 'approved') === $val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Alamat</label>
          <input name="address" value="{{ old('address', $s?->address) }}" class="field text-xs" placeholder="Alamat toko">
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Deskripsi</label>
          <textarea name="description" rows="3" class="field text-xs" placeholder="Ceritakan singkat tentang toko…">{{ old('description', $s?->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-xs font-bold text-navy cursor-pointer">
          <input type="checkbox" name="is_official" value="1" class="accent-accent" {{ old('is_official', $s?->is_official) ? 'checked' : '' }}>
          Tandai sebagai Toko Resmi
        </label>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Logo toko</label>
            <div class="flex items-center gap-2 mb-2">
              <img id="logoPreview" src="{{ $s?->logo_url ?? '' }}" alt="Pratinjau logo" class="w-11 h-11 rounded-xl object-cover bg-sandsoft {{ $s?->logo_url ? '' : 'hidden' }}">
              <span class="text-[10px] text-ink/35">JPG/PNG/WebP · maks 2 MB</span>
            </div>
            <input name="logo" type="file" accept="image/*" data-preview="logoPreview" class="field text-[10px] !py-2">
          </div>
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Gambar / banner</label>
            <div class="flex items-center gap-2 mb-2">
              <img id="bannerPreview" src="{{ $s?->banner ? asset('storage/'.$s->banner) : '' }}" alt="Pratinjau banner" class="w-11 h-11 rounded-xl object-cover bg-sandsoft {{ $s?->banner ? '' : 'hidden' }}">
              <span class="text-[10px] text-ink/35">JPG/PNG/WebP · maks 4 MB</span>
            </div>
            <input name="banner" type="file" accept="image/*" data-preview="bannerPreview" class="field text-[10px] !py-2">
          </div>
        </div>

        <div class="flex gap-2 pt-1">
          <button class="btn btn-primary flex-1 py-3 text-xs">
            <i data-lucide="save" class="w-3.5 h-3.5"></i>{{ $s ? 'Simpan perubahan' : 'Tambah toko' }}
          </button>
          @if($s)
            <a href="{{ route('admin.stores.index') }}" class="btn btn-ghost text-xs px-4 py-3">Batal</a>
          @endif
        </div>
      </form>
    </div>
  </div>

  {{-- ===== LIST ===== --}}
  <section class="lg:col-span-2 card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between gap-3">
      <h2 class="font-extrabold text-navy text-sm">Daftar toko</h2>
      <span class="chip bg-accent/10 text-accent">{{ $stores->count() }} toko</span>
    </div>
    @forelse($stores as $store)
      <div class="px-5 py-4 flex flex-wrap items-center gap-3 border-b border-navy/5 last:border-0">
        <span class="w-12 h-12 rounded-xl overflow-hidden bg-sandsoft grid place-items-center shrink-0 text-accent">
          @if($store->logo_url)<img src="{{ $store->logo_url }}" class="w-full h-full object-cover" alt="">@else<i data-lucide="store" class="w-5 h-5"></i>@endif
        </span>
        <div class="min-w-0 flex-1">
          <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('admin.stores.show', $store) }}" class="text-xs font-extrabold text-navy hover:text-accent truncate">{{ $store->name }}</a>
            @if($store->is_official)<span class="chip !px-2 !py-0.5 !text-[9px] bg-sky/10 text-sky">Resmi</span>@endif
          </div>
          <div class="text-[10px] text-ink/45 truncate">
            {{ $store->user?->name ?? 'Tanpa pemilik' }} · {{ $store->city ?: 'Kota belum diisi' }} · /{{ $store->slug }}
          </div>
          <div class="text-[10px] text-ink/30 mt-0.5">
            Logo: {{ $store->logo ? 'ada' : 'kosong' }} · Gambar: {{ $store->banner ? 'ada' : 'kosong' }} · {{ $store->products()->count() }} produk
          </div>
        </div>
        <span class="chip {{ $store->status === 'approved' ? 'bg-mint/10 text-mint' : ($store->status === 'pending' ? 'bg-sun/15 text-rose' : 'bg-rose/10 text-rose') }}">
          {{ ['approved' => 'Aktif', 'pending' => 'Menunggu', 'rejected' => 'Ditolak'][$store->status] }}
        </span>
        <div class="flex items-center gap-1.5">
          <a href="{{ route('admin.stores.show', $store) }}" class="btn text-[10px] px-3 py-2 bg-navy/8 text-navy" title="Lihat"><i data-lucide="eye" class="w-3 h-3"></i></a>
          <a href="{{ route('admin.stores.edit', $store) }}" class="btn text-[10px] px-3 py-2 bg-sky/10 text-sky" title="Ubah"><i data-lucide="pencil" class="w-3 h-3"></i></a>
          <form method="POST" action="{{ route('admin.stores.destroy', $store) }}" onsubmit="return confirm('Hapus toko {{ $store->name }} beserta file gambarnya?')">
            @csrf @method('DELETE')
            <button class="btn text-[10px] px-3 py-2 bg-rose/8 text-rose" title="Hapus"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
          </form>
        </div>
      </div>
    @empty
      <div class="px-5 py-12 text-center text-xs text-ink/40">Belum ada toko. Tambahkan toko pertama lewat form di samping.</div>
    @endforelse
  </section>
</div>
@endsection

@push('scripts')
<script>
  const ownerMode = document.getElementById('ownerMode');
  function syncOwner() {
    const mode = ownerMode?.value || 'existing';
    document.querySelectorAll('[data-owner]').forEach(el => el.classList.toggle('hidden', el.dataset.owner !== mode));
  }
  ownerMode?.addEventListener('change', syncOwner);
  syncOwner();

  document.querySelectorAll('[data-preview]').forEach(input => {
    input.addEventListener('change', () => {
      const img = document.getElementById(input.dataset.preview);
      if (!img || !input.files[0]) return;
      img.src = URL.createObjectURL(input.files[0]);
      img.classList.remove('hidden');
    });
  });
</script>
@endpush
