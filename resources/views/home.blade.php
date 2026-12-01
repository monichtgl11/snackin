@extends('layouts.marketplace')
@section('title', 'Snackin — Cemilan favorit dari toko lokal pilihan')
@section('meta_description', 'Belanja camilan dari banyak toko pilihan di Snackin. Pilih jajanan favorit, cek ulasan, dan bayar dengan COD atau e-wallet.')

@section('content')
@php
  $activeTab = (string) request('tab', 'semua');
  $categories = $categories ?? collect();
  $showcaseCategories = $showcaseCategories ?? collect();
  $stores = $stores ?? collect();
  $bestsellers = $bestsellers ?? collect();
  $stats = $stats ?? [];

  $feedTabs = [
    ['semua', 'Semua'],
    ['official', 'Toko Resmi'],
  ];
  foreach ($categories->take(6) as $c) {
    $feedTabs[] = [$c->slug, $c->name . ($c->products_count ? ' ' . $c->products_count : '')];
  }
@endphp

{{-- ================= HERO CAROUSEL ================= --}}
<x-hero-carousel :slides="$heroSlides ?? []" />

{{-- ================= KATEGORI ================= --}}
<section id="kategori" class="mt-10 scroll-mt-28">
  <x-section-header
    label="Pilih suasana ngemil"
    title="Mau ngemil yang mana hari ini?"
    :href="route('home') . '#kategori'"
    link-label="Semua kategori"
  />

  @if($showcaseCategories->count())
    <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
      @foreach($showcaseCategories->take(8) as $category)
        <x-category-card :category="$category" />
      @endforeach
    </div>
  @else
    <x-empty-state
      icon="layout-grid"
      title="Belum ada kategori"
      message="Kategori akan muncul setelah admin menambahkannya."
      :action-href="route('home') . '#produk'"
      action-label="Lihat produk"
    />
  @endif
</section>

