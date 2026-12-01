@props(['slides' => []])
@if(!empty($slides))
<section data-carousel class="relative mt-5 overflow-hidden rounded-[2rem] border border-navy/10 bg-navy shadow-soft">
  <div data-carousel-track class="flex transition-transform duration-500 ease-out">
    @foreach($slides as $slide)
      <a href="{{ $slide['link'] ?? route('home') . '#katalog' }}" data-carousel-slide class="group relative block min-w-full">
        <div class="relative h-[358px] overflow-hidden sm:h-[410px] lg:h-[448px]">
          {{-- Foto asli sesuai topik slide, tampil penuh --}}
          <img src="{{ $slide['image'] ?? '' }}"
               alt="{{ $slide['image_alt'] ?? '' }}"
               class="absolute inset-0 h-full w-full object-cover"
               style="object-position: {{ $slide['image_position'] ?? 'center' }}"
               @if($loop->first) loading="eager" @else loading="lazy" @endif>

          {{-- Lapisan transparan supaya teks tetap terbaca --}}
          <div class="pointer-events-none absolute inset-0 bg-navy/25"></div>
          <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/70 to-navy/10"></div>
          <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy/55 via-transparent to-transparent"></div>
          <div class="pointer-events-none absolute inset-0 dot-grid opacity-[.08]"></div>

          <span class="absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-sun px-3 py-1 text-[10px] font-extrabold text-navy shadow-card">
            <i data-lucide="badge-check" class="h-3.5 w-3.5"></i>Snackin
          </span>

          <div class="relative z-10 flex h-full flex-col justify-center px-5 pb-14 pt-9 sm:px-10 lg:px-12">
            <div class="max-w-[540px]">
              <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[.14em] text-white backdrop-blur">
                <i data-lucide="{{ $slide['icon'] ?? 'sparkles' }}" class="h-3.5 w-3.5"></i>
                {{ $slide['label'] ?? 'Pilihan Snackin' }}
              </span>

              <{{ $loop->first ? 'h1' : 'h2' }} class="mt-4 text-[28px] font-extrabold leading-[1.08] tracking-[-.02em] text-white drop-shadow-[0_2px_12px_rgba(0,0,0,.35)] sm:text-[38px] lg:text-[44px]">
                {{ $slide['title'] ?? '' }}
              </{{ $loop->first ? 'h1' : 'h2' }}>

              <p class="mt-3 max-w-md text-[13px] leading-relaxed text-white/80 sm:text-sm">
                {{ $slide['subtitle'] ?? '' }}
              </p>

              <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-3">
                <span class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-xs font-extrabold text-navy shadow-lift transition group-hover:bg-sun sm:text-sm">
                  {{ $slide['cta'] ?? 'Belanja sekarang' }} <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </a>
    @endforeach
  </div>

  @if(count($slides) > 1)
    <button type="button" data-carousel-prev aria-label="Banner sebelumnya" class="absolute left-3 top-1/2 z-20 hidden h-9 w-9 -translate-y-1/2 place-items-center rounded-full border border-white/25 bg-navy/50 text-white shadow-card backdrop-blur transition hover:bg-navy/80 sm:grid"><i data-lucide="chevron-left" class="h-4 w-4"></i></button>
    <button type="button" data-carousel-next aria-label="Banner berikutnya" class="absolute right-3 top-1/2 z-20 hidden h-9 w-9 -translate-y-1/2 place-items-center rounded-full border border-white/25 bg-navy/50 text-white shadow-card backdrop-blur transition hover:bg-navy/80 sm:grid"><i data-lucide="chevron-right" class="h-4 w-4"></i></button>
    <div class="absolute bottom-4 left-5 z-20 flex items-center gap-1.5 sm:left-10 lg:left-12">
      @foreach($slides as $i => $slide)
        <button type="button" data-carousel-dot="{{ $i }}" aria-label="Banner {{ $i + 1 }}" class="banner-dot on-dark {{ $i === 0 ? 'is-active' : '' }}"></button>
      @endforeach
      <span class="ml-1 text-[10px] font-bold tabular-nums text-white/60">{{ count($slides) }} cerita</span>
    </div>
  @endif
</section>
@endif
