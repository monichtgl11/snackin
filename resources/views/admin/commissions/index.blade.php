@extends('layouts.panel')
@section('title', 'Komisi marketplace')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Komisi marketplace')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-accent">Pendapatan platform</p>
    <h2 class="text-lg md:text-xl font-extrabold text-navy mt-1">Komisi per penjual & transaksi</h2>
    <p class="text-xs text-ink/45 mt-1">Rate baru berlaku untuk transaksi berikutnya; komisi yang sudah dicatat tidak diubah.</p>
  </div>
</div>

<div class="grid lg:grid-cols-[.9fr_1.1fr] gap-5 items-start">
  <section class="card p-5 md:p-6">
    <div class="flex items-center gap-3 mb-5">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent"><i data-lucide="sliders-horizontal" class="w-5 h-5"></i></span>
      <div>
        <h3 class="font-extrabold text-navy">Rate komisi aktif</h3>
        <p class="text-[10px] text-ink/40">Disimpan di database · default dari .env saat instalasi</p>
      </div>
    </div>

    <div class="rounded-3xl bg-gradient-to-br from-navy to-navysoft text-white p-5 mb-5">
      <p class="text-[10px] font-bold uppercase tracking-widest text-white/50">Rate saat ini</p>
      <p class="text-4xl font-extrabold mt-1">{{ $rate }}<span class="text-xl text-mblue">%</span></p>
    </div>

    <form method="POST" action="{{ route('admin.commissions.rate') }}" class="space-y-3">
      @csrf @method('PATCH')
      <div>
        <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Rate baru (%)</label>
        <input type="number" name="rate" value="{{ old('rate', $rate) }}" min="0" max="50" step="0.5" required class="field">
        @error('rate')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror
      </div>
      <button class="btn btn-primary w-full py-2.5 text-xs"><i data-lucide="save" class="w-3.5 h-3.5"></i>Simpan rate</button>
    </form>
  </section>

  <section class="grid grid-cols-2 gap-3">
    @foreach([
      ['banknote', 'Total komisi', rupiah($totalCommission), 'bg-accent/10 text-accent'],
      ['wallet', 'Pendapatan penjual', rupiah($totalEarning), 'bg-mint/10 text-mint'],
      ['receipt', 'Transaksi', $transactions->total(), 'bg-sky/10 text-sky'],
      ['store', 'Toko aktif', $bySeller->count(), 'bg-grape/10 text-grape'],
    ] as [$icon, $label, $value, $color])
      <div class="card p-4">
        <div class="flex items-start justify-between gap-2">
          <div class="min-w-0">
            <p class="text-[10px] font-bold text-ink/40">{{ $label }}</p>
            <p class="text-base md:text-lg font-extrabold text-navy mt-1 truncate tabular-nums">{{ $value }}</p>
          </div>
          <span class="grid place-items-center w-8 h-8 rounded-xl {{ $color }} shrink-0"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></span>
        </div>
      </div>
    @endforeach
  </section>
</div>

<section class="card overflow-hidden mt-5">
  <div class="px-5 py-4 border-b border-sand/70">
    <h3 class="font-extrabold text-navy">Ringkasan per toko</h3>
    <p class="text-[10px] text-ink/40 mt-0.5">Komisi dihitung dari transaksi yang aktif; transaksi refund bernilai nol.</p>
  </div>
  @if($bySeller->count())
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-sandsoft/60 text-ink/45 uppercase tracking-wider text-[10px]">
          <tr><th class="px-5 py-3">Toko</th><th class="px-5 py-3">Pemilik</th><th class="px-5 py-3">Transaksi</th><th class="px-5 py-3">Komisi</th><th class="px-5 py-3">Pendapatan penjual</th></tr>
        </thead>
        <tbody class="divide-y divide-sand/70">
          @foreach($bySeller as $row)
            <tr class="hover:bg-sandsoft/40 transition">
              <td class="px-5 py-3 font-bold text-navy">{{ $row->store_name }}</td>
              <td class="px-5 py-3 text-ink/55">{{ $row->owner_name ?? '—' }}</td>
              <td class="px-5 py-3 text-ink/60 tabular-nums">{{ $row->transactions }}</td>
              <td class="px-5 py-3 font-bold text-accent tabular-nums">{{ rupiah($row->commission) }}</td>
              <td class="px-5 py-3 font-bold text-navy tabular-nums">{{ rupiah($row->earning) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="p-10 text-center text-xs text-ink/45">Belum ada komisi yang dicatat.</div>
  @endif
</section>

<section class="card overflow-hidden mt-5">
  <div class="px-5 py-4 border-b border-sand/70">
    <h3 class="font-extrabold text-navy">Komisi per transaksi</h3>
    <p class="text-[10px] text-ink/40 mt-0.5">Riwayat komisi setiap pesanan yang dibayar.</p>
  </div>
  @if($transactions->count())
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-sandsoft/60 text-ink/45 uppercase tracking-wider text-[10px]">
          <tr><th class="px-5 py-3">Pesanan</th><th class="px-5 py-3">Pembeli</th><th class="px-5 py-3">Toko</th><th class="px-5 py-3">Subtotal</th><th class="px-5 py-3">Rate</th><th class="px-5 py-3">Komisi</th><th class="px-5 py-3">Penjual</th></tr>
        </thead>
        <tbody class="divide-y divide-sand/70">
          @foreach($transactions as $c)
            <tr class="hover:bg-sandsoft/40 transition">
              <td class="px-5 py-3"><p class="font-bold text-navy">{{ $c->order?->order_number ?? '—' }}</p><p class="text-[10px] text-ink/35 mt-0.5">{{ $c->created_at->format('d M Y') }}</p></td>
              <td class="px-5 py-3 text-ink/55">{{ $c->order?->user?->name ?? '—' }}</td>
              <td class="px-5 py-3 text-ink/55">{{ $c->store?->name ?? $c->order?->store?->name ?? '—' }}</td>
              <td class="px-5 py-3 tabular-nums">{{ rupiah($c->order?->subtotal ?? 0) }}</td>
              <td class="px-5 py-3 tabular-nums">{{ $c->rate }}%</td>
              <td class="px-5 py-3 font-bold text-accent tabular-nums">{{ rupiah($c->amount) }}</td>
              <td class="px-5 py-3 font-bold text-navy tabular-nums">{{ rupiah($c->seller_earning) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-sand/70">{{ $transactions->links() }}</div>
  @else
    <div class="p-10 text-center text-xs text-ink/45">Belum ada transaksi dengan komisi.</div>
  @endif
</section>
@endsection
