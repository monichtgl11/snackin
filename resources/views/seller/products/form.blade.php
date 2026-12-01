@extends('layouts.panel')
@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')
@section('eyebrow', 'Seller workspace')
@section('heading', $product->exists ? 'Edit produk' : 'Tambah produk baru')

@section('content')
@php
  $editing = $product->exists;
  $flavorValues = old('flavors', $product->flavors ?? []);
  if (! is_array($flavorValues)) $flavorValues = [];
@endphp

<form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('seller.products.update', $product) : route('seller.products.store') }}" class="grid lg:grid-cols-3 gap-5">
  @csrf @if($editing)@method('PUT')@endif

  <div class="lg:col-span-2 space-y-5">
    {{-- detail --}}
    <section class="card p-5 md:p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-accent/10 text-accent"><i data-lucide="file-text" class="w-4 h-4"></i></span>
        <div>
          <h2 class="font-extrabold text-navy text-sm">Detail produk</h2>
          <p class="text-[10px] text-ink/40">Informasi yang tampil di halaman produk.</p>
        </div>
      </div>

      <div class="space-y-3.5">
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Nama produk</label>
          <input name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Keripik Singkong Balado" class="field" required>
        </div>
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Kategori</label>
          <select name="category_id" class="field" required>
            @foreach($categories as $c)
              <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
            <optgroup label="Kategori tampilan">
              @foreach(display_categories() as $c)
                <option value="" disabled>{{ $c['name'] }} — segera hadir</option>
              @endforeach
            </optgroup>
          </select>
          <p class="mt-1.5 text-[10px] text-ink/40">Buah dan Minuman sedang disiapkan. Untuk sekarang pilih Cemilan.</p>
        </div>
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Deskripsi</label>
          <textarea name="description" rows="5" placeholder="Bahan, berat/isi, cara penyimpanan, dan info penting lain…" class="field resize-none">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="pt-1">
          <div class="flex items-end justify-between gap-3 mb-1.5">
            <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 block">Pilihan rasa <span class="font-normal normal-case tracking-normal text-ink/30">(opsional)</span></label>
            <button type="button" onclick="addFlavor()" class="text-[10px] font-extrabold text-accent hover:text-navy transition">+ Tambah rasa</button>
          </div>
          <div id="flavorList" class="space-y-2">
            @forelse($flavorValues as $flavor)
              <div class="flex items-center gap-2 flavor-row">
                <input name="flavors[]" value="{{ $flavor }}" maxlength="50" class="field text-xs" placeholder="Contoh: Cokelat">
                <button type="button" onclick="removeFlavor(this)" class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-ink/35 hover:bg-rose/10 hover:text-rose transition" title="Hapus rasa">&times;</button>
              </div>
            @empty
              <div class="flex items-center gap-2 flavor-row">
                <input name="flavors[]" maxlength="50" class="field text-xs" placeholder="Contoh: Cokelat, Keju, Balado">
                <button type="button" onclick="removeFlavor(this)" class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-ink/35 hover:bg-rose/10 hover:text-rose transition" title="Hapus rasa">&times;</button>
              </div>
            @endforelse
          </div>
          <p class="text-[10px] text-ink/40 mt-1.5">Pembeli wajib memilih rasa sebelum memasukkan produk ke keranjang. Bisa pisahkan beberapa rasa dengan koma.</p>
        </div>
      </div>
    </section>

    {{-- pricing --}}
    <section class="card p-5 md:p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-mint/10 text-mint"><i data-lucide="tags" class="w-4 h-4"></i></span>
        <div>
          <h2 class="font-extrabold text-navy text-sm">Harga & stok</h2>
          <p class="text-[10px] text-ink/40">Harga dan stok selalu divalidasi ulang saat checkout.</p>
        </div>
      </div>
      <div class="grid sm:grid-cols-2 gap-3.5">
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Harga (Rp)</label>
          <input name="price" type="number" min="100" value="{{ old('price', $product->price) }}" placeholder="249000" class="field" required>
        </div>
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Stok</label>
          <input name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" placeholder="40" class="field" required>
        </div>
      </div>
      <label class="flex items-center gap-2.5 mt-4 text-xs text-ink/60 cursor-pointer">
        <input type="checkbox" name="is_active" value="1" class="rounded border-navy/20 text-accent focus:ring-accent/30" @checked(old('is_active', $editing ? $product->is_active : true))>
        Tampilkan produk di marketplace
      </label>
    </section>

    {{-- images --}}
    <section class="card p-5 md:p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-sky/10 text-sky"><i data-lucide="images" class="w-4 h-4"></i></span>
        <div>
          <h2 class="font-extrabold text-navy text-sm">Foto produk</h2>
          <p class="text-[10px] text-ink/40">Maksimal 6 gambar, JPG/PNG/WebP, maks. 2 MB per file.</p>
        </div>
      </div>

      @if($editing && $product->images->count())
        <div class="flex flex-wrap gap-2.5 mb-4">
          @foreach($product->images as $img)
            <img src="{{ asset('storage/'.$img->path) }}" alt="Foto produk" class="w-20 h-20 rounded-xl object-cover border border-navy/8">
          @endforeach
        </div>
      @endif

      <label class="flex flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-navy/12 bg-ivory/60 px-4 py-8 cursor-pointer hover:border-accent/50 hover:bg-accent/5 transition text-center">
        <i data-lucide="image-plus" class="w-6 h-6 text-ink/30"></i>
        <span class="text-xs font-bold text-navy">Pilih foto produk</span>
        <span class="text-[10px] text-ink/40">Bisa lebih dari satu</span>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" onchange="showFiles(this)">
      </label>
      <div id="fileNames" class="text-[10px] text-ink/45 mt-2"></div>
    </section>
  </div>

  {{-- side --}}
  <aside>
    <div class="card p-5 lg:sticky lg:top-32">
      <h2 class="font-extrabold text-navy text-sm">{{ $editing ? 'Simpan perubahan' : 'Terbitkan produk' }}</h2>
      <p class="text-[11px] text-ink/45 mt-1.5 leading-relaxed">
        Produk hanya tampil setelah tokomu disetujui admin dan status aktif dicentang.
      </p>
      <div class="mt-4 space-y-2">
        <button class="btn btn-primary w-full py-3 text-sm"><i data-lucide="save" class="w-4 h-4"></i>{{ $editing ? 'Simpan perubahan' : 'Simpan produk' }}</button>
        <a href="{{ route('seller.products.index') }}" class="btn btn-ghost w-full py-3 text-sm">Batal</a>
      </div>
      <div class="mt-5 pt-4 border-t border-navy/5 space-y-2 text-[10px] text-ink/45">
        <div class="flex items-start gap-2"><i data-lucide="shield-check" class="w-3.5 h-3.5 text-mint shrink-0 mt-0.5"></i>Upload divalidasi tipe & ukuran file.</div>
        <div class="flex items-start gap-2"><i data-lucide="lock" class="w-3.5 h-3.5 text-sky shrink-0 mt-0.5"></i>Hanya produk milik tokomu yang bisa diubah.</div>
      </div>
    </div>
  </aside>
