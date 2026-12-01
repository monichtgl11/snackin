@php
  $name = $name ?? 'rating';
  $value = (int) ($value ?? 5);
  $size = $size ?? 'w-7 h-7';
  $showLabel = $showLabel ?? true;
@endphp
<div class="star-picker inline-flex items-center gap-0.5 shrink-0" data-star-picker data-name="{{ $name }}">
  <input type="hidden" name="{{ $name }}" value="{{ $value ?: 5 }}">
  @for($i = 1; $i <= 5; $i++)
    @php $active = $i <= $value; @endphp
    <button type="button" class="star-btn p-0.5 rounded-lg transition-transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-accent/40" data-star-value="{{ $i }}" aria-label="Beri {{ $i }} bintang" title="{{ $i }} bintang">
      <svg viewBox="0 0 24 24" class="{{ $size }} fill-current" style="color: {{ $active ? '#9A752B' : 'rgba(39,64,49,.15)' }}" stroke="none" aria-hidden="true">
        <path d="M12 2.5l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4 6.2 20.4l1.1-6.5L2.6 9.3l6.5-.9L12 2.5z"/>
      </svg>
    </button>
  @endfor
  @if($showLabel)
    <span class="ml-1.5 text-[10px] font-bold text-ink/45 tabular-nums" data-star-label>{{ $value ? $value . ' bintang' : 'Pilih bintang' }}</span>
  @endif
</div>
