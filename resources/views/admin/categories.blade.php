@extends('layouts.panel')
@section('title', 'Kategori')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Kategori produk')

@section('content')
@php $displayCategories = display_categories(); @endphp

<div class="grid lg:grid-cols-3 gap-5">
  {{-- add form --}}
  <section class="lg:col-span-1">
    <div class="card p-5 lg:sticky lg:top-32">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent"><i data-lucide="folder-plus" class="w-5 h-5"></i></span>
      <h2 class="font-extrabold text-navy mt-3">Tambah kategori</h2>
      <p class="text-xs text-ink/45 mt-1">Kategori dipakai penjual saat menambah produk dan pembeli saat memfilter.</p>
      <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-4 space-y-3">@csrf
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Nama kategori</label>
          <input name="name" value="{{ old('name') }}" placeholder="Contoh: Kecantikan" class="field" required>
        </div>
        <button class="btn btn-primary w-full py-3 text-sm"><i data-lucide="plus" class="w-4 h-4"></i>Simpan kategori</button>
      </form>
      <div class="mt-4 flex items-start gap-2 rounded-xl bg-ivory p-3 text-[11px] text-ink/45">
        <i data-lucide="info" class="w-3.5 h-3.5 text-sky shrink-0 mt-0.5"></i>
        <span>Slug dibuat otomatis. Kategori yang masih dipakai produk tidak bisa dihapus. Buah &amp; Minuman adalah kategori tampilan (segera hadir).</span>
      </div>
    </div>
  </section>

  {{-- list --}}
  <section class="lg:col-span-2 card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Katalog</div>
        <h2 class="font-extrabold text-navy mt-0.5">Daftar kategori</h2>
      </div>
      <span class="chip bg-navy/5 text-ink/50">{{ $categories->count() + count($displayCategories) }} kategori</span>
    </div>

    @forelse($categories as $c)
      <div class="px-5 py-3.5 flex flex-wrap items-center gap-3 border-b border-navy/5 last:border-0 hover:bg-ivory/50 transition">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-sandsoft text-navy/60"><i data-lucide="tag" class="w-4 h-4"></i></span>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-navy">{{ $c->name }}</div>
          <div class="text-[10px] text-ink/35">/{{ $c->slug }}</div>
        </div>
        <span class="chip bg-accent/10 text-accent">{{ $c->products_count }} produk</span>
        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')
          <button class="btn text-[10px] px-3 py-2 bg-rose/8 text-rose hover:bg-rose/15"><i data-lucide="trash-2" class="w-3 h-3"></i>Hapus</button>
        </form>
      </div>
    @empty
      <div class="px-5 py-12 text-center">
        <div class="w-12 h-12 rounded-2xl bg-ivory grid place-items-center mx-auto text-ink/25"><i data-lucide="folder-open" class="w-5 h-5"></i></div>
        <p class="text-xs text-ink/40 mt-2">Belum ada kategori. Tambahkan kategori pertama di samping.</p>
      </div>
    @endforelse

    @foreach($displayCategories as $c)
      <div class="px-5 py-3.5 flex flex-wrap items-center gap-3 border-b border-navy/5 last:border-0 bg-ivory/30">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-sandsoft text-navy/60"><i data-lucide="{{ $c['icon'] }}" class="w-4 h-4"></i></span>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-navy">{{ $c['name'] }}</div>
          <div class="text-[10px] text-ink/35">/{{ $c['slug'] }} · kategori tampilan</div>
        </div>
        <span class="chip bg-sun/15 text-rose">Segera hadir</span>
      </div>
    @endforeach
  </section>
</div>
@endsection
