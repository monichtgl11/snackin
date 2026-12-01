@props(['categories' => collect()])
@php
  $me = auth()->user();
  $cartCount = 0;
  $unreadCount = 0;
  if ($me) {
    $unreadCount = $me->inboxNotifications()->unread()->count();
    if ($me->role === 'customer') {
      $cartCount = \App\Models\Cart::where('user_id', $me->id)->first()?->items()->sum('qty') ?? 0;
    }
  }
  $profileRoute = $me
    ? ($me->role === 'seller' ? route('seller.dashboard') : ($me->role === 'admin' ? route('admin.dashboard') : route('profile.index')))
    : route('login');
  $ordersRoute = ! $me
    ? route('login')
    : ($me->role === 'customer' ? route('orders.index') : ($me->role === 'seller' ? route('seller.orders.index') : route('admin.dashboard')));
  $chatRoute = $me ? route('chat') : route('login');
@endphp

<header class="sticky top-0 z-40 bg-ivory/90 backdrop-blur-xl border-b border-accent/15">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex items-center gap-3 md:gap-6 h-[68px]">
      @include('partials.logo', ['word' => 'text-[22px]'])

      <nav class="hidden md:flex items-center gap-1.5 text-[13px] font-bold text-navy/70 xl:gap-2 xl:text-sm">
        <a href="{{ route('home') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('home') && ! request('category') ? 'bg-accent text-white shadow-soft' : 'hover:bg-sand/70 hover:text-navy' }}">Home</a>
        <a href="{{ route('home') }}#katalog" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('products.*') || request('category') ? 'bg-accent text-white shadow-soft' : 'hover:bg-sand/70 hover:text-navy' }}">Jelajah</a>
        <a href="{{ $ordersRoute }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('orders.*') || request()->routeIs('seller.orders.*') ? 'bg-accent text-white shadow-soft' : 'hover:bg-sand/70 hover:text-navy' }}">Pesanan</a>
        <a href="{{ $chatRoute }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('chat*') ? 'bg-accent text-white shadow-soft' : 'hover:bg-sand/70 hover:text-navy' }}">Pesan</a>
      </nav>

      <form action="{{ route('home') }}" method="GET" class="flex-1 min-w-0 hidden sm:block">
        <div class="group flex items-center bg-white rounded-full border border-navy/10 pl-2 pr-1.5 py-1.5 shadow-card focus-within:border-accent/60 focus-within:shadow-[0_0_0_4px_rgba(47,107,79,.16)] transition">
          <div class="hidden md:flex items-center pl-3 pr-3 border-r border-navy/10">
            <i data-lucide="compass" class="w-4 h-4 text-accent"></i>
          </div>
          <input name="q" value="{{ request('q') }}" placeholder="Cari jajanan..." class="flex-1 min-w-0 bg-transparent outline-none px-3 text-sm text-ink placeholder:text-ink/40">
          <button type="button" data-photo-search-open title="Cari dengan foto" class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-navy/60 transition hover:bg-sand hover:text-accent"><i data-lucide="camera" class="w-[18px] h-[18px]"></i></button>
          <button class="btn btn-primary text-sm px-4 sm:px-5 py-2.5">
            <i data-lucide="search" class="w-4 h-4"></i><span class="hidden md:inline">Cari</span>
          </button>
        </div>
      </form>

      <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
        @auth
          <a href="{{ route('notifications.index') }}" class="relative grid place-items-center w-10 h-10 rounded-full text-navy/80 hover:bg-white hover:text-accent transition" title="Notifikasi">
            <i data-lucide="bell" class="w-[22px] h-[22px]"></i>
            @if($unreadCount > 0)
              <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 grid place-items-center rounded-full bg-accent text-white text-[10px] font-extrabold ring-2 ring-ivory">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
            @endif
          </a>
        @endauth

        <a href="{{ $me && $me->role === 'customer' ? route('cart.index') : route($me ? ($me->role === 'seller' ? 'seller.dashboard' : 'admin.dashboard') : 'login') }}" class="relative grid place-items-center w-10 h-10 rounded-full text-navy/80 hover:bg-white hover:text-accent transition" title="{{ $me && $me->role !== 'customer' ? 'Dashboard' : 'Keranjang' }}">
          <i data-lucide="{{ $me && $me->role !== 'customer' && $me ? 'layout-dashboard' : 'shopping-bag' }}" class="w-[22px] h-[22px]"></i>
          @if($cartCount > 0)
            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 grid place-items-center rounded-full bg-accent text-white text-[10px] font-extrabold ring-2 ring-ivory">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
          @endif
        </a>

        @auth
          <div class="relative hidden md:block" data-account>
            <button type="button" onclick="document.getElementById('accountMenu').classList.toggle('hidden')" class="flex items-center gap-2 pl-1 pr-1 py-1 rounded-full hover:bg-white transition">
              <span class="w-9 h-9 rounded-full bg-gradient-to-br from-navy to-navysoft text-white grid place-items-center text-sm font-bold shadow-soft">{{ strtoupper(substr($me->name,0,1)) }}</span>
              <span class="hidden xl:block text-left leading-tight max-w-[110px]">
                <span class="block text-xs font-bold text-navy truncate">{{ $me->name }}</span>
                <span class="block text-[10px] text-ink/50 capitalize">{{ $me->role }}</span>
              </span>
              <i data-lucide="chevron-down" class="hidden xl:block w-4 h-4 text-ink/40"></i>
            </button>
            <div id="accountMenu" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-lift border border-navy/5 p-2 z-50">
              @if($me->role === 'customer')
                <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="user-round" class="w-4 h-4 text-ink/50"></i>Profil saya</a>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="package" class="w-4 h-4 text-ink/50"></i>Pesanan saya</a>
                <a href="{{ route('cart.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="shopping-bag" class="w-4 h-4 text-ink/50"></i>Keranjang</a>
                <a href="{{ route('reviews.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="star" class="w-4 h-4 text-ink/50"></i>Ulasan</a>
              @elseif($me->role === 'seller')
                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="store" class="w-4 h-4 text-ink/50"></i>Dashboard toko</a>
                <a href="{{ route('seller.products.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="box" class="w-4 h-4 text-ink/50"></i>Produk saya</a>
              @else
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="layout-dashboard" class="w-4 h-4 text-ink/50"></i>Dashboard admin</a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="users" class="w-4 h-4 text-ink/50"></i>Pengguna</a>
              @endif
              <a href="{{ route('chat') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="message-circle" class="w-4 h-4 text-ink/50"></i>Pesan</a>
              <a href="{{ route('notifications.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm hover:bg-ivory"><i data-lucide="bell" class="w-4 h-4 text-ink/50"></i>Notifikasi</a>
              <div class="my-1 border-t border-navy/5"></div>
              <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-rose hover:bg-rose/5"><i data-lucide="log-out" class="w-4 h-4"></i>Keluar</button>
              </form>
            </div>
          </div>
        @else
          <a href="{{ route('login') }}" class="hidden sm:inline-flex btn btn-ghost text-sm px-5 py-2.5">Masuk</a>
          <a href="{{ route('register') }}" class="btn btn-primary text-sm px-4 sm:px-5 py-2.5">Daftar</a>
        @endauth
      </div>
    </div>

    <form action="{{ route('home') }}" method="GET" class="sm:hidden pb-3">
      <div class="flex items-center bg-white rounded-full border border-navy/10 pl-4 pr-1.5 py-1 shadow-card focus-within:border-accent/60 transition">
        <i data-lucide="search" class="w-4 h-4 text-accent shrink-0"></i>
        <input name="q" value="{{ request('q') }}" placeholder="Cari jajanan..." class="flex-1 min-w-0 bg-transparent outline-none px-3 py-2 text-sm placeholder:text-ink/40">
        <button type="button" data-photo-search-open title="Cari dengan foto" class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-navy/60 transition hover:bg-sand"><i data-lucide="camera" class="w-[18px] h-[18px]"></i></button>
        <button class="btn btn-navy text-xs px-4 py-2">Cari</button>
      </div>
    </form>
  </div>
</header>