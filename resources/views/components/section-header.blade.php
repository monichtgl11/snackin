@props(['label' => null, 'title' => '', 'href' => null, 'linkLabel' => 'Lihat semua'])
<div class="mb-3 flex items-end justify-between gap-3">
  <div>
    @if($label)
      <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-accent">{{ $label }}</div>
    @endif
    <h2 class="mt-1 text-lg font-extrabold text-navy md:text-2xl">{{ $title }}</h2>
  </div>
  @if($href)
    <a href="{{ $href }}" class="shrink-0 text-[10px] font-bold text-accent transition hover:underline">{{ $linkLabel }} <i data-lucide="chevron-right" class="inline w-3 h-3"></i></a>
  @endif
</div>