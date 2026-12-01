@extends('layouts.app')
@section('title', 'Checkout — Snackin')

@section('content')
@php $storeCount = $groups->count(); @endphp

{{-- steps --}}
<div class="flex items-center gap-2 sm:gap-3 mb-7 overflow-x-auto no-scrollbar">
  <a href="{{ route('cart.index') }}" class="flex items-center gap-2 shrink-0">
    <span class="grid place-items-center w-7 h-7 rounded-full bg-mint text-white"><i data-lucide="check" class="w-3.5 h-3.5"></i></span>
    <span class="text-xs font-bold text-ink/50">Keranjang</span>
  </a>
  <span class="flex-1 min-w-[24px] h-px bg-navy/10"></span>
  <div class="flex items-center gap-2 shrink-0">
    <span class="grid place-items-center w-7 h-7 rounded-full bg-accent text-white text-xs font-extrabold">2</span>
    <span class="text-xs font-extrabold text-navy">Pengiriman</span>
  </div>
  <span class="flex-1 min-w-[24px] h-px bg-navy/10"></span>
  <div class="flex items-center gap-2 shrink-0 opacity-50">
    <span class="grid place-items-center w-7 h-7 rounded-full bg-navy/10 text-navy text-xs font-extrabold">3</span>
    <span class="text-xs font-bold text-ink/50">Pembayaran</span>
  </div>
</div>

<div class="mb-6">
  <div class="text-[11px] font-extrabold uppercase tracking-[.2em] text-ink/35">Checkout step 2</div>
  <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-1">Alamat & konfirmasi</h1>
  <p class="text-sm text-ink/50 mt-1">{{ $groups->sum(fn ($rows) => $rows->sum('qty')) }} item dari {{ $storeCount }} toko</p>
</div>