</form>
@endsection

@push('scripts')
<script>
  function showFiles(input) {
    const el = document.getElementById('fileNames');
    el.textContent = [...input.files].map(f => f.name).join(', ');
  }

  function addFlavor(value = '') {
    const list = document.getElementById('flavorList');
    if (!list) return;
    if (list.querySelectorAll('.flavor-row').length >= 10) return;

    const row = document.createElement('div');
    row.className = 'flex items-center gap-2 flavor-row';
    row.innerHTML = '<input name="flavors[]" maxlength="50" class="field text-xs" placeholder="Contoh: Cokelat">' +
      '<button type="button" class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-ink/35 hover:bg-rose/10 hover:text-rose transition" title="Hapus rasa">&times;</button>';
    row.querySelector('input').value = value;
    row.querySelector('button').addEventListener('click', () => removeFlavor(row.querySelector('button')));
    list.appendChild(row);
    row.querySelector('input').focus();
  }

  function removeFlavor(button) {
    const list = document.getElementById('flavorList');
    const rows = list.querySelectorAll('.flavor-row');
    if (rows.length <= 1) {
      const input = button.closest('.flavor-row')?.querySelector('input');
      if (input) input.value = '';
      return;
    }
    button.closest('.flavor-row')?.remove();
  }
</script>
@endpush
