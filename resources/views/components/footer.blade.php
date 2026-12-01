<footer id="bantuan" class="mt-20 bg-navy text-white/70 relative overflow-hidden border-t border-accent/25">
  <div class="absolute -top-24 -right-16 w-72 h-72 rounded-full bg-accent/20 blur-3xl pointer-events-none"></div>
  <div class="absolute -bottom-24 -left-10 w-72 h-72 rounded-full bg-accent/12 blur-3xl pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 py-14 grid gap-10 md:grid-cols-12 md:gap-12">
    <div class="md:col-span-4">
      @include('partials.logo', ['word' => 'text-xl', 'onDark' => true])
      <p class="mt-4 text-sm leading-relaxed max-w-xs">Jelajahi camilan dari toko lokal pilihan. Cek ulasan, bandingkan pilihan, lalu pesan dengan tenang.</p>
      <div class="mt-5 flex flex-wrap gap-2" id="pembayaran">
        @foreach(['COD', 'GoPay', 'OVO', 'QRIS', 'ShopeePay'] as $pay)
          <span class="chip bg-white/5 text-white/60 border border-white/10">{{ $pay }}</span>
        @endforeach
      </div>
    </div>

    <div class="md:col-span-2">
      <div class="text-xs font-extrabold uppercase tracking-widest text-white/40 mb-4">Jelajahi</div>
      <ul class="space-y-3 text-sm">
        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
        <li><a href="{{ route('home') }}#katalog" class="hover:text-white transition">Semua produk</a></li>
        <li><a href="{{ route('home') }}#kategori" class="hover:text-white transition">Kategori</a></li>
        <li><a href="{{ route('home') }}#toko" class="hover:text-white transition">Toko</a></li>
      </ul>
    </div>

    <div class="md:col-span-2">
      <div class="text-xs font-extrabold uppercase tracking-widest text-white/40 mb-4">Untuk Seller</div>
      <ul class="space-y-3 text-sm">
        <li><a href="{{ route('register', ['role' => 'seller']) }}" class="hover:text-white transition">Buka toko</a></li>
        <li><a href="{{ auth()->check() && auth()->user()->role === 'seller' ? route('seller.products.index') : route('login') }}" class="hover:text-white transition">Kelola produk</a></li>
        <li><a href="{{ auth()->check() && auth()->user()->role === 'seller' ? route('seller.orders.index') : route('login') }}" class="hover:text-white transition">Pesanan masuk</a></li>
        <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar akun</a></li>
      </ul>
    </div>

    <div class="md:col-span-4">
      <div class="text-xs font-extrabold uppercase tracking-widest text-white/40 mb-4">Bantuan</div>
      <ul class="space-y-3 text-sm">
        <li><a href="{{ auth()->check() ? route('profile.index') : route('login') }}" class="hover:text-white transition">Pengaturan akun</a></li>
        <li><a href="{{ route('home') }}#pembayaran" class="hover:text-white transition">Metode pembayaran</a></li>
      </ul>
      <div class="mt-5 space-y-2 text-sm text-white/55">
        <div class="flex items-start gap-3"><i data-lucide="wallet" class="w-4 h-4 text-mint mt-0.5"></i><span>Pilih COD bayar di tempat atau e-wallet (GoPay, OVO/QRIS, ShopeePay). Tanpa ongkir.</span></div>
      </div>
    </div>
  </div>

  <div class="border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/40">
      <span>© {{ date('Y') }} Snackin. Cemilan dari toko lokal pilihan.</span>
      <span class="flex items-center gap-4"><a href="{{ route('home') }}#bantuan" class="hover:text-white/70">Ketentuan</a><a href="{{ route('home') }}#bantuan" class="hover:text-white/70">Privasi</a><a href="{{ route('home') }}#bantuan" class="hover:text-white/70">Keamanan</a></span>
    </div>
  </div>
</footer>
