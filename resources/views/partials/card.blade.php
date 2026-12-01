@php
  $rating = (float) ($p->reviews_avg_rating ?? 0);
  $img = $p->image_url ?? null;
  $badge = ($p->sold_count ?? 0) >= 30 ? 'Terlaris' : null;
  $official = (bool) ($p->store?->is_official ?? false);
@endphp
<div class="group relative overflow-hidden rounded-2xl border border-navy/10 bg-white shadow-card transition hover:-translate-y-1 hover:border-accent/40 hover:shadow-lift" data-product-card data-name="{{ strtolower($p->name) }}">
  <a href="{{ route('product.show', $p) }}" class="block">
    <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-sandsoft to-sand/70">
      @if($img)
        <img src="{{ $img }}" alt="{{ $p->name }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.06]">
      @else
        <div class="relative grid h-full w-full place-items-center bg-gradient-to-br from-sandsoft via-sand/60 to-sandsoft">
          <div class="absolute inset-0 dot-grid-gold opacity-70"></div>
          <span class="relative grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-navysoft to-navy text-white shadow-soft"><i data-lucide="cookie" class="w-8 h-8"></i></span>
        </div>
      @endif

      @if($badge)
        <span class="absolute left-2 top-2 rounded-lg bg-accent px-2 py-1 text-[10px] font-extrabold text-white shadow-soft">
          <i data-lucide="{{ $badge === 'Terlaris' ? 'flame' : 'sparkles' }}" class="mr-0.5 inline w-3 h-3"></i>{{ $badge }}
        </span>
      @endif

    </div>

    <div class="p-3">
      <div class="flex items-center gap-1.5 min-w-0">
        @if($official)<i data-lucide="badge-check" class="w-3.5 h-3.5 shrink-0 text-accent"></i>@else<i data-lucide="store" class="w-3.5 h-3.5 shrink-0 text-ink/35"></i>@endif
        <span class="truncate text-[10px] font-bold text-ink/45">{{ $p->store->name ?? 'Toko Snackin' }}</span>
      </div>

      <div class="mt-1 line-2 min-h-[2.35rem] text-[12px] font-bold leading-snug text-navy">{{ $p->name }}</div>

      <div class="mt-2 flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5">
        <span class="text-[15px] font-extrabold leading-none text-navy">{{ rupiah($p->price) }}</span>
      </div>

      <div class="mt-1.5 flex items-center gap-1 text-[10px] text-ink/50">
        @include('partials.stars', ['rating' => $rating, 'size' => 'w-3 h-3'])
        <span class="font-bold text-ink/60">{{ $rating > 0 ? number_format($rating, 1) : '—' }}</span>
        <span class="text-ink/25">·</span>
        <span>{{ $p->sold_count ?? 0 }} terjual</span>
      </div>
    </div>
  </a>

  @auth
    @if(auth()->user()->role === 'customer')
      <form method="POST" action="{{ route('wishlist.toggle', $p) }}" class="absolute right-2 top-2">
        @csrf
        <button type="submit" title="Simpan ke wishlist" class="grid h-8 w-8 place-items-center rounded-full bg-white/95 text-navy/60 shadow-card transition hover:scale-110 hover:text-rose">
          <i data-lucide="heart" class="w-4 h-4"></i>
        </button>
      </form>
    @endif
  @endauth
</div>
