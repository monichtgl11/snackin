@extends('layouts.app')
@section('title', 'Ulasan saya — Snackin')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Akun saya</div>
    <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-1">Ulasan</h1>
    <p class="text-sm text-ink/50 mt-1">Bagikan pengalamanmu atas produk yang dibeli dan pelayanan Snackin.</p>
  </div>
  <a href="{{ route('orders.index') }}" class="btn btn-ghost text-sm px-4 py-2.5"><i data-lucide="package" class="w-4 h-4"></i>Pesanan saya</a>
</div>

<div class="grid lg:grid-cols-[1.25fr_.75fr] gap-5 items-start">
  {{-- ===== ULASAN PRODUK ===== --}}
  <section class="card overflow-hidden" id="ulasan-produk">
    <div class="px-5 py-4 border-b border-sand/70 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-extrabold text-navy flex items-center gap-2"><i data-lucide="package-check" class="w-4 h-4 text-accent"></i>Ulasan produk</h2>
        <p class="text-[10px] text-ink/40 mt-0.5">Bisa diisi sejak pesanan dibayar, diproses, dikirim, atau selesai.</p>
      </div>
      <span class="chip bg-accent/10 text-accent !px-2.5 !py-1 !text-[10px]"><i data-lucide="star" class="w-3 h-3"></i>Pembeli verified</span>
    </div>

    @php $hasReviewable = false; @endphp
    @foreach($orders as $o)
      @foreach($o->items as $it)
        @continue(! $it->product_id)
        @php $hasReviewable = true; @endphp
        @php $key = $o->id . ':' . $it->product_id; $rv = $reviewed->get($key); @endphp
        <div class="px-5 py-4 border-b border-navy/5 last:border-0">
          <div class="flex items-start gap-3 mb-3">
            <span class="grid place-items-center w-10 h-10 rounded-xl bg-ivory text-ink/35 shrink-0"><i data-lucide="cookie" class="w-4 h-4"></i></span>
            <div class="min-w-0 flex-1">
              <p class="text-xs font-extrabold text-navy truncate">{{ $it->product_name }}</p>
              <p class="text-[10px] text-ink/40">{{ $o->store?->name ?? 'Toko' }} · {{ $o->order_number }}</p>
            </div>
          </div>

          @if($rv)
            <div class="flex flex-wrap items-center gap-2 rounded-xl bg-mint/10 border border-mint/20 px-3 py-2.5 text-[11px]">
              <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-mint shrink-0"></i>
              <span class="font-bold text-navy">Sudah kamu ulas</span>
              @include('partials.stars', ['rating' => $rv->rating, 'size' => 'w-3 h-3'])
              @if($rv->comment)<span class="text-ink/50 w-full sm:w-auto sm:ml-auto">“{{ $rv->comment }}”</span>@endif
              @if($rv->photo_url)
                <a href="{{ $rv->photo_url }}" target="_blank" rel="noopener" class="w-full block mt-1">
                  <img src="{{ $rv->photo_url }}" alt="Foto ulasan" class="h-20 w-20 object-cover rounded-xl border border-sand">
                </a>
              @endif
            </div>
          @else
            <form method="POST" action="{{ route('orders.review', $o) }}" enctype="multipart/form-data" class="grid gap-3">
              @csrf
              <input type="hidden" name="product_id" value="{{ $it->product_id }}">
              <div class="flex flex-wrap items-center gap-2">
                @include('partials.star-picker', ['name' => 'rating', 'value' => 5, 'size' => 'w-7 h-7'])
              </div>
              <input name="comment" maxlength="500" placeholder="Ceritakan kualitas camilannya…" class="field w-full !py-2 text-xs">
              @include('partials.review-photo')
              <div class="flex justify-end">
                <button class="btn btn-navy text-xs px-4 py-2"><i data-lucide="send" class="w-3.5 h-3.5"></i>Kirim ulasan</button>
              </div>
              @error('product_id')<p class="text-[11px] text-rose">{{ $message }}</p>@enderror
              @error('rating')<p class="text-[11px] text-rose">{{ $message }}</p>@enderror
              @error('comment')<p class="text-[11px] text-rose">{{ $message }}</p>@enderror
            </form>
          @endif
        </div>
      @endforeach
    @endforeach

    @if(! $hasReviewable)
      <div class="p-10 text-center">
        <span class="grid place-items-center w-14 h-14 rounded-2xl bg-sandsoft text-accent mx-auto"><i data-lucide="message-square" class="w-6 h-6"></i></span>
        <p class="text-sm font-extrabold text-navy mt-4">Belum ada produk untuk diulas</p>
        <p class="text-xs text-ink/45 mt-1">Produk yang bisa diulas akan muncul di sini setelah pesanan dibayar.</p>
        <a href="{{ route('orders.index') }}" class="btn btn-ghost text-xs px-4 py-2.5 mt-4"><i data-lucide="package" class="w-3.5 h-3.5"></i>Lihat pesanan</a>
      </div>
    @endif
  </section>

  {{-- ===== ULASAN MARKETPLACE ===== --}}
  <div class="space-y-5" id="ulasan-marketplace">
    <section class="card p-5 md:p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent"><i data-lucide="heart-handshake" class="w-5 h-5"></i></span>
        <div>
          <h2 class="font-extrabold text-navy">{{ $mine ? 'Perbarui ulasanmu' : 'Ulas Snackin' }}</h2>
          <p class="text-[10px] text-ink/40">Satu ulasan per akun · bisa diperbarui kapan saja.</p>
        </div>
      </div>

      @if($mine && ! $mine->is_visible)
        <div class="mb-3 rounded-xl bg-sun/10 border border-sun/25 px-3 py-2 text-[10px] text-ink/55">
          Ulasanmu saat ini disembunyikan admin. Perubahan yang kamu simpan tetap menunggu peninjauan.
        </div>
      @endif

      <form method="POST" action="{{ route('reviews.marketplace.store') }}" class="space-y-3">
        @csrf
        <div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Rating marketplace</span>
          @include('partials.star-picker', ['name' => 'rating', 'value' => old('rating', $mine?->rating ?? 5), 'size' => 'w-7 h-7'])
          @error('rating')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Komentar (opsional)</label>
          <textarea name="comment" rows="4" maxlength="500" placeholder="Ceritakan pengalamanmu belanja di Snackin…" class="field resize-none">{{ old('comment', $mine?->comment) }}</textarea>
          @error('comment')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror
        </div>
        <button class="btn btn-primary w-full py-2.5 text-xs"><i data-lucide="send" class="w-3.5 h-3.5"></i>{{ $mine ? 'Perbarui ulasan' : 'Kirim ulasan' }}</button>
      </form>
    </section>

    <section class="card p-5 md:p-6">
      <div class="flex items-center justify-between gap-3 mb-4">
        <h3 class="font-extrabold text-navy">Ulasan pembeli</h3>
        <span class="text-[10px] text-ink/40">{{ $reviewCount }} ulasan</span>
      </div>
      <div class="rounded-2xl bg-gradient-to-br from-navy to-navysoft text-white p-4 mb-4 flex items-center gap-4">
        <span class="text-3xl font-extrabold tabular-nums">{{ number_format($reviewAverage, 1) }}</span>
        <div class="min-w-0">
          @include('partials.stars', ['rating' => $reviewAverage, 'size' => 'w-3.5 h-3.5'])
          <p class="text-[10px] text-white/50 mt-1">Rata-rata rating Snackin</p>
        </div>
      </div>

      @forelse($reviews as $rv)
        <div class="py-3 border-b border-navy/5 last:border-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="grid place-items-center w-7 h-7 rounded-full bg-sandsoft text-[10px] font-extrabold text-navy shrink-0">{{ strtoupper(substr($rv->user?->name ?? 'Pembeli', 0, 1)) }}</span>
            <span class="text-[11px] font-bold text-navy truncate">{{ $rv->user?->name ?? 'Pembeli' }}</span>
            @include('partials.stars', ['rating' => $rv->rating, 'size' => 'w-3 h-3'])
            <span class="text-[9px] text-ink/30 ml-auto">{{ $rv->created_at->format('d M Y') }}</span>
          </div>
          @if($rv->comment)<p class="text-[11px] text-ink/55 mt-2 leading-relaxed">{{ $rv->comment }}</p>@endif
        </div>
      @empty
        <p class="text-xs text-ink/45 text-center py-4">Belum ada ulasan marketplace. Jadilah yang pertama!</p>
      @endforelse
    </section>
  </div>
</div>
@endsection
