<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') · Snackin</title>
@include('partials.theme')
@stack('head')
</head>
<body class="bg-ivory text-ink font-sans antialiased">

@php
  $panelUser = auth()->user();
  $role = $panelUser->role;
  $unreadPanel = $panelUser->inboxNotifications()->unread()->count();
  $nav = $role === 'admin' ? [
      ['admin.dashboard', 'layout-dashboard', 'Ringkasan', 'Ikhtisar marketplace'],
      ['admin.users', 'users', 'Pengguna', 'Pembeli & penjual'],
      ['admin.stores.index', 'store', 'Toko', 'Data & gambar toko'],
      ['admin.categories', 'tags', 'Kategori', 'Struktur katalog'],
      ['admin.moderation.products', 'shield-check', 'Moderasi', 'Produk & ulasan'],
      ['admin.commissions.index', 'percent', 'Komisi', 'Rate & pendapatan'],
      ['chat', 'message-circle', 'Chat', 'Pesan & bantuan'],
      ['notifications.index', 'bell', 'Notifikasi', 'Info terbaru'],
  ] : [
      ['seller.dashboard', 'layout-dashboard', 'Ringkasan', 'Performa toko'],
      ['seller.store.edit', 'settings', 'Kelola toko', 'Nama, alamat & gambar'],
      ['seller.reports', 'bar-chart-3', 'Laporan', 'Omzet & filter tanggal'],
      ['seller.products.index', 'box', 'Produk', 'Katalog toko'],
      ['seller.orders.index', 'shopping-bag', 'Pesanan', 'Pesanan masuk'],
      ['chat', 'message-circle', 'Chat', 'Pesan & bantuan'],
      ['notifications.index', 'bell', 'Notifikasi', 'Info terbaru'],
      ['home', 'store', 'Lihat marketplace', 'Belanja di Snackin'],
  ];
  if ($role === 'seller' && $panelUser->store && $panelUser->store->status === 'approved') {
      $nav[] = ['store.show', 'external-link', 'Halaman toko', 'Lihat toko publik'];
  }
@endphp

