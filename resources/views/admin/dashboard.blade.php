@extends('layouts.panel')
@section('title', 'Ringkasan marketplace')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Ringkasan marketplace')

@section('content')
@php
  $stats = [
    ['Pembeli', $users, 'users', 'bg-sky/10', 'text-sky'],
    ['Penjual', $sellers, 'store', 'bg-grape/10', 'text-grape'],
    ['Toko', $stores, 'badge-check', 'bg-mint/10', 'text-mint'],
    ['Produk', $products, 'box', 'bg-accent/10', 'text-accent'],
    ['Transaksi paid', $transactions, 'receipt', 'bg-rose/10', 'text-rose'],
    ['Pendapatan', 'Rp '.number_format($revenue, 0, ',', '.'), 'wallet', 'bg-sun/15', 'text-rose'],
    ['Komisi', 'Rp '.number_format($commission, 0, ',', '.'), 'percent', 'bg-navy/8', 'text-navy'],
    ['Rate komisi', number_format($commissionRate, 0).'%', 'sliders-horizontal', 'bg-sky/10', 'text-sky'],
  ];
  $maxRevenue = max(1, (float) $daily->max('t'));
  $maxCount = max(1, (int) $daily->max('c'));
@endphp

{{-- ===== STATS ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
  @foreach($stats as $i => [$label, $value, $icon, $bg, $color])
    <div class="card p-4 md:p-5 card-hover relative overflow-hidden {{ $i >= 4 ? 'col-span-1' : '' }}">
      <div class="absolute -right-5 -top-5 w-20 h-20 rounded-full {{ $bg }} blur-xl"></div>
      <div class="relative flex items-start justify-between gap-2">
        <div class="min-w-0">
          <div class="text-[10.5px] md:text-xs font-bold text-ink/45 truncate">{{ $label }}</div>
          <div class="text-base md:text-2xl font-extrabold text-navy mt-1 leading-tight truncate">{{ $value }}</div>
        </div>
        <span class="grid place-items-center w-9 h-9 rounded-xl {{ $bg }} {{ $color }} shrink-0"><i data-lucide="{{ $icon }}" class="w-[18px] h-[18px]"></i></span>
      </div>
    </div>
  @endforeach
</div>

{{-- ===== CHARTS ===== --}}
<div class="grid lg:grid-cols-2 gap-4 md:gap-5 mt-5">
  <section class="card p-5 md:p-6">
    <div class="flex items-start justify-between gap-3">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">14 hari terakhir</div>
        <h2 class="font-extrabold text-navy mt-0.5">Pertumbuhan transaksi</h2>
      </div>
      <span class="grid place-items-center w-9 h-9 rounded-xl bg-sky/10 text-sky"><i data-lucide="trending-up" class="w-[18px] h-[18px]"></i></span>
    </div>

    <div class="mt-6 flex items-end gap-1.5 h-36 sm:h-44">
      @forelse($daily as $d)
        @php $h = max(5, round($d->c / $maxCount * 100)); @endphp
        <div class="group flex-1 flex flex-col items-center justify-end h-full gap-1.5">
          <div class="w-full relative flex-1 flex items-end">
            <div class="w-full rounded-t-md bg-gradient-to-t from-sky to-grape group-hover:from-accent group-hover:to-coral transition-all duration-300" style="height: {{ $h }}%"></div>
            <div class="hidden group-hover:block absolute bottom-full mb-1 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-lg bg-navy px-2 py-1 text-[9px] font-bold text-white z-10">{{ $d->d }} · {{ $d->c }} trx</div>
          </div>
          <span class="text-[8px] text-ink/35 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($d->d)->format('d/m') }}</span>
        </div>
      @empty
        <div class="w-full h-full grid place-items-center text-center">
          <div>
            <i data-lucide="bar-chart-3" class="w-7 h-7 text-ink/20 mx-auto"></i>
            <p class="text-xs text-ink/40 mt-2">Belum ada transaksi berhasil.</p>
          </div>
        </div>
      @endforelse
    </div>
  </section>

  <section class="card p-5 md:p-6">
    <div class="flex items-start justify-between gap-3">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">14 hari terakhir</div>
        <h2 class="font-extrabold text-navy mt-0.5">Pendapatan marketplace</h2>
      </div>
      <span class="grid place-items-center w-9 h-9 rounded-xl bg-accent/10 text-accent"><i data-lucide="banknote" class="w-[18px] h-[18px]"></i></span>
    </div>

    <div class="mt-6 flex items-end gap-1.5 h-36 sm:h-44">
      @forelse($daily as $d)
        @php $h = max(5, round($d->t / $maxRevenue * 100)); @endphp
        <div class="group flex-1 flex flex-col items-center justify-end h-full gap-1.5">
          <div class="w-full relative flex-1 flex items-end">
            <div class="w-full rounded-t-md bg-gradient-to-t from-accent2 to-coral group-hover:from-mint group-hover:to-sky transition-all duration-300" style="height: {{ $h }}%"></div>
            <div class="hidden group-hover:block absolute bottom-full mb-1 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-lg bg-navy px-2 py-1 text-[9px] font-bold text-white z-10">Rp {{ number_format($d->t, 0, ',', '.') }}</div>
          </div>
          <span class="text-[8px] text-ink/35 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($d->d)->format('d/m') }}</span>
        </div>
      @empty
        <div class="w-full h-full grid place-items-center text-center">
          <div>
            <i data-lucide="line-chart" class="w-7 h-7 text-ink/20 mx-auto"></i>
            <p class="text-xs text-ink/40 mt-2">Belum ada pendapatan tercatat.</p>
          </div>
        </div>
      @endforelse
    </div>
  </section>
</div>

{{-- ===== VERIFICATION ===== --}}
<div class="grid lg:grid-cols-2 gap-4 md:gap-5 mt-5">
  <section class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between gap-3">
      <div>
        <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Butuh tindakan</div>
        <h2 class="font-extrabold text-navy mt-0.5">Toko menunggu verifikasi</h2>
        <p class="text-[10px] text-ink/40 mt-0.5">Setujui toko untuk mengaktifkan akun penjual. Email penjual tetap wajib terverifikasi.</p>
      </div>
      <span class="chip {{ $pending->count() ? 'bg-sun/15 text-rose' : 'bg-mint/10 text-mint' }}">{{ $pending->count() }} toko</span>
    </div>

    @forelse($pending as $s)
      <div class="px-5 py-3.5 flex flex-wrap items-center gap-3 border-b border-navy/5 last:border-0">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-navy to-navysoft text-white text-xs font-extrabold shrink-0">{{ strtoupper(substr($s->name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-navy truncate">{{ $s->name }}</div>
          <div class="text-[10px] text-ink/40 truncate">{{ $s->user->email }} · {{ $s->city ?? 'Lokasi belum diisi' }}</div>
          <div class="mt-0.5 text-[9px] font-bold {{ $s->user->email_verified_at ? 'text-mint' : 'text-rose' }}">
            {{ $s->user->email_verified_at ? 'Email terverifikasi' : 'Menunggu verifikasi email' }}
          </div>
        </div>
        <form method="POST" action="{{ route('admin.stores.status', $s) }}" class="flex gap-1.5">@csrf
          <button name="status" value="approved" class="btn bg-mint/12 text-mint text-[10px] px-3 py-2"><i data-lucide="check" class="w-3 h-3"></i>Setujui</button>
          <button name="status" value="rejected" class="btn bg-rose/10 text-rose text-[10px] px-3 py-2"><i data-lucide="x" class="w-3 h-3"></i>Tolak</button>
        </form>
      </div>
    @empty
      <div class="px-5 py-10 text-center">
        <div class="w-12 h-12 rounded-2xl bg-mint/10 grid place-items-center mx-auto text-mint"><i data-lucide="check-check" class="w-5 h-5"></i></div>
        <p class="text-xs text-ink/45 mt-2">Semua pendaftaran toko sudah diproses.</p>
      </div>
    @endforelse
  </section>

  <section class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-navy/5">
      <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Aktivitas terbaru</div>
      <h2 class="font-extrabold text-navy mt-0.5">Transaksi pembayaran</h2>
    </div>
    @forelse($recent as $p)
      @php
        $badge = match($p->status) {
          'paid' => 'bg-mint/10 text-mint', 'pending' => 'bg-sun/15 text-rose',
          'failed' => 'bg-rose/10 text-rose', 'expired' => 'bg-navy/8 text-ink/50',
          default => 'bg-grape/10 text-grape',
        };
      @endphp
      <div class="px-5 py-3 flex items-center gap-3 border-b border-navy/5 last:border-0">
        <span class="grid place-items-center w-8 h-8 rounded-lg bg-ivory text-ink/45 shrink-0"><i data-lucide="receipt" class="w-3.5 h-3.5"></i></span>
        <div class="min-w-0 flex-1">
          <div class="text-[11px] font-bold text-navy truncate">{{ $p->code }} · {{ $p->user->name }}</div>
          <div class="text-[10px] text-ink/35">{{ $p->created_at?->diffForHumans() }}</div>
        </div>
        <span class="text-[11px] font-extrabold text-navy shrink-0">Rp {{ number_format($p->gross_amount, 0, ',', '.') }}</span>
        <span class="chip {{ $badge }} capitalize text-[9px]">{{ $p->status }}</span>
      </div>
    @empty
      <div class="px-5 py-10 text-center text-xs text-ink/40">Belum ada transaksi.</div>
    @endforelse
  </section>
</div>

{{-- ===== TOKO RESMI ===== --}}
<section class="card overflow-hidden mt-5">
  <div class="px-5 py-4 border-b border-navy/5 flex flex-wrap items-center justify-between gap-3">
    <div>
      <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Badge marketplace</div>
      <h2 class="font-extrabold text-navy mt-0.5">Toko Resmi (Mall)</h2>
    </div>
    <span class="chip bg-accent/10 text-accent">{{ $officialCandidates->where('is_official', true)->count() }} dari {{ $officialCandidates->count() }} toko</span>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 p-4">
    @forelse($officialCandidates as $s)
      <div class="flex items-center gap-3 rounded-2xl border border-navy/8 bg-sandsoft/40 p-3">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-navysoft to-navy text-xs font-extrabold text-white">{{ strtoupper(substr($s->name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1">
          <div class="truncate text-xs font-extrabold text-navy">{{ $s->name }}</div>
          <div class="text-[10px] text-ink/45">{{ $s->products_count ?? $s->products()->count() }} produk</div>
        </div>
        <form method="POST" action="{{ route('admin.stores.official', $s) }}">@csrf
          <button class="chip {{ $s->is_official ? 'bg-navy text-white' : 'bg-white text-ink/50 ring-1 ring-navy/10' }}">
            <i data-lucide="{{ $s->is_official ? 'badge-check' : 'badge-check' }}" class="w-3 h-3"></i>{{ $s->is_official ? 'Mall' : 'Jadikan Mall' }}
          </button>
        </form>
      </div>
    @empty
      <p class="col-span-full py-6 text-center text-xs text-ink/45">Belum ada toko terverifikasi.</p>
    @endforelse
  </div>
</section>

{{-- ===== RECENT ORDERS ===== --}}
<section class="card overflow-hidden mt-5">
  <div class="px-5 py-4 border-b border-navy/5 flex items-center justify-between">
    <div>
      <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Seluruh marketplace</div>
      <h2 class="font-extrabold text-navy mt-0.5">Pesanan terbaru</h2>
    </div>
    <span class="chip bg-navy/5 text-ink/45">Data dari Eloquent ORM</span>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-xs min-w-[620px]">
      <thead class="bg-ivory/70 text-left text-[10px] uppercase tracking-wider text-ink/35">
        <tr><th class="px-5 py-2.5">No. pesanan</th><th>Toko</th><th>Pembeli</th><th>Item</th><th>Total</th><th>Status</th></tr>
      </thead>
      <tbody class="divide-y divide-navy/5">
        @forelse($recentOrders as $o)
          <tr class="hover:bg-ivory/60 transition">
            <td class="px-5 py-3 font-bold text-navy">{{ $o->order_number }}</td>
            <td class="text-ink/60">{{ $o->store->name }}</td>
            <td class="text-ink/60">{{ $o->user->name }}</td>
            <td class="text-ink/60">{{ $o->items->sum('qty') }} item</td>
            <td class="font-bold text-navy">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="chip bg-navy/5 text-ink/50 capitalize">{{ str_replace('_', ' ', $o->status) }}</span></td>
          </tr>
        @empty
          <tr><td colspan="6" class="px-5 py-8 text-center text-ink/40">Belum ada pesanan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
