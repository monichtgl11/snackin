@php
  $me = auth()->user();
  $profileRoute = $me
    ? ($me->role === 'seller' ? route('seller.dashboard') : ($me->role === 'admin' ? route('admin.dashboard') : route('profile.index')))
    : route('login');
  $ordersRoute = ! $me
    ? route('login')
    : ($me->role === 'customer' ? route('orders.index') : ($me->role === 'seller' ? route('seller.orders.index') : route('admin.dashboard')));
  $items = [
    ['house', 'Home', route('home'), request()->routeIs('home')],
    ['compass', 'Jelajah', route('home') . '#katalog', false],
    ['package', 'Pesanan', $ordersRoute, request()->routeIs('orders.*') || request()->routeIs('seller.orders.*')],
    ['message-circle', 'Pesan', $me ? route('chat') : route('login'), request()->routeIs('chat*')],
    ['user-round', 'Profil', $profileRoute, request()->routeIs('profile.*') || request()->routeIs('seller.dashboard') || request()->routeIs('admin.dashboard')],
  ];
@endphp
<nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-xl border-t border-accent/20">
  <div class="grid grid-cols-5 px-1 pb-[env(safe-area-inset-bottom)]">
    @foreach($items as [$icon, $label, $href, $active])
      <a href="{{ $href }}" class="relative flex flex-col items-center justify-center gap-1 py-2.5 rounded-xl {{ $active ? 'text-accent' : 'text-ink/50' }} transition">
        <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
        <span class="text-[10px] font-bold">{{ $label }}</span>
      </a>
    @endforeach
  </div>
</nav>