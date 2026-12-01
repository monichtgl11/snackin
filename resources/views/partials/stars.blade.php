@php
  $r = round((float) ($rating ?? 0));
  $size = $size ?? 'w-3.5 h-3.5';
@endphp
<span class="inline-flex items-center gap-[1px] align-middle" aria-label="Rating {{ number_format((float)($rating ?? 0),1) }}">
  @for($i = 1; $i <= 5; $i++)
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="{{ $size }} {{ $i <= $r ? 'text-accent' : 'text-navy/15' }}" fill="currentColor" stroke="none">
      <path d="M12 2.5l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4 6.2 20.4l1.1-6.5L2.6 9.3l6.5-.9L12 2.5z"/>
    </svg>
  @endfor
</span>
