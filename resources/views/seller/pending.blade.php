@extends('layouts.panel')
@section('title', 'Menunggu verifikasi — Snackin')
@section('eyebrow', 'Toko saya')
@section('heading', 'Menunggu verifikasi')

@section('content')
<div class="max-w-3xl">
  <section class="card p-6 md:p-8">
    <div class="flex items-start gap-4">
      <span class="grid place-items-center w-12 h-12 rounded-2xl bg-sun/15 text-rose shrink-0"><i data-lucide="shield-clock" class="w-6 h-6"></i></span>
      <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-2">
          <h2 class="text-lg md:text-xl font-extrabold text-navy">Toko kamu belum aktif</h2>
          <span class="chip !px-2.5 !py-1 !text-[10px] {{ ($store?->status ?? 'pending') === 'rejected' ? 'bg-rose/10 text-rose' : 'bg-sun/15 text-rose' }}">
            {{ ($store?->status ?? 'pending') === 'rejected' ? 'Ditolak' : 'Menunggu verifikasi' }}
          </span>
        </div>
        <p class="text-sm text-ink/55 mt-2 leading-relaxed">
          @if(($store?->status ?? 'pending') === 'rejected')
            Pengajuan toko ditolak admin. Hubungi tim Snackin untuk memperbaiki data toko, lalu ajukan kembali.
          @else
            Pendaftaran toko kamu sudah kami terima. Admin sedang meninjau nama dan data toko. Setelah disetujui, kamu bisa menambah produk, mengelola pesanan, dan melihat laporan.
          @endif
        </p>
      </div>
    </div>

    @if($store)
      <div class="mt-6 rounded-2xl bg-ivory border border-navy/5 p-4">
        <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35 mb-2">Data toko</div>
        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs">
          <span class="text-ink/50">Nama toko <b class="text-navy ml-1">{{ $store->name }}</b></span>
          <span class="text-ink/50">Status <b class="text-navy ml-1 capitalize">{{ $store->status }}</b></span>
          <span class="text-ink/50">Didaftarkan <b class="text-navy ml-1">{{ $store->created_at?->format('d M Y H:i') }}</b></span>
        </div>
      </div>
    @endif

    <div class="mt-6">
      <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35 mb-3">Yang terjadi berikutnya</div>
      <ol class="space-y-3">
        <li class="flex items-start gap-3">
          <span class="grid place-items-center w-6 h-6 rounded-full bg-mint/15 text-mint text-[10px] font-extrabold shrink-0">1</span>
          <p class="text-xs text-ink/60 pt-1">Admin memeriksa pendaftaran toko di dashboard admin.</p>
        </li>
        <li class="flex items-start gap-3">
          <span class="grid place-items-center w-6 h-6 rounded-full bg-sun/15 text-rose text-[10px] font-extrabold shrink-0">2</span>
          <p class="text-xs text-ink/60 pt-1">Kamu akan mendapat notifikasi di akun ini setelah status berubah.</p>
        </li>
        <li class="flex items-start gap-3">
          <span class="grid place-items-center w-6 h-6 rounded-full bg-navy/8 text-navy text-[10px] font-extrabold shrink-0">3</span>
          <p class="text-xs text-ink/60 pt-1">Jika disetujui, menu produk dan pesanan langsung bisa dipakai.</p>
        </li>
      </ol>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
      <a href="{{ route('seller.store.edit') }}" class="btn btn-primary text-xs px-4 py-2.5"><i data-lucide="settings" class="w-3.5 h-3.5"></i>Kelola data toko</a>
      <a href="{{ route('seller.dashboard') }}" class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>Cek status lagi</a>
      <a href="{{ route('home') }}" class="btn btn-navy text-xs px-4 py-2.5"><i data-lucide="home" class="w-3.5 h-3.5"></i>Kembali ke beranda</a>
    </div>
  </section>
</div>
@endsection
