@extends('layouts.panel')
@section('title', 'Moderasi Produk')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Moderasi Produk')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-accent">Keamanan katalog</p>
    <h2 class="text-lg md:text-xl font-extrabold text-navy mt-1">Produk marketplace</h2>
    <p class="text-xs text-ink/45 mt-1">Nonaktifkan produk bermasalah tanpa menghapus riwayat transaksi.</p>
  </div>
  <a href="{{ route('admin.moderation.reviews') }}" class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="message-square" class="w-4 h-4"></i>Moderasi ulasan</a>
</div>

@error('reason')
  <div class="mb-4 rounded-xl border border-rose/25 bg-rose/10 px-4 py-3 text-xs font-bold text-rose">{{ $message }}</div>
@enderror

<section class="card overflow-hidden">
  @if($products->count())
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-sandsoft/60 text-ink/45 uppercase tracking-wider text-[10px]">
          <tr>
            <th class="px-5 py-3">Produk</th>
            <th class="px-5 py-3">Toko</th>
            <th class="px-5 py-3">Harga</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-sand/70">
          @foreach($products as $p)
            <tr class="hover:bg-sandsoft/40 transition">
              <td class="px-5 py-3">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-10 rounded-xl bg-sandsoft overflow-hidden shrink-0 grid place-items-center text-accent">
                    @if($p->image_url)<img src="{{ $p->image_url }}" alt="" class="w-full h-full object-cover">@else<i data-lucide="cookie" class="w-4 h-4"></i>@endif
                  </span>
                  <div class="min-w-0">
                    <p class="font-bold text-navy truncate max-w-[240px]">{{ $p->name }}</p>
                    <p class="text-[10px] text-ink/40">{{ $p->category?->name ?? 'Tanpa kategori' }} · stok {{ $p->stock }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-3 text-ink/60">{{ $p->store?->name ?? '—' }}</td>
              <td class="px-5 py-3 font-bold text-navy tabular-nums">{{ rupiah($p->price) }}</td>
              <td class="px-5 py-3">
                <span class="chip !px-2 !py-1 !text-[9px] {{ $p->is_active ? 'bg-mint/15 text-mint' : 'bg-rose/10 text-rose' }}">
                  {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="px-5 py-3">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="{{ route('admin.moderation.products.toggle', $p) }}" class="flex flex-col items-end gap-1.5">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="toggle">
                    @if($p->is_active)
                      <input type="text" name="reason" maxlength="255" required placeholder="Alasan penonaktifan" aria-label="Alasan penonaktifan {{ $p->name }}" class="field !w-44 !py-1.5 !text-[10px]">
                    @endif
                    <button class="btn btn-ghost !py-1.5 !px-3 !text-[10px]"><i data-lucide="{{ $p->is_active ? 'eye-off' : 'eye' }}" class="w-3.5 h-3.5"></i>{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                  </form>
                  <form method="POST" action="{{ route('admin.moderation.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                    @csrf @method('DELETE')
                    <input type="hidden" name="action" value="delete">
                    <button class="btn !py-1.5 !px-3 !text-[10px] bg-rose/10 text-rose hover:bg-rose hover:text-white"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-sand/70">{{ $products->links() }}</div>
  @else
    <div class="p-10 text-center text-xs text-ink/45">Belum ada produk untuk dimoderasi.</div>
  @endif
</section>
@endsection