<div class="min-h-screen md:flex">

  {{-- ===== SIDEBAR ===== --}}
  <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-[268px] bg-navy text-white/80 flex flex-col -translate-x-full md:translate-x-0 md:sticky md:top-0 md:h-screen transition-transform duration-300 panel-scroll overflow-y-auto">
    <div class="absolute -top-20 -right-16 w-48 h-48 rounded-full bg-accent/15 blur-3xl pointer-events-none"></div>

    <div class="relative px-5 h-[72px] flex items-center gap-2.5 shrink-0">
      @include('partials.logo', ['word' => 'text-xl', 'onDark' => true])
      <button type="button" onclick="toggleSidebar()" class="md:hidden ml-auto text-white/50 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>

    <div class="relative px-4 pb-4">
      <div class="rounded-2xl bg-white/5 border border-white/10 p-3.5 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent2 to-accent text-white grid place-items-center font-extrabold shrink-0">{{ strtoupper(substr($panelUser->name,0,1)) }}</div>
        <div class="min-w-0">
          <div class="text-sm font-bold text-white truncate">{{ $panelUser->name }}</div>
          <div class="text-[11px] text-white/45 capitalize flex items-center gap-1"><i data-lucide="{{ $role === 'admin' ? 'shield' : 'store' }}" class="w-3 h-3"></i>{{ $role === 'admin' ? 'Administrator' : 'Penjual' }}</div>
        </div>
      </div>
    </div>

    <div class="px-4 pb-2 text-[10px] font-extrabold uppercase tracking-[.18em] text-white/30">Menu utama</div>
    <nav class="relative px-3 space-y-1">
      @foreach($nav as [$routeName, $icon, $label, $desc])
        @php
          $active = request()->routeIs($routeName);
          $navUrl = $routeName === 'store.show' ? route('store.show', $panelUser->store) : route($routeName);
        @endphp
        <a href="{{ $navUrl }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $active ? 'bg-white/10 text-white shadow-soft' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
          <span class="grid place-items-center w-9 h-9 rounded-lg {{ $active ? 'bg-accent text-white' : 'bg-white/5 text-white/60 group-hover:text-white' }} transition">
            <i data-lucide="{{ $icon }}" class="w-[18px] h-[18px]"></i>
          </span>
          <span class="min-w-0">
            <span class="block text-sm font-bold leading-tight">{{ $label }}</span>
            <span class="block text-[10px] text-white/35 leading-tight">{{ $desc }}</span>
          </span>
          @if($active)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-sun shadow-[0_0_10px_rgba(217,181,99,.8)]"></span>@endif
        </a>
      @endforeach
    </nav>

    @if($role === 'admin')
      <div class="px-4 pt-6 pb-2 text-[10px] font-extrabold uppercase tracking-[.18em] text-white/30">Lainnya</div>
      <nav class="relative px-3 space-y-1">
        <a href="{{ route('home') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-white/60 hover:bg-white/5 hover:text-white transition">
          <span class="grid place-items-center w-9 h-9 rounded-lg bg-white/5 text-white/60 group-hover:text-white"><i data-lucide="store" class="w-[18px] h-[18px]"></i></span>
          <span class="text-sm font-bold">Lihat marketplace</span>
        </a>
      </nav>
    @endif

    <div class="relative mt-auto p-4">
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="w-full flex items-center justify-center gap-2 rounded-xl border border-white/10 px-4 py-2.5 text-sm font-bold text-white/60 hover:bg-white/5 hover:text-white transition">
          <i data-lucide="log-out" class="w-4 h-4"></i>Keluar
        </button>
      </form>
      <p class="mt-3 text-center text-[10px] text-white/25">Snackin Panel · {{ now()->format('Y') }}</p>
    </div>
  </aside>

  <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-navy/50 backdrop-blur-sm hidden md:hidden"></div>

  {{-- ===== MAIN ===== --}}
  <div class="flex-1 min-w-0 md:ml-0">
    <header class="sticky top-0 z-30 bg-ivory/90 backdrop-blur-xl border-b border-accent/15">
      <div class="h-[72px] px-4 md:px-8 flex items-center gap-3">
        <button type="button" onclick="toggleSidebar()" class="md:hidden grid place-items-center w-10 h-10 rounded-xl bg-white border border-navy/10 text-navy"><i data-lucide="menu" class="w-5 h-5"></i></button>
        <div class="min-w-0">
          <div class="text-[11px] font-bold uppercase tracking-widest text-ink/35">@yield('eyebrow', $role === 'admin' ? 'Admin workspace' : 'Seller workspace')</div>
          <h1 class="text-lg md:text-xl font-extrabold text-navy leading-tight truncate">@yield('heading', 'Dashboard')</h1>
        </div>
        <div class="ml-auto flex items-center gap-2">
          <a href="{{ route('notifications.index') }}" class="relative grid place-items-center w-10 h-10 rounded-full bg-white border border-navy/10 text-navy" title="Notifikasi">
            <i data-lucide="bell" class="w-[18px] h-[18px]"></i>
            @if($unreadPanel > 0)<span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 grid place-items-center rounded-full bg-accent text-white text-[10px] font-extrabold ring-2 ring-ivory">{{ $unreadPanel > 9 ? '9+' : $unreadPanel }}</span>@endif
          </a>
          <a href="{{ route('home') }}" class="hidden sm:inline-flex btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="store" class="w-3.5 h-3.5"></i>Marketplace</a>
          <a href="{{ $role === 'admin' ? route('admin.dashboard') : route('seller.dashboard') }}" class="grid place-items-center w-10 h-10 rounded-full bg-navy text-white font-bold shadow-soft">{{ strtoupper(substr($panelUser->name,0,1)) }}</a>
        </div>
      </div>
    </header>

    <div class="w-full max-w-[1400px] mx-auto px-4 md:px-8 py-8 md:py-10">
      @if(session('ok'))
        <div id="flashOk" class="mb-5 flex items-start gap-3 rounded-2xl border border-mint/25 bg-mint/10 px-4 py-3 text-sm text-navy animate-rise">
          <i data-lucide="check-circle-2" class="w-5 h-5 text-mint shrink-0 mt-0.5"></i>
          <div class="flex-1">{{ session('ok') }}</div>
          <button type="button" onclick="document.getElementById('flashOk').remove()" class="text-ink/40 hover:text-ink"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
      @endif
      @if($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-rose/25 bg-rose/10 px-4 py-3 text-sm text-navy animate-rise">
          <i data-lucide="alert-triangle" class="w-5 h-5 text-rose shrink-0 mt-0.5"></i>
          <div class="flex-1 space-y-0.5">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
      @endif

      @yield('content')
    </div>
  </div>
</div>

<script>
  function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebarOverlay');
    const open = sb.classList.contains('-translate-x-full');
    sb.classList.toggle('-translate-x-full', !open);
    ov.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);
  }
  document.addEventListener('DOMContentLoaded', () => { if (window.lucide) lucide.createIcons(); });
  if (window.lucide) lucide.createIcons();
</script>
@stack('scripts')
</body>
</html>
