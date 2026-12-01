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
<x-navbar :categories="$navCategories ?? collect()" />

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

  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', async function () {
      const code = btn.dataset.copy;
      const label = btn.querySelector('[data-copy-label]');
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(code);
        } else {
          const ta = document.createElement('textarea');
          ta.value = code;
          ta.style.position = 'fixed';
          ta.style.opacity = '0';
          document.body.appendChild(ta);
          ta.select();
          document.execCommand('copy');
          ta.remove();
        }
        if (label) {
          const old = label.textContent;
          label.textContent = 'Tersalin!';
          setTimeout(function () { label.textContent = old; }, 1600);
        }
      } catch (err) {
        if (label) label.textContent = code;
      }
    });
  });

  window.addEventListener('load', function () {
    if (window.lucide) lucide.createIcons();
  });
  if (window.lucide) lucide.createIcons();
</script>
@stack('scripts')
</body>
</html>