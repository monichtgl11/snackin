@props(['store'])
@php
  $product = $store->featuredProduct ?? null;
  $cover = $product?->image_url;
  $productCount = (int) ($store->products_count ?? 0);
@endphp

<a href="{{ route('store.show', $store) }}" class="card card-hover group block overflow-hidden">
  <div class="relative h-32 w-full overflow-hidden bg-gradient-to-br from-sandsoft via-ivory to-mblue/70">
    @if($cover)
      <img src="{{ $cover }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
    @else
      <span class="grid h-full w-full place-items-center text-accent/40"><i data-lucide="package" class="h-10 w-10"></i></span>
    @endif
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-navy/65 to-transparent"></div>

    @if($product)
      <span class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-[9px] font-extrabold text-navy shadow-card ring-1 ring-accent/20">
        <i data-lucide="sparkles" class="h-3 w-3 text-accent"></i>Produk pilihan
      </span>
    @endif

    <span class="absolute bottom-2.5 right-3 flex items-center gap-1 rounded-full bg-navy/85 px-2.5 py-1 text-[9px] font-extrabold text-white backdrop-blur">
      <i data-lucide="package" class="h-3 w-3"></i>{{ $productCount }} produk
    </span>
  </div>

  <div class="p-4">
    <div class="flex items-center gap-2.5">
      <span class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-2xl bg-gradient-to-br from-sandsoft to-sand text-sm font-extrabold text-accent ring-1 ring-accent/15">
        @if($store->logo_url ?? false)
          <img src="{{ $store->logo_url }}" alt="Logo {{ $store->name }}" class="h-full w-full object-cover">
        @else
          {{ strtoupper(substr($store->name, 0, 1)) }}
        @endif
      </span>
      <div class="min-w-0 flex-1">
        <div class="flex items-center gap-1 truncate text-sm font-extrabold text-navy">
          {{ $store->name }}
          @if($store->is_official ?? false)<i data-lucide="badge-check" class="h-4 w-4 shrink-0 text-accent"></i>@endif
        </div>
        <div class="flex items-center gap-1 text-[11px] text-ink/45">
          <i data-lucide="map-pin" class="h-3 w-3"></i>{{ $store->city ?? 'Indonesia' }}
        </div>
      </div>
    </div>

    @if(!empty($store->description))
      <p class="mt-3 line-2 text-[11px] leading-relaxed text-ink/55">{{ $store->description }}</p>
    @endif

    @if($product)
      <div class="mt-3 flex items-center gap-2 rounded-xl bg-sandsoft/70 px-2.5 py-2 ring-1 ring-inset ring-accent/10">
        @if($cover)
          <img src="{{ $cover }}" alt="" class="h-8 w-8 shrink-0 rounded-lg object-cover ring-1 ring-accent/15">
        @else
          <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-accent"><i data-lucide="package" class="h-4 w-4"></i></span>
        @endif
        <span class="min-w-0 flex-1 truncate text-[10px] font-bold text-navy">{{ $product->name }}</span>
        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0 text-accent"></i>
      </div>
    @endif
  </div>
</a>
