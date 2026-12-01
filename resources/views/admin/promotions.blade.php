@extends('layouts.panel')
@section('title', 'Promosi marketplace')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Flash sale & promosi')

@section('content')
@php
  $startDefault = now()->format('Y-m-d\TH:i');
  $endDefault = now()->addDay()->format('Y-m-d\TH:i');
@endphp

<div class="flex gap-2 overflow-x-auto no-scrollbar pb-1 mb-5">
  @foreach([
    ['flash', 'badge-percent', 'Flash Sale', $flashSales->count()],
    ['voucher', 'ticket', 'Voucher', $coupons->count()],
    ['banner', 'image', 'Banner Promo', $banners->count()],
  ] as $i => [$key, $icon, $label, $n])
    <button type="button" data-panel="{{ $key }}" class="promo-tab inline-flex items-center gap-2 shrink-0 rounded-full px-4 py-2.5 text-xs font-extrabold transition {{ $i === 0 ? 'bg-navy text-white' : 'bg-white border border-navy/10 text-ink/55 hover:border-navy/25' }}">
      <i data-lucide="{{ $icon }}" class="w-3.5 h-3.5"></i>{{ $label }} <span class="opacity-60">{{ $n }}</span>
    </button>
  @endforeach
</div>

{{-- ============ FLASH SALE ============ --}}
<section data-section="flash" class="grid lg:grid-cols-3 gap-5">
  <div class="lg:col-span-1">
    <div class="card p-5 lg:sticky lg:top-32">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent"><i data-lucide="zap" class="w-5 h-5"></i></span>
      <h2 class="font-extrabold text-navy mt-3">Buat flash sale</h2>
      <p class="text-[11px] text-ink/45 mt-1">Harga diskon aktif pada rentang waktu tertentu dan kuota terbatas. Harga otomatis dipakai saat checkout.</p>

      <form method="POST" action="{{ route('admin.promotions.flash.store') }}" class="mt-4 space-y-3">@csrf
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Produk</label>
          <select name="product_id" id="flashProduct" class="field text-xs" required>
            <option value="">Pilih produk…</option>
            @foreach($products as $p)
              <option value="{{ $p->id }}" data-price="{{ $p->price }}">{{ $p->name }} — {{ rupiah($p->price) }} ({{ $p->store->name }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Harga flash sale (Rp)</label>
          <input name="flash_price" id="flashPrice" type="number" min="100" class="field text-xs" placeholder="Harus lebih rendah dari harga normal" required>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Kuota</label>
          <input name="quota" type="number" min="1" class="field text-xs" value="50" required>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Mulai</label>
            <input name="starts_at" type="datetime-local" value="{{ $startDefault }}" class="field text-xs" required>
          </div>
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Berakhir</label>
            <input name="ends_at" type="datetime-local" value="{{ $endDefault }}" class="field text-xs" required>
          </div>
        </div>
        <button class="btn btn-primary w-full py-3 text-xs"><i data-lucide="save" class="w-3.5 h-3.5"></i>Simpan flash sale</button>
      </form>
      <p id="flashHint" class="text-[10px] text-ink/40 mt-2"></p>
    </div>
  </div>

  <section class="lg:col-span-2 card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between">
      <h2 class="font-extrabold text-navy text-sm">Daftar flash sale</h2>
      <span class="chip bg-accent/10 text-accent">{{ $flashSales->count() }} produk</span>
    </div>
    @forelse($flashSales as $f)
      <div class="px-5 py-3.5 border-b border-navy/5 last:border-0">
        <div class="flex flex-wrap items-center gap-3">
          <span class="w-10 h-10 rounded-xl overflow-hidden bg-sandsoft grid place-items-center shrink-0 text-mblue">
            @if($f->product?->image_url)<img src="{{ $f->product->image_url }}" class="w-full h-full object-cover" alt="">@else<i data-lucide="image" class="w-4 h-4"></i>@endif
          </span>
          <div class="min-w-0 flex-1">
            <div class="text-xs font-extrabold text-navy truncate">{{ $f->product?->name ?? 'Produk dihapus' }}</div>
            <div class="text-[10px] text-ink/40">
              <span class="line-through">{{ rupiah($f->product?->price ?? 0) }}</span>
              <span class="text-accent font-bold">{{ rupiah($f->flash_price) }}</span>
              · {{ $f->discount_percent }}% OFF
            </div>
          </div>
          <span class="chip {{ $f->is_active && $f->ends_at->isFuture() && $f->starts_at->isPast() ? 'bg-mint/10 text-mint' : 'bg-navy/8 text-ink/45' }}">
            {{ ! $f->is_active ? 'Nonaktif' : ($f->ends_at->isPast() ? 'Berakhir' : ($f->starts_at->isFuture() ? 'Akan datang' : 'Aktif')) }}
          </span>
          <div class="flex gap-1.5">
            <form method="POST" action="{{ route('admin.promotions.flash.toggle', $f) }}">@csrf @method('PATCH')
              <button class="btn text-[10px] px-3 py-2 bg-sky/10 text-sky"><i data-lucide="power" class="w-3 h-3"></i>{{ $f->is_active ? 'Matikan' : 'Aktifkan' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.promotions.flash.destroy', $f) }}" onsubmit="return confirm('Hapus flash sale ini?')">@csrf @method('DELETE')
              <button class="btn text-[10px] px-3 py-2 bg-rose/8 text-rose"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
            </form>
          </div>
        </div>
        <div class="mt-2.5 flex items-center gap-2">
          <div class="flex-1 h-1.5 rounded-full bg-navy/8 overflow-hidden"><div class="h-full bg-gradient-to-r from-accent2 to-accent rounded-full" style="width: {{ $f->progress }}%"></div></div>
          <span class="text-[10px] font-bold text-ink/45 shrink-0">{{ $f->sold }}/{{ $f->quota }} terjual</span>
        </div>
        <div class="text-[10px] text-ink/35 mt-1">{{ $f->starts_at->format('d M H:i') }} → {{ $f->ends_at->format('d M H:i') }}</div>
      </div>
    @empty
      <div class="px-5 py-12 text-center text-xs text-ink/40">Belum ada flash sale. Buat yang pertama di samping.</div>
    @endforelse
  </section>
</section>

{{-- ============ VOUCHER ============ --}}
<section data-section="voucher" class="grid lg:grid-cols-3 gap-5 hidden">
  <div class="lg:col-span-1">
    <div class="card p-5 lg:sticky lg:top-32">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-grape/10 text-grape"><i data-lucide="ticket" class="w-5 h-5"></i></span>
      <h2 class="font-extrabold text-navy mt-3">Buat voucher</h2>
      <p class="text-[11px] text-ink/45 mt-1">Kode voucher dimasukkan pembeli saat checkout dan divalidasi server.</p>
      <form method="POST" action="{{ route('admin.promotions.coupon.store') }}" class="mt-4 space-y-3">@csrf
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Kode</label>
          <input name="code" class="field text-xs uppercase" placeholder="SNACKIN10" required>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Tipe</label>
            <select name="type" id="couponType" class="field text-xs">
              <option value="percent">Persen produk (%)</option>
              <option value="fixed">Nominal produk (Rp)</option>
              <option value="shipping">Gratis / potong ongkir (%)</option>
            </select>
          </div>
          <div>
            <label id="couponValueLabel" class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Nilai (%)</label>
            <input name="value" id="couponValue" type="number" min="1" max="100" class="field text-xs" value="10" required>
          </div>
        </div>
        <p id="couponHint" class="text-[10px] text-ink/40">Diskon dihitung dari subtotal produk. Maksimal 100%.</p>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Min. belanja</label>
            <input name="min_purchase" type="number" min="0" class="field text-xs" value="0">
          </div>
          <div>
            <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Kuota</label>
            <input name="quota" type="number" min="1" class="field text-xs" value="100" required>
          </div>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Kedaluwarsa <span class="normal-case tracking-normal text-ink/30">(opsional)</span></label>
          <input name="expires_at" type="datetime-local" class="field text-xs">
        </div>
        <button class="btn btn-primary w-full py-3 text-xs"><i data-lucide="save" class="w-3.5 h-3.5"></i>Simpan voucher</button>
      </form>
    </div>
  </div>

  <section class="lg:col-span-2 card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between">
      <h2 class="font-extrabold text-navy text-sm">Daftar voucher</h2>
      <span class="chip bg-grape/10 text-grape">{{ $coupons->count() }} voucher</span>
    </div>
    @forelse($coupons as $c)
      <div class="px-5 py-3.5 flex flex-wrap items-center gap-3 border-b border-navy/5 last:border-0">
        <span class="grid place-items-center w-10 h-10 rounded-xl bg-grape/10 text-grape shrink-0"><i data-lucide="ticket" class="w-4 h-4"></i></span>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-navy tracking-wide">{{ $c->code }} <span class="chip bg-accent/10 text-accent ml-1">{{ $c->label }}</span></div>
          <div class="text-[10px] text-ink/40">Min. {{ rupiah($c->min_purchase) }} · {{ $c->used_count }}/{{ $c->quota }} dipakai · {{ $c->expires_at ? 'sd '.$c->expires_at->format('d M Y') : 'tanpa batas' }}</div>
        </div>
        <span class="chip {{ $c->is_active && $c->remaining > 0 ? 'bg-mint/10 text-mint' : 'bg-navy/8 text-ink/45' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        <div class="flex gap-1.5">
          <form method="POST" action="{{ route('admin.promotions.coupon.toggle', $c) }}">@csrf @method('PATCH')
            <button class="btn text-[10px] px-3 py-2 bg-sky/10 text-sky"><i data-lucide="power" class="w-3 h-3"></i></button>
          </form>
          <form method="POST" action="{{ route('admin.promotions.coupon.destroy', $c) }}" onsubmit="return confirm('Hapus voucher ini?')">@csrf @method('DELETE')
            <button class="btn text-[10px] px-3 py-2 bg-rose/8 text-rose"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
          </form>
        </div>
      </div>
    @empty
      <div class="px-5 py-12 text-center text-xs text-ink/40">Belum ada voucher.</div>
    @endforelse
  </section>
</section>

{{-- ============ BANNER ============ --}}
<section data-section="banner" class="grid lg:grid-cols-3 gap-5 hidden">
  <div class="lg:col-span-1">
    <div class="card p-5 lg:sticky lg:top-32">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-sky/10 text-sky"><i data-lucide="image" class="w-5 h-5"></i></span>
      <h2 class="font-extrabold text-navy mt-3">Tambah banner promo</h2>
      <p class="text-[11px] text-ink/45 mt-1">Banner aktif tampil di halaman utama marketplace.</p>
      <form method="POST" enctype="multipart/form-data" action="{{ route('admin.promotions.banner.store') }}" class="mt-4 space-y-3">@csrf
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Judul</label>
          <input name="title" class="field text-xs" placeholder="Promo akhir pekan" required>
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Subtitle</label>
          <input name="subtitle" class="field text-xs" placeholder="Diskon dari berbagai toko pilihan">
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Tautan <span class="normal-case tracking-normal text-ink/30">(opsional)</span></label>
          <input name="link" class="field text-xs" placeholder="https://…">
        </div>
        <div>
          <label class="text-[10px] font-bold uppercase tracking-wider text-ink/40 mb-1 block">Gambar <span class="normal-case tracking-normal text-ink/30">(opsional)</span></label>
          <input name="image" type="file" accept="image/*" class="field text-xs !py-2">
        </div>
        <button class="btn btn-primary w-full py-3 text-xs"><i data-lucide="save" class="w-3.5 h-3.5"></i>Simpan banner</button>
      </form>
    </div>
  </div>

  <section class="lg:col-span-2 card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5"><h2 class="font-extrabold text-navy text-sm">Daftar banner</h2></div>
    @forelse($banners as $b)
      <div class="px-5 py-3.5 flex flex-wrap items-center gap-3 border-b border-navy/5 last:border-0">
        <span class="w-12 h-12 rounded-xl overflow-hidden bg-sandsoft grid place-items-center shrink-0 text-mblue">
          @if($b->image)<img src="{{ asset('storage/'.$b->image) }}" class="w-full h-full object-cover" alt="">@else<i data-lucide="image" class="w-4 h-4"></i>@endif
        </span>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-navy truncate">{{ $b->title }}</div>
          <div class="text-[10px] text-ink/40 truncate">{{ $b->subtitle }}</div>
        </div>
        <span class="chip {{ $b->is_active ? 'bg-mint/10 text-mint' : 'bg-navy/8 text-ink/45' }}">{{ $b->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        <div class="flex gap-1.5">
          <form method="POST" action="{{ route('admin.promotions.banner.toggle', $b) }}">@csrf @method('PATCH')
            <button class="btn text-[10px] px-3 py-2 bg-sky/10 text-sky"><i data-lucide="power" class="w-3 h-3"></i></button>
          </form>
          <form method="POST" action="{{ route('admin.promotions.banner.destroy', $b) }}" onsubmit="return confirm('Hapus banner ini?')">@csrf @method('DELETE')
            <button class="btn text-[10px] px-3 py-2 bg-rose/8 text-rose"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
          </form>
        </div>
      </div>
    @empty
      <div class="px-5 py-12 text-center text-xs text-ink/40">Belum ada banner.</div>
    @endforelse
  </section>
</section>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.promo-tab').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('.promo-tab').forEach(b => {
      const on = b === btn;
      b.classList.toggle('bg-navy', on);
      b.classList.toggle('text-white', on);
      b.classList.toggle('bg-white', !on);
      b.classList.toggle('border', !on);
      b.classList.toggle('border-navy/10', !on);
      b.classList.toggle('text-ink/55', !on);
    });
    document.querySelectorAll('[data-section]').forEach(sec => sec.classList.toggle('hidden', sec.dataset.section !== btn.dataset.panel));
  }));

  const product = document.getElementById('flashProduct');
  product?.addEventListener('change', () => {
    const opt = product.selectedOptions[0];
    const price = opt ? Number(opt.dataset.price || 0) : 0;
    const hint = document.getElementById('flashHint');
    const input = document.getElementById('flashPrice');
    if (hint) hint.textContent = price ? 'Harga normal: Rp ' + price.toLocaleString('id-ID') + '. Masukkan harga di bawah ini.' : '';
    if (input) { input.max = price || ''; }
  });

  const couponType = document.getElementById('couponType');
  const couponValue = document.getElementById('couponValue');
  const couponValueLabel = document.getElementById('couponValueLabel');
  const couponHint = document.getElementById('couponHint');
  function syncCouponType() {
    const type = couponType?.value;
    const shipping = type === 'shipping';
    const fixed = type === 'fixed';
    if (couponValueLabel) couponValueLabel.textContent = fixed ? 'Nilai (Rp)' : 'Nilai (%)';
    if (couponValue) {
      couponValue.max = fixed ? '' : '100';
      couponValue.value = fixed ? '25000' : '10';
    }
    if (couponHint) couponHint.textContent = shipping
      ? 'Isi 100 untuk gratis ongkir penuh, atau 50 untuk potong 50% ongkir tiap toko.'
      : fixed ? 'Potongan nominal dari subtotal produk.' : 'Diskon persen dari subtotal produk. Maksimal 100%.';
  }
  couponType?.addEventListener('change', syncCouponType);
</script>
@endpush