<form method="POST" action="{{ route('checkout.store') }}" class="grid lg:grid-cols-12 gap-6">
  @csrf

  {{-- ===== ADDRESS ===== --}}
  <div class="lg:col-span-7 space-y-4">
    <section class="card p-5 md:p-6">
      <div class="flex items-center justify-between gap-3">
        <h2 class="font-extrabold text-navy flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-accent"></i>Alamat pengiriman</h2>
        @if($address)
          <span class="chip bg-mint/10 text-mint"><i data-lucide="check" class="w-3 h-3"></i>Alamat tersimpan</span>
        @endif
      </div>

      <div class="grid sm:grid-cols-2 gap-3 mt-4">
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Nama penerima</label>
          <input name="recipient" value="{{ old('recipient', $address->recipient ?? '') }}" placeholder="Nama lengkap" class="field" required>
        </div>
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">No. HP</label>
          <input name="phone" value="{{ old('phone', $address->phone ?? auth()->user()->phone ?? '') }}" placeholder="08xxxxxxxxxx" class="field" required>
        </div>
        <div class="sm:col-span-2">
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Alamat lengkap</label>
          <textarea name="address" rows="3" placeholder="Jalan, nomor rumah, kelurahan, kecamatan…" class="field resize-none" required>{{ old('address', $address->address ?? '') }}</textarea>
        </div>
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Kota / Kabupaten</label>
          <input name="city" value="{{ old('city', $address->city ?? '') }}" placeholder="Contoh: Medan" class="field" required>
        </div>
        <div>
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Kode pos</label>
          <input name="postal_code" value="{{ old('postal_code', $address->postal_code ?? '') }}" placeholder="20112" class="field" required>
        </div>
        <div class="sm:col-span-2">
          <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Catatan untuk penjual <span class="font-normal normal-case tracking-normal text-ink/30">(opsional)</span></label>
          <input name="note" value="{{ old('note') }}" placeholder="Contoh: kirim setelah jam 17.00" class="field">
        </div>
      </div>
    </section>

    <section class="card p-5 md:p-6">
      <h2 class="font-extrabold text-navy flex items-center gap-2"><i data-lucide="wallet" class="w-4 h-4 text-accent"></i>Metode pembayaran</h2>
      <p class="text-xs text-ink/50 mt-1.5">Pilih COD bayar di tempat atau e-wallet seperti GoPay, OVO/QRIS, dan ShopeePay.</p>

      <div class="mt-4 grid gap-3 sm:grid-cols-2">
        <label class="block cursor-pointer">
          <input type="radio" name="payment_method" value="cod" class="peer sr-only" @checked(old('payment_method', 'cod') === 'cod')>
          <div class="flex h-full items-start gap-3 rounded-2xl border border-navy/10 bg-white p-4 transition peer-checked:border-accent peer-checked:bg-accent/5 peer-checked:shadow-[0_0_0_3px_rgba(47,107,79,.14)]">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-accent text-white"><i data-lucide="banknote" class="w-5 h-5"></i></span>
            <span class="min-w-0">
              <span class="block text-sm font-extrabold text-navy">COD — bayar di tempat</span>
              <span class="mt-0.5 block text-[11px] leading-relaxed text-ink/45">Bayar tunai ke kurir saat pesanan sampai.</span>
            </span>
          </div>
        </label>

        <label class="block cursor-pointer">
          <input type="radio" name="payment_method" value="ewallet" class="peer sr-only" @checked(old('payment_method') === 'ewallet')>
          <div class="flex h-full items-start gap-3 rounded-2xl border border-navy/10 bg-white p-4 transition peer-checked:border-accent peer-checked:bg-accent/5 peer-checked:shadow-[0_0_0_3px_rgba(47,107,79,.14)]">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy text-white"><i data-lucide="wallet" class="w-5 h-5"></i></span>
            <span class="min-w-0">
              <span class="block text-sm font-extrabold text-navy">E-wallet / QRIS</span>
              <span class="mt-0.5 block text-[11px] leading-relaxed text-ink/45">GoPay, OVO lewat QRIS, dan ShopeePay via Midtrans.</span>
            </span>
          </div>
        </label>
      </div>

      <div class="mt-3 flex items-start gap-2 text-[11px] text-ink/45">
        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-mint shrink-0 mt-0.5"></i>
        <span>Tanpa ongkir. Pembayaran e-wallet diproses aman lewat Midtrans.</span>
      </div>
    </section>
  </div>

  {{-- ===== SUMMARY ===== --}}
  <aside class="lg:col-span-5">
    <div class="card p-5 lg:sticky lg:top-32">
      <h2 class="font-extrabold text-navy flex items-center gap-2"><i data-lucide="receipt-text" class="w-4 h-4 text-accent"></i>Ringkasan</h2>

      <div class="mt-4 space-y-4">
        @foreach($groups as $rows)
          @php $store = $rows->first()->product->store; $sub = $rows->sum(fn ($i) => effective_price($i->product) * $i->qty); @endphp
          <div>
            <div class="flex items-center gap-2 mb-2">
              <span class="grid place-items-center w-6 h-6 rounded-lg bg-navy text-white text-[10px] font-extrabold">{{ strtoupper(substr($store->name, 0, 1)) }}</span>
              <span class="text-xs font-extrabold text-navy truncate">{{ $store->name }}</span>
            </div>
            <div class="space-y-1.5 pl-8">
              @foreach($rows as $it)
                <div class="flex justify-between gap-3 text-xs">
                  <span class="text-ink/55 truncate">
                    {{ $it->product->name }} <span class="text-ink/30">×{{ $it->qty }}</span>
                    @if($it->variant)<span class="block text-[10px] font-bold text-accent">Rasa: {{ $it->variant }}</span>@endif
                  </span>
                  <span class="font-semibold text-navy shrink-0">{{ rupiah(effective_price($it->product) * $it->qty) }}</span>
                </div>
              @endforeach
              <div class="flex justify-between gap-3 text-[11px] text-ink/40">
                <span>Ongkir</span><span class="font-bold text-mint">Gratis</span>
              </div>
              <div class="flex justify-between gap-3 text-[11px] font-bold text-ink/60 pt-1 border-t border-navy/5">
                <span>Subtotal toko</span><span>Rp {{ number_format($sub, 0, ',', '.') }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-4 pt-4 border-t border-navy/8 flex items-end justify-between">
        <div>
          <div class="text-sm font-bold text-ink/60">Total pembayaran</div>
          <div class="text-[10px] text-ink/35">Tanpa ongkir · {{ $storeCount }} toko</div>
        </div>
        <span class="text-xl font-extrabold text-navy">Rp {{ number_format($total, 0, ',', '.') }}</span>
      </div>

      <button class="btn btn-primary w-full py-3.5 text-sm mt-4"><i data-lucide="package-check" class="w-4 h-4"></i>Buat pesanan</button>
      <a href="{{ route('cart.index') }}" class="block text-center text-[11px] font-semibold text-ink/40 hover:text-navy mt-3 transition">Kembali ke keranjang</a>
    </div>
  </aside>
</form>
@endsection
