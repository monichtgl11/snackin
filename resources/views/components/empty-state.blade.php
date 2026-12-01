@props(['icon' => 'package-search', 'title' => 'Tidak ada data', 'message' => 'Data belum tersedia untuk ditampilkan.', 'actionHref' => null, 'actionLabel' => null])
<div class="card p-10 text-center">
  <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-sandsoft text-accent">
    <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
  </div>
  <h3 class="mt-3 text-base font-extrabold text-navy">{{ $title }}</h3>
  <p class="mt-1 text-xs text-ink/50">{{ $message }}</p>
  @if($actionHref && $actionLabel)
    <a href="{{ $actionHref }}" class="btn btn-primary mt-4 px-5 py-2.5 text-xs">{{ $actionLabel }} <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
  @endif
</div>