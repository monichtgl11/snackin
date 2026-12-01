@extends('layouts.app')
@section('title', 'Ajukan sengketa — Snackin')

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="mb-6">
    <a href="{{ route('orders.index') }}" class="text-[11px] font-bold text-ink/45 hover:text-accent transition inline-flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>Kembali ke pesanan</a>
    <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-3">Ajukan sengketa</h1>
    <p class="text-sm text-ink/50 mt-1">Jelaskan masalah pesananmu. Admin akan meninjau dan memberi keputusan.</p>
  </div>

  <section class="card overflow-hidden mb-5">
    <div class="px-5 py-3.5 bg-ivory/60 border-b border-navy/5 flex flex-wrap items-center gap-3">
      <span class="grid place-items-center w-9 h-9 rounded-xl bg-navy text-white"><i data-lucide="receipt" class="w-4 h-4"></i></span>
      <div class="min-w-0 flex-1">
        <p class="text-xs font-extrabold text-navy">{{ $order->order_number }}</p>
        <p class="text-[10px] text-ink/40">{{ $order->store->name }} · {{ $order->created_at->format('d M Y H:i') }}</p>
      </div>
      <span class="font-extrabold text-navy text-sm">{{ rupiah($order->total) }}</span>
    </div>
    <div class="p-5 space-y-2">
      @foreach($order->items as $item)
        <div class="flex items-center justify-between gap-3 text-xs">
          <span class="text-ink/60 truncate">{{ $item->product_name }} <span class="text-ink/30">×{{ $item->qty }}</span></span>
          <span class="font-bold text-navy shrink-0">{{ rupiah($item->subtotal) }}</span>
        </div>
      @endforeach
    </div>
  </section>

  <form method="POST" action="{{ route('disputes.store', $order) }}" enctype="multipart/form-data" class="card p-5 md:p-6 space-y-4">
    @csrf
    <div class="rounded-2xl bg-sun/10 border border-sun/25 p-4 flex items-start gap-3">
      <i data-lucide="info" class="w-4 h-4 text-accent shrink-0 mt-0.5"></i>
      <p class="text-[11px] text-ink/60 leading-relaxed">Sengketa hanya bisa diajukan sekali per pesanan. Selama ditinjau, status pesanan menjadi <b class="text-navy">Sengketa</b> dan penjual tidak bisa mengubahnya.</p>
    </div>

    <div>
      <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Alasan sengketa</label>
      <textarea name="reason" rows="5" minlength="10" maxlength="2000" required placeholder="Contoh: barang yang diterima tidak sesuai pesanan, kemasan rusak, atau barang belum sampai…" class="field resize-none">{{ old('reason') }}</textarea>
      @error('reason')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
      <label class="text-[11px] font-bold uppercase tracking-wider text-ink/40 mb-1.5 block">Bukti (opsional)</label>
      <input type="file" name="evidence" accept="image/jpeg,image/png,image/webp" class="field file:mr-3 file:rounded-full file:border-0 file:bg-navy file:px-3 file:py-1.5 file:text-[10px] file:font-bold file:text-white">
      <p class="text-[10px] text-ink/40 mt-1">JPG, PNG, atau WebP · maksimal 2 MB.</p>
      @error('evidence')<p class="text-[11px] text-rose mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
      <a href="{{ route('orders.index') }}" class="btn btn-ghost text-xs px-4 py-2.5">Batal</a>
      <button class="btn btn-primary text-xs px-5 py-2.5"><i data-lucide="send" class="w-3.5 h-3.5"></i>Kirim sengketa</button>
    </div>
  </form>
</div>
@endsection
