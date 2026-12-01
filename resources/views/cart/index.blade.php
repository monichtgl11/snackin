@extends('layouts.app')
@section('title', 'Keranjang — Snackin')

@section('content')
@php
  $subtotal = $items->sum(fn ($i) => effective_price($i->product) * $i->qty);
  $storeCount = $groups->count();
  $total = $subtotal;
  $itemCount = $items->sum('qty');
  $g = 0;
@endphp

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Checkout step 1</div>
    <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-1 flex items-center gap-2">Keranjang belanja</h1>
    <p class="text-sm text-ink/50 mt-1">{{ $itemCount }} item dari {{ $storeCount }} toko</p>
  </div>
  <a href="{{ route('home') }}" class="btn btn-ghost text-sm px-4 py-2.5"><i data-lucide="arrow-left" class="w-4 h-4"></i>Lanjut belanja</a>
</div>

@if($items->isNotEmpty())
  <div class="grid lg:grid-cols-12 gap-6">
    {{-- Items --}}
    <div class="lg:col-span-8 space-y-4">
      @foreach($groups as $storeName => $rows)
        @php
          $row = $rows->first();
          $store = $row->product->store;
          $storeSubtotal = $rows->sum(fn ($i) => effective_price($i->product) * $i->qty);
          $g++;
        @endphp
        <section class="card overflow-hidden">
          <div class="flex items-center gap-3 px-5 py-3.5 bg-ivory/70 border-b border-navy/5">
            <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-navy to-navysoft text-white text-xs font-extrabold shrink-0">{{ strtoupper(substr($storeName, 0, 1)) }}</span>
            <div class="min-w-0 flex-1">
              <div class="text-sm font-extrabold text-navy flex items-center gap-1.5 truncate"><i data-lucide="badge-check" class="w-3.5 h-3.5 text-sky shrink-0"></i>{{ $storeName }}</div>
              <div class="text-[10px] text-ink/40 flex items-center gap-1"><i data-lucide="map-pin" class="w-2.5 h-2.5"></i>{{ $store->city ?? 'Indonesia' }}</div>
            </div>
            <span class="chip bg-white text-ink/50">{{ $rows->count() }} produk</span>
          </div>

          <div class="divide-y divide-navy/5">
            @foreach($rows as $it)
              @php $p = $it->product; @endphp
              <div class="flex gap-3.5 p-4 sm:p-5">
                <a href="{{ route('product.show', $p) }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-sandsoft shrink-0">
                  @if($p->image_url)
                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                  @else
                    <div class="w-full h-full grid place-items-center text-mblue"><i data-lucide="image" class="w-6 h-6"></i></div>
                  @endif
                </a>

                <div class="min-w-0 flex-1">
                  <a href="{{ route('product.show', $p) }}" class="text-sm font-bold text-navy line-2 leading-snug hover:text-accent transition">{{ $p->name }}</a>
                  <div class="text-[11px] text-ink/40 mt-1 flex flex-wrap items-center gap-1.5">
                    {{ rupiah($p->price) }} / item
                  </div>
                  @if($it->variant)
                    <div class="mt-1 inline-flex items-center gap-1 rounded-full bg-ivory px-2 py-0.5 text-[10px] font-bold text-ink/55">
                      <i data-lucide="palette" class="w-3 h-3 text-accent"></i>Rasa: <span class="text-navy">{{ $it->variant }}</span>
                    </div>
                  @endif

                  <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2">
                    <form method="POST" action="{{ route('cart.update', $it->id) }}" class="flex items-center rounded-full border border-navy/10 overflow-hidden bg-white">
                      @csrf @method('PATCH')
                      <button type="button" onclick="this.nextElementSibling.stepDown(); this.form.requestSubmit()" class="w-8 h-8 grid place-items-center text-navy/50 hover:bg-ivory transition"><i data-lucide="minus" class="w-3.5 h-3.5"></i></button>
                      <input name="qty" type="number" value="{{ $it->qty }}" min="1" max="{{ max(1, $p->stock) }}" class="w-10 text-center bg-transparent outline-none text-xs font-extrabold text-navy" onchange="this.form.requestSubmit()">
                      <button type="button" onclick="this.previousElementSibling.stepUp(); this.form.requestSubmit()" class="w-8 h-8 grid place-items-center text-navy/50 hover:bg-ivory transition"><i data-lucide="plus" class="w-3.5 h-3.5"></i></button>
                    </form>

                    <div class="flex items-center gap-3">
                      <span class="text-sm font-extrabold text-navy">{{ rupiah(effective_price($p) * $it->qty) }}</span>
                      <form method="POST" action="{{ route('cart.destroy', $it->id) }}">@csrf @method('DELETE')
                        <button class="grid place-items-center w-8 h-8 rounded-full text-ink/35 hover:text-rose hover:bg-rose/10 transition" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="flex items-center justify-between px-5 py-3 bg-ivory/50 border-t border-navy/5 text-xs">
            <span class="text-ink/50">Subtotal toko ini</span>
            <span class="font-extrabold text-navy">Rp {{ number_format($storeSubtotal, 0, ',', '.') }}</span>
          </div>
        </section>
      @endforeach

      <div class="rounded-2xl border border-dashed border-navy/15 p-4 flex items-start gap-3 text-xs text-ink/50">
        <i data-lucide="info" class="w-4 h-4 text-sky shrink-0 mt-0.5"></i>
        <p>Produk dari toko berbeda tetap bisa dibayar sekaligus. Sistem membuat <span class="font-bold text-navy">pesanan terpisah per toko</span> dengan satu transaksi pembayaran utama.</p>
      </div>
    </div>

    {{-- Summary --}}
    <aside class="lg:col-span-4">
      <div class="card p-5 lg:sticky lg:top-32">
        <h2 class="font-extrabold text-navy flex items-center gap-2"><i data-lucide="receipt" class="w-4 h-4 text-accent"></i>Ringkasan pesanan</h2>

        <div class="mt-4 space-y-2 text-sm">
          <div class="flex justify-between"><span class="text-ink/55">Subtotal ({{ $itemCount }} item)</span><span class="font-semibold text-navy">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
          <div class="flex justify-between text-[11px] text-ink/40"><span>Ongkir</span><span class="font-bold text-mint">Gratis</span></div>
        </div>

        <div class="mt-4 pt-4 border-t border-navy/8 flex items-end justify-between">
          <span class="text-sm font-bold text-ink/60">Total</span>
          <span class="text-xl font-extrabold text-navy">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-full py-3.5 text-sm mt-4">Lanjut ke checkout <i data-lucide="arrow-right" class="w-4 h-4"></i></a>

        <div class="mt-4 space-y-2 text-[11px] text-ink/45">
          <div class="flex items-center gap-2"><i data-lucide="wallet" class="w-3.5 h-3.5 text-mint"></i>Bayar COD atau e-wallet (GoPay, OVO/QRIS, ShopeePay)</div>
          <div class="flex items-center gap-2"><i data-lucide="lock" class="w-3.5 h-3.5 text-sky"></i>Harga dan stok divalidasi ulang di server</div>
        </div>
      </div>
    </aside>
  </div>
@else
  <div class="card p-12 md:p-16 text-center">
    <div class="w-20 h-20 rounded-4xl bg-gradient-to-br from-sandsoft to-sand grid place-items-center mx-auto text-navy/40"><i data-lucide="shopping-bag" class="w-9 h-9"></i></div>
    <h2 class="text-xl font-extrabold text-navy mt-5">Keranjangmu masih kosong</h2>
    <p class="text-sm text-ink/50 mt-1.5 max-w-sm mx-auto">Belum ada cemilan di keranjang. Mulai jelajahi camilan pilihan dari toko-toko Snackin.</p>
    <a href="{{ route('home') }}#katalog" class="btn btn-primary px-6 py-3 text-sm mt-6">Mulai belanja <i data-lucide="arrow-up-right" class="w-4 h-4"></i></a>
  </div>
@endif
@endsection