{{-- ================= BEST SELLER ================= --}}
<section id="produk" class="mt-10 scroll-mt-28">
  <x-section-header
    label="Paling dicari"
    title="Jajanan best seller"
    :href="route('home') . '#katalog'"
    link-label="Lihat semua"
  />

  @if($bestsellers->count())
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
      @foreach($bestsellers->take(8) as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>
  @else
    <x-empty-state
      icon="package-search"
      title="Belum ada produk"
      message="Produk dari toko yang sudah disetujui akan tampil di sini."
      :action-href="route('register', ['role' => 'seller'])"
      action-label="Buka toko"
    />
  @endif
</section>

{{-- ================= SEMUA JAJANAN / KATALOG ================= --}}
<section id="katalog" class="mt-10 scroll-mt-28">
  <x-section-header
    label="Explore"
    title="Semua jajanan"
    :href="route('home') . '#katalog'"
    link-label="Semua jajanan"
  />

  @if($filtering)
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
      <div>
        <p class="text-xs text-ink/50">{{ $results->total() }} produk · diurutkan dari yang {{ ['terlaris' => 'paling laris', 'price_asc' => 'harga terendah', 'price_desc' => 'harga tertinggi', 'rating' => 'rating tertinggi'][$sort] ?? 'paling laris' }}</p>
        @if(request('q'))<p class="mt-1 text-sm font-extrabold text-navy">Hasil untuk “{{ request('q') }}”</p>@endif
      </div>
      <a href="{{ route('home') }}" class="btn btn-ghost px-4 py-2.5 text-xs"><i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>Reset</a>
    </div>

    <form method="GET" class="card mb-5 p-4">
      <input type="hidden" name="q" value="{{ request('q') }}">
      @if(request('store'))<input type="hidden" name="store" value="{{ request('store') }}">@endif
      <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <div><label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Kategori</label>
          <select name="category" class="field"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>@endforeach</select>
        </div>
        <div><label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Harga minimum</label><input name="min" value="{{ request('min') }}" type="number" min="0" placeholder="Rp 0" class="field"></div>
        <div><label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Harga maksimum</label><input name="max" value="{{ request('max') }}" type="number" min="0" placeholder="Tanpa batas" class="field"></div>
        <div><label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-ink/40">Urutkan</label>
          <select name="sort" class="field">
            <option value="terlaris" @selected($sort === 'terlaris')>Terlaris</option>
            <option value="price_asc" @selected($sort === 'price_asc')>Harga terendah</option>
            <option value="price_desc" @selected($sort === 'price_desc')>Harga tertinggi</option>
            <option value="rating" @selected($sort === 'rating')>Rating tertinggi</option>
          </select>
        </div>
        <div class="flex items-end"><button class="btn btn-primary w-full py-3 text-xs"><i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>Terapkan</button></div>
      </div>
    </form>

    @if($results->count())
      <div class="grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-5">
        @foreach($results as $product)
          <x-product-card :product="$product" />
        @endforeach
      </div>
      <div class="mt-6">{{ $results->links() }}</div>
    @else
      <x-empty-state icon="search-x" title="Belum ada produk yang cocok" message="Coba ubah kata kunci atau rentang harga." :action-href="route('home')" action-label="Reset filter" />
    @endif
  @else
    <div class="no-scrollbar -mx-4 flex gap-5 overflow-x-auto border-b border-navy/10 px-4 md:mx-0 md:px-0">
      @foreach($feedTabs as [$value, $label])
        <button type="button" data-feed-tab="{{ $value }}" class="relative shrink-0 pb-3 text-xs font-bold transition {{ $activeTab === $value ? 'text-accent' : 'text-ink/45 hover:text-navy' }}">
          {{ $label }}
          @if($activeTab === $value)<span class="absolute inset-x-0 -bottom-px h-0.5 rounded-full bg-accent"></span>@endif
        </button>
      @endforeach
    </div>

    <div class="mt-3 flex items-center justify-between gap-3">
      <p class="text-[11px] text-ink/45"><span data-feed-total>{{ $feedProducts->total() }}</span> jajanan untukmu</p>
      <label class="flex items-center gap-2 text-[11px] font-bold text-ink/50">Urutkan
        <select data-feed-sort class="rounded-full border border-navy/10 bg-white px-3 py-1.5 text-[11px] font-bold text-navy outline-none focus:border-accent">
          <option value="terlaris" @selected(request('sort', 'terlaris') === 'terlaris')>Terlaris</option>
          <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option>
          <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
          <option value="rating" @selected(request('sort') === 'rating')>Rating tertinggi</option>
        </select>
      </label>
    </div>

    <div data-feed-grid class="mt-3 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-5">
      @foreach($feedProducts as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>

    @if($feedProducts->count() === 0)
      <x-empty-state icon="package-search" title="Belum ada produk di kategori ini" message="Coba pilih tab lain ya." />
    @endif

    <div data-feed-sentinel data-next-url="{{ $feedProducts->nextPageUrl() }}" class="py-8 text-center">
      @if($feedProducts->nextPageUrl())
        <span data-feed-status class="inline-flex items-center gap-2 text-xs font-bold text-ink/45"><i data-lucide="loader-circle" class="w-4 h-4 animate-spin text-accent"></i>Memuat jajanan lainnya…</span>
      @else
        <span data-feed-status class="text-xs font-bold text-ink/35">Semua jajanan sudah ditampilkan 🎉</span>
      @endif
    </div>
  @endif
</section>

{{-- ================= TENTANG SNACKIN ================= --}}
<section id="tentang" class="mt-10 scroll-mt-28">
  <div class="grid overflow-hidden rounded-4xl border border-ink/10 bg-white shadow-soft lg:grid-cols-[46%_54%]">
    {{-- Sisi kiri: teks + tombol di dalam blok hijau tua solid --}}
    <div class="flex flex-col justify-center bg-[#1B4332] p-6 text-white md:p-9 lg:p-12">
      <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-sun">Tentang Snackin</div>
      <h2 class="mt-3 text-[24px] font-extrabold leading-[1.15] tracking-[-.02em] text-white md:text-[28px] xl:text-[30px]">
        Ruang ngemil yang mempertemukan pembeli dan penjual lokal.
      </h2>
      <p class="mt-4 text-[13px] leading-relaxed text-white/70">
        Dari camilan harian sampai stok acara, pilih langsung dari toko yang kamu percaya. Bandingkan pilihan, cek ulasan, lalu bayar tunai saat pesanan tiba.
      </p>

      <div class="mt-6 flex flex-wrap items-center gap-2.5">
        <a href="{{ route('register', ['role' => 'seller']) }}" class="btn bg-sun px-5 py-3 text-sm font-extrabold text-navy shadow-lift transition hover:bg-[#d9b563]">
          Mulai buka toko <i data-lucide="store" class="w-4 h-4"></i>
        </a>
        <a href="{{ route('home') }}#toko" class="btn border border-white/30 bg-white/5 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/15">
          Kenali tokonya <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
      </div>
    </div>

    {{-- Sisi kanan: krem polos, kartu statistik 2 atas 2 bawah di tengah --}}
    <div class="flex flex-col justify-center bg-ivory p-6 md:p-9 lg:p-10">
      <div class="mx-auto grid w-full max-w-[520px] grid-cols-2 gap-3">
        @foreach([
          ['store', 'Toko aktif', $stats['stores'] ?? 0],
          ['users', 'Seller', $stats['sellers'] ?? 0],
          ['package', 'Total produk', $stats['products'] ?? 0],
          ['truck', 'Pesanan diproses', $stats['processing'] ?? 0],
        ] as $i => [$icon, $label, $value])
          @php
            $cardClass = $i === 2
              ? 'border-[#1B4332] bg-[#1B4332] text-white shadow-[0_2px_12px_rgba(27,67,50,.18)]'
              : ($i === 1
                ? 'border-accent/15 bg-mblue text-ink shadow-[0_2px_12px_rgba(47,42,35,.04)]'
                : 'border-ink/10 bg-white text-ink shadow-[0_2px_12px_rgba(47,42,35,.04)]');
            $iconClass = $i === 2 ? 'bg-white/15 text-white' : ($i === 1 ? 'bg-white/70 text-accent' : 'bg-sandsoft text-ink/35');
            $mutedClass = $i === 2 ? 'text-white/65' : 'text-ink/45';
          @endphp
          <div data-magnetic class="magnetic-card rounded-2xl border p-4 {{ $cardClass }}">
            <span class="grid h-9 w-9 place-items-center rounded-xl {{ $iconClass }}"><i data-lucide="{{ $icon }}" class="w-[18px] h-[18px]"></i></span>
            <div class="mt-3 text-2xl font-extrabold leading-none">{{ number_format((int) $value, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-bold {{ $mutedClass }}">{{ $label }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- ================= TOKO ================= --}}
<section id="toko" class="mt-10 scroll-mt-28">
  <x-section-header
    label="Kenalan dulu"
    title="Penjual di balik camilanmu"
    :href="route('home') . '#toko'"
    link-label="Lihat semua"
  />

  @if($stores->count())
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($stores as $store)
        <x-store-card :store="$store" />
      @endforeach
    </div>
  @else
    <x-empty-state
      icon="store"
      title="Belum ada toko aktif"
      message="Toko yang sudah disetujui admin akan tampil di sini."
      :action-href="route('register', ['role' => 'seller'])"
      action-label="Buka toko"
    />
  @endif
</section>

@endsection

@push('scripts')
<script>
(function () {
  function icons() { if (window.lucide) window.lucide.createIcons(); }

  /* Carousel banner */
  var carousel = document.querySelector('[data-carousel]');
  if (carousel) {
    var track = carousel.querySelector('[data-carousel-track]');
    var slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
    var dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
    var index = 0;
    var timer;

    function render() {
      track.style.transform = 'translateX(-' + (index * 100) + '%)';
      dots.forEach(function (d, i) { d.classList.toggle('is-active', i === index); });
    }
    function go(i) { index = (i + slides.length) % slides.length; render(); }
    function play() { clearInterval(timer); timer = setInterval(function () { go(index + 1); }, 4000); }
    function pause() { clearInterval(timer); }

    carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', function () { go(index - 1); play(); });
    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', function () { go(index + 1); play(); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); play(); }); });

    var startX = 0;
    carousel.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; pause(); }, { passive: true });
    carousel.addEventListener('touchend', function (e) {
      var diff = e.changedTouches[0].clientX - startX;
      if (Math.abs(diff) > 40) go(index + (diff < 0 ? 1 : -1));
      play();
    }, { passive: true });
    play();
  }

  /* Kartu statistik "Tentang Snackin" ikut gerak saat kursor dekat */
  var magnetCards = Array.from(document.querySelectorAll('[data-magnetic]'));
  if (magnetCards.length) {
    var mx = -9999, my = -9999, frame = null, rects = [];

    function measureMagnet() {
      rects = magnetCards.map(function (c) {
        var current = c.style.transform;
        c.style.transform = 'none';
        var r = c.getBoundingClientRect();
        c.style.transform = current;
        return r;
      });
    }
    measureMagnet();
    window.addEventListener('resize', measureMagnet, { passive: true });
    window.addEventListener('scroll', measureMagnet, { passive: true });

    function renderMagnet() {
      frame = null;
      magnetCards.forEach(function (card, i) {
        var r = rects[i];
        if (!r) return;
        var cx = r.left + r.width / 2;
        var cy = r.top + r.height / 2;
        var dx = mx - cx;
        var dy = my - cy;
        var dist = Math.sqrt(dx * dx + dy * dy);
        var power = Math.max(0, 1 - dist / 190);

        if (power <= 0) {
          card.style.transform = '';
          card.style.setProperty('--glow', '0');
          return;
        }

        var shift = 7 * power;
        var tx = dx / (dist || 1) * shift;
        var ty = dy / (dist || 1) * shift;
        var rot = (dx / (r.width / 2)) * 2.2 * power;
        var scale = 1 + 0.02 * power;

        card.style.transform = 'translate3d(' + tx.toFixed(2) + 'px,' + ty.toFixed(2) + 'px,0) rotate(' + rot.toFixed(2) + 'deg) scale(' + scale.toFixed(3) + ')';
        card.style.setProperty('--glow', (power * 0.95).toFixed(2));
        card.style.setProperty('--mx', (((mx - r.left) / r.width) * 100).toFixed(1) + '%');
        card.style.setProperty('--my', (((my - r.top) / r.height) * 100).toFixed(1) + '%');
      });
    }

    window.addEventListener('pointermove', function (e) {
      mx = e.clientX;
      my = e.clientY;
      if (!frame) frame = requestAnimationFrame(renderMagnet);
    }, { passive: true });

    document.addEventListener('mouseleave', function () {
      mx = -9999;
      my = -9999;
      if (!frame) frame = requestAnimationFrame(renderMagnet);
    });
  }

  /* Infinite scroll + tab feed */
  var grid = document.querySelector('[data-feed-grid]');
  var sentinel = document.querySelector('[data-feed-sentinel]');
  if (grid && sentinel) {
    var nextUrl = sentinel.getAttribute('data-next-url') || '';
    var loading = false;
    var tab = '{{ $activeTab }}';
    var sort = document.querySelector('[data-feed-sort]')?.value || 'terlaris';

    function setStatus(text, spin) {
      var status = sentinel.querySelector('[data-feed-status]');
      if (!status) return;
      status.innerHTML = (spin ? '<i data-lucide="loader-circle" class="w-4 h-4 animate-spin text-accent"></i>' : '') + text;
      icons();
    }

    async function load(url, replace) {
      if (!url || loading) return;
      loading = true;
      setStatus(' Memuat jajanan…', true);
      try {
        var res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
        var data = await res.json();
        if (replace) grid.innerHTML = data.html || '';
        else grid.insertAdjacentHTML('beforeend', data.html || '');
        nextUrl = data.next_page_url || '';
        sentinel.setAttribute('data-next-url', nextUrl);
        var total = document.querySelector('[data-feed-total]');
        if (total) total.textContent = data.total ?? '';
        setStatus(nextUrl ? 'Memuat jajanan lainnya…' : 'Semua jajanan sudah ditampilkan 🎉', !!nextUrl);
        icons();
      } catch (e) {
        setStatus('Gagal memuat. Coba geser halaman lagi.', false);
      } finally { loading = false; }
    }

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting && nextUrl) load(nextUrl, false);
      }, { rootMargin: '300px' });
      observer.observe(sentinel);
    } else {
      window.addEventListener('scroll', function () {
        if (!nextUrl) return;
        if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 400) load(nextUrl, false);
      });
    }

    document.querySelectorAll('[data-feed-tab]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('[data-feed-tab]').forEach(function (b) {
          b.classList.remove('text-accent');
          b.classList.add('text-ink/45');
          var line = b.querySelector('span');
          if (line) line.remove();
        });
        btn.classList.add('text-accent');
        btn.classList.remove('text-ink/45');
        btn.insertAdjacentHTML('beforeend', '<span class="absolute inset-x-0 -bottom-px h-0.5 rounded-full bg-accent"></span>');
        tab = btn.getAttribute('data-feed-tab');
        sort = document.querySelector('[data-feed-sort]')?.value || 'terlaris';
        var url = '{{ route('products.feed') }}?tab=' + encodeURIComponent(tab) + '&sort=' + encodeURIComponent(sort);
        history.replaceState(null, '', '?tab=' + encodeURIComponent(tab) + '&sort=' + encodeURIComponent(sort) + '#katalog');
        grid.innerHTML = '';
        load(url, true);
      });
    });

    document.querySelector('[data-feed-sort]')?.addEventListener('change', function (e) {
      sort = e.target.value;
      var url = '{{ route('products.feed') }}?tab=' + encodeURIComponent(tab) + '&sort=' + encodeURIComponent(sort);
      history.replaceState(null, '', '?tab=' + encodeURIComponent(tab) + '&sort=' + encodeURIComponent(sort) + '#katalog');
      grid.innerHTML = '';
      load(url, true);
    });
  }
})();
</script>
@endpush
