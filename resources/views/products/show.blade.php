@extends('layouts.app')
@section('title', $product->name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 150))

@section('content')
@php
  $avg = (float) ($product->reviews->avg('rating') ?? 0);
  $count = $product->reviews->count();
  $isWishlisted = auth()->check() && auth()->user()->role === 'customer'
      ? \App\Models\Wishlist::where(['user_id' => auth()->id(), 'product_id' => $product->id])->exists() : false;
@endphp

{{-- Breadcrumb --}}
<nav class="flex items-center gap-1.5 text-[11px] sm:text-xs text-ink/45 mb-5 overflow-x-auto no-scrollbar whitespace-nowrap">
  <a href="{{ route('home') }}" class="hover:text-accent transition">Beranda</a>
  <i data-lucide="chevron-right" class="w-3 h-3 shrink-0"></i>
  <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-accent transition">{{ $product->category->name }}</a>
  <i data-lucide="chevron-right" class="w-3 h-3 shrink-0"></i>
  <span class="text-ink/70 font-semibold truncate">{{ $product->name }}</span>
</nav>

<div class="grid lg:grid-cols-12 gap-6 lg:gap-10">
  {{-- ===== GALLERY ===== --}}
  <div class="lg:col-span-7">
    <div class="card overflow-hidden">
      <div class="relative aspect-square bg-gradient-to-br from-sandsoft to-sand/60">
        @if($product->image_url)
          <img id="mainImage" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
          <div class="w-full h-full grid place-items-center text-mblue"><i data-lucide="image" class="w-16 h-16"></i></div>
        @endif
        <span class="absolute top-4 left-4 chip bg-white/90 backdrop-blur text-navy shadow-card"><i data-lucide="badge-check" class="w-3.5 h-3.5 text-sky"></i>Terverifikasi</span>
      </div>
    </div>

    @if($product->images->count())
      <div class="flex gap-2.5 mt-3 overflow-x-auto no-scrollbar pb-1">
        @foreach($product->images as $i => $img)
          @php $src = asset('storage/'.$img->path); @endphp
          <button type="button" onclick="document.getElementById('mainImage').src='{{ $src }}'; document.querySelectorAll('[data-thumb]').forEach(el=>el.classList.remove('ring-accent')); this.classList.add('ring-accent')"
                  data-thumb class="shrink-0 w-20 h-20 rounded-2xl overflow-hidden border border-navy/10 {{ $i === 0 ? 'ring-2 ring-accent' : '' }} hover:ring-2 hover:ring-accent/60 transition">
            <img src="{{ $src }}" alt="Foto {{ $i + 1 }}" class="w-full h-full object-cover">
          </button>
        @endforeach
      </div>
    @endif

    {{-- Mobile store card --}}
    <a href="{{ route('store.show', $product->store) }}" class="lg:hidden card lift p-4 mt-5 flex items-center gap-3">
      <span class="grid place-items-center w-12 h-12 rounded-2xl bg-gradient-to-br from-navy to-navysoft text-white font-extrabold shrink-0">{{ strtoupper(substr($product->store->name, 0, 1)) }}</span>
      <div class="min-w-0 flex-1">
        <div class="flex items-center gap-1.5"><span class="font-bold text-navy truncate">{{ $product->store->name }}</span><i data-lucide="badge-check" class="w-4 h-4 text-sky shrink-0"></i></div>
        <div class="text-[11px] text-ink/45 flex items-center gap-1.5 mt-0.5"><i data-lucide="map-pin" class="w-3 h-3"></i>{{ $product->store->city ?? 'Indonesia' }}</div>
      </div>
      <i data-lucide="chevron-right" class="w-4 h-4 text-ink/30"></i>
    </a>
  </div>

  {{-- ===== BUY BOX ===== --}}
  <div class="lg:col-span-5">
    <div class="lg:sticky lg:top-32 space-y-4">
      <div>
        <div class="flex flex-wrap items-center gap-2">
          <span class="chip bg-sky/10 text-sky">{{ $product->category->name }}</span>
          @if($product->sold_count >= 30)<span class="chip bg-accent/10 text-accent"><i data-lucide="flame" class="w-3 h-3"></i>Terlaris</span>@endif
          @if($product->stock > 0)<span class="chip bg-mint/10 text-mint"><i data-lucide="check" class="w-3 h-3"></i>Stok tersedia</span>@endif
        </div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-navy leading-tight mt-3">{{ $product->name }}</h1>

        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-sm">
          <span class="flex items-center gap-1.5">
            @include('partials.stars', ['rating' => $avg, 'size' => 'w-4 h-4'])
            <span class="font-extrabold text-navy">{{ number_format($avg, 1) }}</span>
          </span>
          <span class="text-ink/30">|</span>
          <span class="text-ink/55">{{ $count }} ulasan</span>
          <span class="text-ink/30">|</span>
          <span class="text-ink/55">{{ $product->sold_count }} terjual</span>
        </div>
      </div>

      <div class="card p-5 bg-gradient-to-br from-white to-sandsoft/60">
        <div class="text-[11px] font-bold uppercase tracking-wider text-ink/40">Harga</div>
        <div class="text-3xl font-extrabold text-navy mt-1">{{ rupiah($product->price) }}</div>
        <div class="mt-2 text-[11px] font-bold text-mint">Tanpa ongkir · COD atau e-wallet (GoPay/OVO/QRIS/ShopeePay)</div>

        <div class="mt-3 flex items-center justify-between text-xs">
          <span class="text-ink/50">Stok</span>
          <span class="font-bold {{ $product->stock > 0 ? 'text-navy' : 'text-rose' }}">{{ $product->stock > 0 ? $product->stock.' tersedia' : 'Habis' }}</span>
        </div>
        <div class="mt-1.5 h-1.5 rounded-full bg-navy/8 overflow-hidden">
          <div class="h-full rounded-full {{ $product->stock > 10 ? 'bg-mint' : 'bg-accent' }}" style="width: {{ min(100, max(6, $product->stock * 2)) }}%"></div>
        </div>

        @if($product->stock > 0)
          <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-5 space-y-3">
            @csrf

            <div class="flex items-center justify-between gap-3">
              <span class="text-xs font-bold text-ink/50">Jumlah</span>
              <div class="flex items-center rounded-full border border-navy/10 bg-white overflow-hidden">
                <button type="button" onclick="stepQty(-1)" class="w-9 h-9 grid place-items-center text-navy/60 hover:bg-ivory transition"><i data-lucide="minus" class="w-4 h-4"></i></button>
                <input id="qty" name="qty" type="number" value="1" min="1" max="{{ $product->stock }}" class="w-12 text-center bg-transparent outline-none text-sm font-extrabold text-navy">
                <button type="button" onclick="stepQty(1)" class="w-9 h-9 grid place-items-center text-navy/60 hover:bg-ivory transition"><i data-lucide="plus" class="w-4 h-4"></i></button>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
              <button class="btn btn-ghost py-3 text-sm"><i data-lucide="shopping-bag" class="w-4 h-4"></i>Keranjang</button>
              <button name="buy_now" value="1" class="btn btn-primary py-3 text-sm"><i data-lucide="zap" class="w-4 h-4"></i>Beli sekarang</button>
            </div>
          </form>
        @else
          <button disabled class="btn w-full py-3.5 text-sm mt-5 bg-navy/10 text-ink/40 cursor-not-allowed">Stok habis</button>
        @endif

        @auth
          @if(auth()->user()->role === 'customer')
            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-2.5">
              @csrf
              <button class="btn w-full py-2.5 text-xs {{ $isWishlisted ? 'bg-rose/10 text-rose' : 'bg-white border border-navy/10 text-ink/55 hover:text-rose' }} transition">
                <i data-lucide="heart" class="w-4 h-4 {{ $isWishlisted ? 'fill-rose' : '' }}"></i>{{ $isWishlisted ? 'Tersimpan di wishlist' : 'Simpan ke wishlist' }}
              </button>
            </form>
            <form method="POST" action="{{ route('chat.withStore', $product->store) }}" class="mt-2.5">
              @csrf
              <input type="hidden" name="body" value="Halo, saya punya pertanyaan tentang {{ $product->name }}.">
              <button class="btn w-full py-2.5 text-xs bg-white border border-navy/10 text-ink/55 hover:text-accent hover:border-accent/40 transition"><i data-lucide="message-circle" class="w-4 h-4"></i>Tanya penjual</button>
            </form>
          @endif
        @else
          <a href="{{ route('login') }}" class="btn w-full mt-2.5 py-2.5 text-xs bg-white border border-navy/10 text-ink/55 hover:text-rose transition"><i data-lucide="heart" class="w-4 h-4"></i>Masuk untuk wishlist</a>
        @endauth
      </div>

      {{-- Store --}}
      <a href="{{ route('store.show', $product->store) }}" class="hidden lg:flex card lift p-4 items-center gap-3">
        <span class="grid place-items-center w-12 h-12 rounded-2xl bg-gradient-to-br from-navy to-navysoft text-white font-extrabold shrink-0">{{ strtoupper(substr($product->store->name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-1.5"><span class="font-bold text-navy truncate">{{ $product->store->name }}</span><i data-lucide="badge-check" class="w-4 h-4 text-sky shrink-0"></i></div>
          <div class="text-[11px] text-ink/45 flex items-center gap-1.5 mt-0.5"><i data-lucide="map-pin" class="w-3 h-3"></i>{{ $product->store->city ?? 'Indonesia' }} <span class="text-ink/25">·</span> {{ number_format((float) $product->store->rating, 1) }} rating</div>
        </div>
        <i data-lucide="arrow-up-right" class="w-4 h-4 text-ink/30"></i>
      </a>

      {{-- Trust --}}
      <div class="grid grid-cols-3 gap-2.5">
        @foreach([
          ['wallet', 'Metode bayar', 'COD / E-wallet', 'text-mint'],
          ['truck', 'Dikirim toko', 'Resi terlacak', 'text-sky'],
          ['refresh-ccw', 'Ulasan asli', 'Pembeli verified', 'text-grape'],
        ] as [$ic, $t, $s, $col])
          <div class="card p-3 text-center">
            <i data-lucide="{{ $ic }}" class="w-4 h-4 {{ $col }} mx-auto"></i>
            <div class="text-[10.5px] font-extrabold text-navy mt-1.5">{{ $t }}</div>
            <div class="text-[9.5px] text-ink/40">{{ $s }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>

{{-- ===== DESCRIPTION + REVIEWS ===== --}}
<div class="grid lg:grid-cols-12 gap-6 lg:gap-10 mt-10">
  <div class="lg:col-span-7 space-y-6">
    <section class="card p-6 md:p-7">
      <h2 class="font-extrabold text-navy text-lg flex items-center gap-2"><span class="w-1.5 h-5 rounded-full bg-accent"></span>Deskripsi produk</h2>
      <div class="mt-4 text-sm leading-relaxed text-ink/70 whitespace-pre-line">{{ $product->description ?: 'Penjual belum menambahkan deskripsi untuk produk ini.' }}</div>

      <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-3 pt-5 border-t border-navy/5">
        @foreach([['category', 'Kategori', $product->category->name], ['store', 'Toko', $product->store->name], ['package-check', 'Stok', $product->stock.' unit']] as [$ic, $label, $val])
          <div class="flex items-center gap-2.5">
            <span class="grid place-items-center w-8 h-8 rounded-lg bg-ivory text-ink/50 shrink-0"><i data-lucide="{{ $ic }}" class="w-4 h-4"></i></span>
            <div class="min-w-0">
              <div class="text-[10px] text-ink/40">{{ $label }}</div>
              <div class="text-xs font-bold text-navy truncate">{{ $val }}</div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <section class="card p-6 md:p-7">
      <div class="flex items-end justify-between gap-4">
        <h2 class="font-extrabold text-navy text-lg flex items-center gap-2"><span class="w-1.5 h-5 rounded-full bg-sun"></span>Ulasan pembeli</h2>
        <span class="text-xs text-ink/45">{{ $count }} ulasan</span>
      </div>

      @if($count > 0)
        <div class="mt-4 flex flex-col sm:flex-row gap-5 sm:items-center rounded-2xl bg-ivory p-4">
          <div class="text-center sm:text-left sm:border-r border-navy/5 sm:pr-6">
            <div class="text-4xl font-extrabold text-navy leading-none">{{ number_format($avg, 1) }}</div>
            <div class="mt-1">@include('partials.stars', ['rating' => $avg, 'size' => 'w-3.5 h-3.5'])</div>
            <div class="text-[10px] text-ink/40 mt-1">dari 5 bintang</div>
          </div>
          <div class="flex-1 space-y-1.5">
            @for($star = 5; $star >= 1; $star--)
              @php $n = $product->reviews->where('rating', $star)->count(); $pct = $count ? round($n / $count * 100) : 0; @endphp
              <div class="flex items-center gap-2 text-[10px]">
                <span class="w-3 font-bold text-ink/50">{{ $star }}</span>
                <i data-lucide="star" class="w-3 h-3 text-accent fill-accent"></i>
                <div class="flex-1 h-1.5 rounded-full bg-navy/8 overflow-hidden"><div class="h-full bg-accent rounded-full" style="width: {{ $pct }}%"></div></div>
                <span class="w-6 text-right text-ink/40">{{ $n }}</span>
              </div>
            @endfor
          </div>
        </div>
      @endif

      <div class="mt-4 divide-y divide-navy/5">
        @forelse($product->reviews as $rv)
          <div class="py-4 first:pt-2">
            <div class="flex items-center gap-2.5">
              <span class="grid place-items-center w-9 h-9 rounded-full bg-gradient-to-br from-mblue to-sky text-white text-xs font-extrabold shrink-0">{{ strtoupper(substr($rv->user->name ?? 'U', 0, 1)) }}</span>
              <div class="min-w-0 flex-1">
                <div class="text-xs font-bold text-navy truncate">{{ $rv->user->name ?? 'Pembeli' }}</div>
                <div class="flex items-center gap-2 mt-0.5">
                  @include('partials.stars', ['rating' => $rv->rating, 'size' => 'w-3 h-3'])
                  <span class="text-[10px] text-ink/35">{{ $rv->created_at?->format('d M Y') }}</span>
                </div>
              </div>
              <span class="chip bg-mint/10 text-mint text-[10px]"><i data-lucide="badge-check" class="w-3 h-3"></i>Terverifikasi</span>
            </div>
            <p class="text-sm text-ink/65 mt-2.5 leading-relaxed">{{ $rv->comment ?: 'Pembeli memberi rating tanpa komentar.' }}</p>
            @if($rv->photo_url)
              <a href="{{ $rv->photo_url }}" target="_blank" rel="noopener" class="mt-3 inline-block rounded-2xl border border-sand overflow-hidden">
                <img src="{{ $rv->photo_url }}" alt="Foto ulasan {{ $rv->user->name ?? 'pembeli' }}" class="h-24 w-24 md:h-28 md:w-28 object-cover">
              </a>
            @endif
          </div>
        @empty
          <div class="py-8 text-center">
            <div class="w-12 h-12 rounded-2xl bg-ivory grid place-items-center mx-auto text-ink/25"><i data-lucide="message-circle" class="w-5 h-5"></i></div>
            <p class="text-sm text-ink/45 mt-2">Belum ada ulasan untuk produk ini.</p>
          </div>
        @endforelse
      </div>
    </section>
  </div>

  {{-- Store sidebar --}}
  <div class="lg:col-span-5">
    <div class="card p-6 lg:sticky lg:top-32">
      <div class="flex items-center gap-3">
        <span class="grid place-items-center w-14 h-14 rounded-2xl bg-gradient-to-br from-navy to-navysoft text-white text-lg font-extrabold shrink-0">{{ strtoupper(substr($product->store->name, 0, 1)) }}</span>
        <div class="min-w-0">
          <div class="flex items-center gap-1.5"><span class="font-extrabold text-navy truncate">{{ $product->store->name }}</span><i data-lucide="badge-check" class="w-4 h-4 text-sky shrink-0"></i></div>
          <div class="text-[11px] text-ink/45 flex items-center gap-1.5 mt-0.5"><i data-lucide="map-pin" class="w-3 h-3"></i>{{ $product->store->city ?? 'Indonesia' }}</div>
        </div>
      </div>
      <p class="text-xs text-ink/55 mt-3 line-3">{{ $product->store->description ?: 'Toko terverifikasi di Snackin.' }}</p>
      <div class="grid grid-cols-3 gap-2 mt-4 text-center">
        <div class="rounded-xl bg-ivory py-2.5"><div class="text-sm font-extrabold text-navy">{{ number_format((float) $product->store->rating, 1) }}</div><div class="text-[9.5px] text-ink/40">Rating</div></div>
        <div class="rounded-xl bg-ivory py-2.5"><div class="text-sm font-extrabold text-navy">{{ $product->store->products()->count() }}</div><div class="text-[9.5px] text-ink/40">Produk</div></div>
        <div class="rounded-xl bg-ivory py-2.5"><div class="text-sm font-extrabold text-navy">{{ $product->store->products()->sum('sold_count') }}</div><div class="text-[9.5px] text-ink/40">Terjual</div></div>
      </div>
      <a href="{{ route('store.show', $product->store) }}" class="btn btn-navy w-full py-3 text-sm mt-4"><i data-lucide="store" class="w-4 h-4"></i>Kunjungi toko</a>
    </div>
  </div>
</div>

@if($related->count())
  <section class="mt-12 md:mt-16">
    <div class="flex items-end justify-between gap-4 mb-5">
      <div>
        <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Kamu mungkin suka</div>
        <h2 class="text-xl md:text-2xl font-extrabold text-navy mt-1">Produk lainnya</h2>
      </div>
      <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="text-xs font-extrabold text-navy hover:text-accent transition">Lihat kategori <i data-lucide="arrow-right" class="w-3.5 h-3.5 inline"></i></a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
      @foreach($related as $p)
        @include('partials.card', ['p' => $p])
      @endforeach
    </div>
  </section>
@endif
@endsection

@push('scripts')
<script>
  function stepQty(delta) {
    const input = document.getElementById('qty');
    if (!input) return;
    const min = parseInt(input.min || 1), max = parseInt(input.max || 99);
    input.value = Math.min(max, Math.max(min, (parseInt(input.value) || 1) + delta));
  }
</script>
@endpush
