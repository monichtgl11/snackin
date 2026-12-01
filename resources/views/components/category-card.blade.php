@props(['category'])
@php
  $icons = [
    'cemilan' => 'cookie', 'makanan' => 'utensils', 'minuman' => 'cup-soda',
    'buah' => 'apple', 'pakaian' => 'shirt', 'fashion' => 'shirt', 'elektronik' => 'smartphone',
    'perlengkapan-rumah' => 'sofa', 'rumah' => 'home', 'kecantikan' => 'sparkles',
    'kesehatan' => 'heart-pulse', 'olahraga' => 'dumbbell', 'mainan' => 'gamepad-2',
    'buku' => 'book-open', 'otomotif' => 'car', 'bayi' => 'baby', 'hobi' => 'palette',
  ];
  $icon = $icons[$category->slug] ?? ($category->icon ?? 'tag');
  $count = $category->products_count ?? 0;
@endphp
<a href="{{ route('home', ['category' => $category->slug]) . '#katalog' }}" class="card card-hover p-4 flex items-center gap-3">
  <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-sandsoft to-sand text-accent ring-1 ring-accent/10">
    <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
  </span>
  <div class="min-w-0">
    <div class="truncate text-sm font-extrabold text-navy">{{ $category->name }}</div>
    <div class="text-[11px] text-ink/45">{{ $count > 0 ? $count . ' produk' : 'Segera hadir' }}</div>
  </div>
</a>