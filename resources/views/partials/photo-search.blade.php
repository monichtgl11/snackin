{{-- Sheet pencarian foto: dipakai oleh tombol kamera di search bar & tombol + di bottom nav --}}
<div data-photo-search-sheet class="fixed inset-0 z-[70] hidden items-end justify-center bg-navy/45 p-0 backdrop-blur-sm md:items-center md:p-4">
  <div class="w-full max-w-md rounded-t-3xl bg-white p-5 shadow-lift md:rounded-3xl">
    <div class="flex items-start justify-between gap-3">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-accent">Pencarian pintar</div>
        <h3 class="mt-1 text-lg font-extrabold text-navy">Cari jajanan dari foto</h3>
        <p class="mt-1 text-xs text-ink/50">Ambil atau pilih foto, lalu kami cari produk paling mirip.</p>
      </div>
      <button type="button" data-photo-search-close class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-sandsoft text-ink/50 transition hover:bg-sand hover:text-navy" aria-label="Tutup"><i data-lucide="x" class="w-4 h-4"></i></button>
    </div>

    <form method="POST" action="{{ route('photo.search') }}" enctype="multipart/form-data" data-photo-search-form class="mt-4">
      @csrf
      <label class="relative grid aspect-[4/3] cursor-pointer place-items-center overflow-hidden rounded-2xl border-2 border-dashed border-accent/30 bg-sandsoft transition hover:border-accent/60">
        <img data-photo-preview alt="Pratinjau foto jajanan" class="hidden h-full w-full object-cover">
        <span data-photo-empty class="flex flex-col items-center gap-2 text-center">
          <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-accent shadow-card"><i data-lucide="camera" class="w-6 h-6"></i></span>
          <span class="text-xs font-bold text-navy">Ketuk untuk pilih foto</span>
          <span class="text-[10px] text-ink/45">JPG, PNG, atau WEBP maks. 3 MB</span>
        </span>
        <input type="file" name="photo" accept="image/*" data-photo-input class="sr-only">
      </label>

      <input type="text" name="keyword" placeholder="Opsional: ketik nama jajanan, mis. keripik" class="field mt-3 !rounded-xl" autocomplete="off">

      <div class="mt-3 grid grid-cols-2 gap-2">
        <button type="button" data-photo-gallery-trigger class="btn btn-ghost !rounded-xl px-3 py-2.5 text-xs"><i data-lucide="image" class="w-4 h-4"></i>Galeri</button>
        <button type="button" data-photo-camera-trigger class="btn btn-ghost !rounded-xl px-3 py-2.5 text-xs"><i data-lucide="scan-line" class="w-4 h-4"></i>Ambil foto</button>
      </div>

      <p data-photo-error class="mt-2 hidden text-[11px] font-bold text-rose"></p>

      <button type="submit" class="btn btn-primary mt-4 w-full py-3 text-sm"><i data-lucide="sparkles" class="w-4 h-4"></i>Cari produk serupa</button>
    </form>
  </div>
</div>

@push('scripts')
<script>
(function () {
  var sheet = document.querySelector('[data-photo-search-sheet]');
  if (!sheet) return;

  var input = sheet.querySelector('[data-photo-input]');
  var preview = sheet.querySelector('[data-photo-preview]');
  var empty = sheet.querySelector('[data-photo-empty]');
  var error = sheet.querySelector('[data-photo-error]');
  var form = sheet.querySelector('[data-photo-search-form]');
  var previewUrl = null;

  function open() {
    sheet.classList.remove('hidden');
    sheet.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }
  function close() {
    sheet.classList.add('hidden');
    sheet.classList.remove('flex');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-photo-search-open]').forEach(function (btn) {
    btn.addEventListener('click', function (e) { e.preventDefault(); open(); });
  });
  sheet.querySelectorAll('[data-photo-search-close]').forEach(function (btn) {
    btn.addEventListener('click', close);
  });
  sheet.addEventListener('click', function (e) { if (e.target === sheet) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });

  sheet.querySelector('[data-photo-gallery-trigger]').addEventListener('click', function () {
    input.removeAttribute('capture');
    input.click();
  });
  sheet.querySelector('[data-photo-camera-trigger]').addEventListener('click', function () {
    input.setAttribute('capture', 'environment');
    input.click();
  });

  input.addEventListener('change', function () {
    var file = input.files && input.files[0] ? input.files[0] : null;
    error.classList.add('hidden');
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = null;
    if (!file) {
      preview.classList.add('hidden');
      preview.removeAttribute('src');
      empty.classList.remove('hidden');
      return;
    }
    previewUrl = URL.createObjectURL(file);
    preview.src = previewUrl;
    preview.classList.remove('hidden');
    empty.classList.add('hidden');
  });

  form.addEventListener('submit', function (e) {
    var hasFile = input.files && input.files.length > 0;
    var hasKeyword = form.querySelector('[name="keyword"]').value.trim().length > 0;
    if (!hasFile && !hasKeyword) {
      e.preventDefault();
      error.textContent = 'Pilih foto atau ketik nama jajanan dulu ya.';
      error.classList.remove('hidden');
    }
  });
})();
</script>
@endpush
