<div class="w-full photo-picker" data-photo-picker>
  <span class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Foto <span class="font-medium normal-case tracking-normal text-ink/35">(opsional)</span></span>

  <div class="flex flex-wrap items-center gap-2">
    <button type="button" data-photo-open class="btn btn-ghost !py-2 !px-3 !text-[11px]">
      <i data-lucide="image-plus" class="w-3.5 h-3.5"></i>Tambah foto
    </button>
    <span class="hidden items-center gap-2 rounded-full bg-mint/10 px-2.5 py-1 text-[10px] text-navy" data-photo-meta>
      <i data-lucide="check-circle-2" class="w-3 h-3 text-mint"></i>
      <span class="max-w-[140px] truncate font-bold" data-photo-name></span>
      <button type="button" data-photo-remove class="text-rose font-extrabold hover:underline">Hapus</button>
    </span>
  </div>

  <div class="hidden mt-2" data-photo-preview-wrap>
    <img src="" alt="Pratinjau foto ulasan" data-photo-preview class="h-20 w-20 rounded-xl object-cover border border-sand">
  </div>

  <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" aria-label="Pilih foto dari galeri" data-photo-gallery class="hidden">
  <input type="file" name="direct_photo" accept="image/*" capture aria-label="Ambil foto langsung dengan kamera" data-photo-camera class="hidden">

  <p class="text-[10px] text-ink/40 mt-1">Boleh tanpa foto · JPG, PNG, atau WebP · maksimal 2 MB.</p>
  @error('photo')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror
  @error('direct_photo')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror

  {{-- Pilihan sumber foto ala marketplace --}}
  <div class="fixed inset-0 z-[100] hidden items-end justify-center bg-navy/45 backdrop-blur-[2px]" data-photo-sheet>
    <div class="w-full max-w-md bg-white rounded-t-3xl p-4 pb-6 shadow-lift">
      <div class="mx-auto h-1 w-10 rounded-full bg-navy/15 mb-4"></div>
      <p class="text-sm font-extrabold text-navy text-center">Tambah foto ulasan</p>
      <p class="text-[10px] text-ink/45 text-center mt-1 mb-4">Pilih sumber fotonya, atau batal kalau tidak ingin pakai foto.</p>

      <button type="button" data-photo-camera-trigger class="w-full flex items-center gap-3 rounded-2xl border border-navy/8 px-4 py-3 text-left hover:bg-ivory transition">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-accent/10 text-accent shrink-0"><i data-lucide="camera" class="w-4 h-4"></i></span>
        <span class="min-w-0">
          <span class="block text-xs font-extrabold text-navy">Ambil dari kamera</span>
          <span class="block text-[10px] text-ink/45">Buka kamera langsung</span>
        </span>
      </button>

      <button type="button" data-photo-gallery-trigger class="w-full flex items-center gap-3 rounded-2xl border border-navy/8 px-4 py-3 text-left hover:bg-ivory transition mt-2">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-navy/8 text-navy shrink-0"><i data-lucide="images" class="w-4 h-4"></i></span>
        <span class="min-w-0">
          <span class="block text-xs font-extrabold text-navy">Pilih dari galeri</span>
          <span class="block text-[10px] text-ink/45">Ambil foto yang sudah tersimpan</span>
        </span>
      </button>

      <button type="button" data-photo-cancel class="w-full rounded-2xl px-4 py-3 mt-3 text-xs font-extrabold text-ink/55 hover:bg-ivory transition">Batal</button>
    </div>
  </div>
</div>
