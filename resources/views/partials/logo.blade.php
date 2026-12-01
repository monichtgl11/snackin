@php
  $onDark = $onDark ?? false;
  $compact = $compact ?? false;
  $word = $word ?? 'text-xl';
  $gid = 'snk-bolt-' . uniqid();
  $start = $onDark ? '#F0D89C' : '#274031';
  $end   = $onDark ? '#D9B563' : '#9A752B';
@endphp
<a href="{{ route('home') }}" class="group inline-flex items-center gap-1.5 shrink-0 leading-none {{ $word }}" aria-label="Snackin — ke beranda">
  {{-- Huruf S diganti petir dengan ruang aman agar ujungnya tidak terpotong --}}
  <svg viewBox="0 0 28 36" class="h-[1.65em] w-auto shrink-0 overflow-visible transition-transform duration-200 group-hover:-rotate-6 group-hover:scale-105" aria-hidden="true">
    <defs>
      <linearGradient id="{{ $gid }}" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="{{ $start }}"/>
        <stop offset="1" stop-color="{{ $end }}"/>
      </linearGradient>
    </defs>
    <path d="M19 2 4 19h9l-3 15 16-19h-9l2-13Z" fill="url(#{{ $gid }})" stroke="url(#{{ $gid }})" stroke-width="1.2" stroke-linejoin="round"/>
  </svg>
  @unless($compact)
    <span class="font-extrabold tracking-[-.055em] {{ $onDark ? 'text-white' : 'text-navy' }}">nackin</span>
  @endunless
</a>
