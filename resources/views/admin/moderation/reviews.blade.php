@extends('layouts.panel')
@section('title', 'Moderasi Ulasan')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Moderasi Ulasan')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-accent">Kepercayaan pembeli</p>
    <h2 class="text-lg md:text-xl font-extrabold text-navy mt-1">Ulasan produk</h2>
    <p class="text-xs text-ink/45 mt-1">Kelola ulasan produk dan ulasan marketplace. Ulasan yang disembunyikan tetap tersimpan.</p>
  </div>
  <a href="{{ route('admin.moderation.products') }}" class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="package" class="w-4 h-4"></i>Moderasi produk</a>
</div>

<section class="card overflow-hidden">
  @if($reviews->count())
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-sandsoft/60 text-ink/45 uppercase tracking-wider text-[10px]">
          <tr>
            <th class="px-5 py-3">Ulasan</th>
            <th class="px-5 py-3">Produk</th>
            <th class="px-5 py-3">Rating</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-sand/70">
          @foreach($reviews as $rv)
            <tr class="hover:bg-sandsoft/40 transition">
              <td class="px-5 py-3 max-w-[320px]">
                <p class="font-bold text-navy">{{ $rv->user?->name ?? 'Pengguna' }}</p>
                <p class="text-ink/55 mt-0.5 line-2">{{ $rv->comment ?: 'Tanpa komentar' }}</p>
                @if($rv->photo_url)<img src="{{ $rv->photo_url }}" alt="Foto ulasan" class="h-10 w-10 rounded-lg object-cover border border-sand mt-1.5">@endif
                <p class="text-[10px] text-ink/35 mt-1">{{ $rv->created_at->format('d M Y H:i') }}</p>
              </td>
              <td class="px-5 py-3">
                <p class="font-semibold text-navy max-w-[180px] truncate">{{ $rv->product?->name ?? 'Produk dihapus' }}</p>
                <p class="text-[10px] text-ink/40">{{ $rv->product?->store?->name ?? '—' }}</p>
              </td>
              <td class="px-5 py-3">@include('partials.stars', ['rating' => $rv->rating, 'size' => 'w-3 h-3'])</td>
              <td class="px-5 py-3">
                <span class="chip !px-2 !py-1 !text-[9px] {{ $rv->is_visible ? 'bg-mint/15 text-mint' : 'bg-rose/10 text-rose' }}">
                  {{ $rv->is_visible ? 'Tampil' : 'Disembunyikan' }}
                </span>
              </td>
              <td class="px-5 py-3">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="{{ route('admin.moderation.reviews.toggle', $rv) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="toggle">
                    <button class="btn btn-ghost !py-1.5 !px-3 !text-[10px]"><i data-lucide="{{ $rv->is_visible ? 'eye-off' : 'eye' }}" class="w-3.5 h-3.5"></i>{{ $rv->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                  </form>
                  <form method="POST" action="{{ route('admin.moderation.reviews.destroy', $rv) }}" onsubmit="return confirm('Hapus ulasan ini secara permanen?')">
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
    <div class="px-5 py-4 border-t border-sand/70">{{ $reviews->links() }}</div>
  @else
    <div class="p-10 text-center text-xs text-ink/45">Belum ada ulasan untuk dimoderasi.</div>
  @endif
</section>

<section class="card overflow-hidden mt-5">
  <div class="px-5 py-4 border-b border-sand/70 flex flex-wrap items-center justify-between gap-3">
    <div>
      <h2 class="font-extrabold text-navy flex items-center gap-2"><i data-lucide="heart-handshake" class="w-4 h-4 text-accent"></i>Ulasan marketplace</h2>
      <p class="text-[10px] text-ink/40 mt-0.5">Ulasan pembeli tentang pelayanan Snackin secara keseluruhan.</p>
    </div>
    <span class="chip bg-accent/10 text-accent !px-2.5 !py-1 !text-[10px]"><i data-lucide="message-square" class="w-3 h-3"></i>{{ $marketplaceReviews->total() }} ulasan</span>
  </div>
  @if($marketplaceReviews->count())
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-sandsoft/60 text-ink/45 uppercase tracking-wider text-[10px]">
          <tr><th class="px-5 py-3">Pembeli</th><th class="px-5 py-3">Rating</th><th class="px-5 py-3">Komentar</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-sand/70">
          @foreach($marketplaceReviews as $rv)
            <tr class="hover:bg-sandsoft/40 transition">
              <td class="px-5 py-3">
                <p class="font-bold text-navy">{{ $rv->user?->name ?? 'Pembeli' }}</p>
                <p class="text-[10px] text-ink/35 mt-0.5">{{ $rv->created_at->format('d M Y H:i') }}</p>
              </td>
              <td class="px-5 py-3">@include('partials.stars', ['rating' => $rv->rating, 'size' => 'w-3 h-3'])</td>
              <td class="px-5 py-3 max-w-[320px] text-ink/55 line-2">{{ $rv->comment ?: 'Tanpa komentar' }}</td>
              <td class="px-5 py-3">
                <span class="chip !px-2 !py-1 !text-[9px] {{ $rv->is_visible ? 'bg-mint/15 text-mint' : 'bg-rose/10 text-rose' }}">{{ $rv->is_visible ? 'Tampil' : 'Disembunyikan' }}</span>
              </td>
              <td class="px-5 py-3">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="{{ route('admin.moderation.marketplace.toggle', $rv) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-ghost !py-1.5 !px-3 !text-[10px]"><i data-lucide="{{ $rv->is_visible ? 'eye-off' : 'eye' }}" class="w-3.5 h-3.5"></i>{{ $rv->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                  </form>
                  <form method="POST" action="{{ route('admin.moderation.marketplace.destroy', $rv) }}" onsubmit="return confirm('Hapus ulasan marketplace ini secara permanen?')">
                    @csrf @method('DELETE')
                    <button class="btn !py-1.5 !px-3 !text-[10px] bg-rose/10 text-rose hover:bg-rose hover:text-white"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-sand/70">{{ $marketplaceReviews->links() }}</div>
  @else
    <div class="p-10 text-center text-xs text-ink/45">Belum ada ulasan marketplace untuk dimoderasi.</div>
  @endif
</section>
@endsection
