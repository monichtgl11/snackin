@extends('layouts.panel')
@section('title', 'Produk saya')
@section('eyebrow', 'Seller workspace')
@section('heading', 'Kelola produk')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
  <div>
    <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Etalase toko</div>
    <p class="text-xs text-ink/50 mt-1">{{ $products->total() }} produk di katalog tokomu</p>
  </div>
  <a href="{{ route('seller.products.create') }}" class="btn btn-primary text-sm px-5 py-3"><i data-lucide="plus" class="w-4 h-4"></i>Tambah produk</a>
</div>

<section class="card overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-xs min-w-[720px]">
      <thead class="bg-ivory/70 text-left text-[10px] uppercase tracking-wider text-ink/35">
        <tr>
          <th class="px-5 py-3">Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Terjual</th><th>Status</th><th class="px-5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-navy/5">
        @forelse($products as $p)
          <tr class="hover:bg-ivory/50 transition">
            <td class="px-5 py-3">
              <div class="flex items-center gap-3 min-w-[200px]">
                <span class="w-11 h-11 rounded-xl overflow-hidden bg-sandsoft shrink-0 grid place-items-center text-mblue">
                  @if($p->image_url)<img src="{{ $p->image_url }}" alt="" class="w-full h-full object-cover">@else<i data-lucide="image" class="w-4 h-4"></i>@endif
                </span>
                <div class="min-w-0">
                  <div class="font-bold text-navy truncate max-w-[220px]">{{ $p->name }}</div>
                  <div class="text-[10px] text-ink/35">/{{ $p->slug }}</div>
                </div>
              </div>
            </td>
            <td class="text-ink/55">{{ $p->category->name }}</td>
            <td class="font-bold text-navy">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td>
              <span class="chip {{ $p->stock > 0 ? ($p->stock < 10 ? 'bg-sun/15 text-rose' : 'bg-mint/10 text-mint') : 'bg-rose/10 text-rose' }}">{{ $p->stock }}</span>
            </td>
            <td class="text-ink/55">{{ $p->sold_count }}</td>
            <td><span class="chip {{ $p->is_active ? 'bg-mint/10 text-mint' : 'bg-navy/8 text-ink/45' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="px-5 text-right">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('product.show', $p) }}" class="btn text-[10px] px-3 py-2 bg-ivory text-ink/50" title="Lihat di marketplace"><i data-lucide="eye" class="w-3 h-3"></i></a>
                <a href="{{ route('seller.products.edit', $p) }}" class="btn text-[10px] px-3 py-2 bg-sky/10 text-sky"><i data-lucide="pencil" class="w-3 h-3"></i>Edit</a>
                <form method="POST" action="{{ route('seller.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')
                  <button class="btn text-[10px] px-3 py-2 bg-rose/8 text-rose"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="px-5 py-14 text-center">
              <div class="w-14 h-14 rounded-2xl bg-ivory grid place-items-center mx-auto text-ink/25"><i data-lucide="package-open" class="w-6 h-6"></i></div>
              <p class="text-xs text-ink/45 mt-2">Belum ada produk di tokomu.</p>
              <a href="{{ route('seller.products.create') }}" class="btn btn-primary text-xs px-4 py-2 mt-3">Tambah produk pertama</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-5 py-3 border-t border-navy/5">{{ $products->links() }}</div>
</section>
@endsection
