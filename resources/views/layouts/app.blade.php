<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Snackin — Cemilan enak dari banyak toko')</title>
<meta name="description" content="@yield('meta_description', 'Snackin adalah marketplace cemilan multi-vendor: belanja camilan pilihan dari banyak toko dalam satu keranjang.')">
@include('partials.theme')
@stack('head')
</head>
<body class="bg-ivory text-ink font-sans antialiased safe-bottom">

<x-navbar />

{{-- ===== FLASH / ALERT ===== --}}
<div class="max-w-7xl mx-auto px-4">
  @if(session('ok'))
    <div id="flashOk" class="mt-4 flex items-start gap-3 rounded-2xl border border-mint/25 bg-mint/10 px-4 py-3 text-sm text-navy animate-rise">
      <i data-lucide="check-circle-2" class="w-5 h-5 text-mint shrink-0 mt-0.5"></i>
      <div class="flex-1">{{ session('ok') }}</div>
      <button type="button" onclick="document.getElementById('flashOk').remove()" class="text-ink/40 hover:text-ink"><i data-lucide="x" class="w-4 h-4"></i></button>
    </div>
  @endif
  @if($errors->any())
    <div class="mt-4 flex items-start gap-3 rounded-2xl border border-rose/25 bg-rose/10 px-4 py-3 text-sm text-navy animate-rise">
      <i data-lucide="alert-triangle" class="w-5 h-5 text-rose shrink-0 mt-0.5"></i>
      <div class="flex-1 space-y-0.5">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    </div>
  @endif
</div>

{{-- ===== CONTENT ===== --}}
<main class="max-w-7xl mx-auto px-4 py-8 md:py-12">
  @yield('content')
</main>

<x-footer />
<x-bottom-nav />
@include('partials.photo-search')

<script>
  document.addEventListener('click', function (e) {
    const menu = document.getElementById('accountMenu');
    if (menu && !e.target.closest('[data-account]')) menu.classList.add('hidden');
  });

  function pad2(n) { return String(n).padStart(2, '0'); }
  function renderCountdowns() {
    document.querySelectorAll('[data-countdown]').forEach(function (el) {
      const target = new Date(el.dataset.countdown).getTime();
      if (!Number.isFinite(target)) return;
      const diff = target - Date.now();
      if (diff <= 0) { el.textContent = 'Berakhir'; return; }
      const total = Math.floor(diff / 1000);
      const days = Math.floor(total / 86400);
      const hours = Math.floor((total % 86400) / 3600);
      const minutes = Math.floor((total % 3600) / 60);
      const seconds = total % 60;
      el.textContent = days > 0
        ? days + 'h ' + pad2(hours) + ':' + pad2(minutes) + ':' + pad2(seconds)
        : pad2(hours) + ':' + pad2(minutes) + ':' + pad2(seconds);
    });
  }
  renderCountdowns();
  setInterval(renderCountdowns, 1000);

  // Pemilih bintang ulasan produk: klik bintang, bukan mengetik angka.
  document.querySelectorAll('[data-star-picker]').forEach(function (picker) {
    if (picker.dataset.ready) return;
    picker.dataset.ready = '1';

    var input = picker.querySelector('input[type="hidden"]');
    var buttons = Array.prototype.slice.call(picker.querySelectorAll('.star-btn'));
    var label = picker.querySelector('[data-star-label]');

    function render(value, persist) {
      value = Number(value) || 0;
      if (persist && input) input.value = String(value);
      buttons.forEach(function (button) {
        var on = Number(button.dataset.starValue) <= value;
        var svg = button.querySelector('svg');
        if (svg) svg.style.color = on ? '#9A752B' : 'rgba(39,64,49,.15)';
      });
      if (label) label.textContent = value ? value + ' bintang' : 'Pilih bintang';
    }

    buttons.forEach(function (button) {
      var value = Number(button.dataset.starValue);
      button.addEventListener('click', function () { render(value, true); });
      button.addEventListener('mouseenter', function () { render(value, false); });
      button.addEventListener('mouseleave', function () { render(input ? input.value : 0, false); });
    });
    render(input ? input.value : 5, false);
  });

  // Tombol "Tambah foto" ulasan: pilih kamera atau galeri lewat popup.
  document.querySelectorAll('[data-photo-picker]').forEach(function (picker) {
    if (picker.dataset.ready) return;
    picker.dataset.ready = '1';

    var sheet = picker.querySelector('[data-photo-sheet]');
    var camera = picker.querySelector('[data-photo-camera]');
    var gallery = picker.querySelector('[data-photo-gallery]');
    var preview = picker.querySelector('[data-photo-preview]');
    var previewWrap = picker.querySelector('[data-photo-preview-wrap]');
    var meta = picker.querySelector('[data-photo-meta]');
    var name = picker.querySelector('[data-photo-name]');
    var previewUrl = null;

    function openSheet() {
      sheet.classList.remove('hidden');
      sheet.classList.add('flex');
    }

    function closeSheet() {
      sheet.classList.add('hidden');
      sheet.classList.remove('flex');
    }

    function sync(input) {
      var file = input && input.files ? input.files[0] : null;
      var other = input === camera ? gallery : camera;

      if (file && other) other.value = '';
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = null;

      if (file) {
        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        previewWrap.classList.remove('hidden');
        meta.classList.remove('hidden');
        meta.classList.add('flex');
        name.textContent = file.name;
      } else {
        preview.removeAttribute('src');
        previewWrap.classList.add('hidden');
        meta.classList.add('hidden');
        meta.classList.remove('flex');
        name.textContent = '';
      }
    }

    picker.querySelector('[data-photo-open]').addEventListener('click', openSheet);
    picker.querySelector('[data-photo-camera-trigger]').addEventListener('click', function () {
      closeSheet();
      camera.click();
    });
    picker.querySelector('[data-photo-gallery-trigger]').addEventListener('click', function () {
      closeSheet();
      gallery.click();
    });
    picker.querySelector('[data-photo-cancel]').addEventListener('click', closeSheet);
    picker.querySelector('[data-photo-remove]').addEventListener('click', function () {
      camera.value = '';
      gallery.value = '';
      sync(null);
    });

    sheet.addEventListener('click', function (e) {
      if (e.target === sheet) closeSheet();
    });
    camera.addEventListener('change', function () { sync(camera); });
    gallery.addEventListener('change', function () { sync(gallery); });
    sync(null);
  });

  window.addEventListener('load', function () {
    if (window.lucide) lucide.createIcons();
  });
  if (window.lucide) lucide.createIcons();
</script>
@stack('scripts')
</body>
</html>
