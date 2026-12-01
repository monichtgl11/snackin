@php $inPanel = auth()->user()->isAdmin() || auth()->user()->isSeller(); @endphp
@extends($inPanel ? 'layouts.panel' : 'layouts.app')
@section('title', 'Notifikasi')
@section('eyebrow', $inPanel ? (auth()->user()->isAdmin() ? 'Admin workspace' : 'Seller workspace') : 'Akun saya')
@section('heading', 'Notifikasi')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div>
    <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-accent">Informasi terbaru</p>
    <h2 class="text-lg md:text-xl font-extrabold text-navy mt-1">Notifikasi kamu</h2>
    <p class="text-xs text-ink/45 mt-1">Pesanan, status pengiriman, pesan baru, dan hasil verifikasi toko.</p>
  </div>
  @if($notifications->whereNull('read_at')->count())
    <form method="POST" action="{{ route('notifications.read-all') }}">
      @csrf
      <button class="btn btn-ghost text-xs px-4 py-2.5"><i data-lucide="check-check" class="w-4 h-4"></i>Tandai semua dibaca</button>
    </form>
  @endif
</div>

<section class="card overflow-hidden">
  @if($notifications->count())
    <div class="divide-y divide-sand/70">
      @foreach($notifications as $n)
        @php $icon = match($n->type) {
          'chat' => 'message-circle',
          'order' => 'package',
          'payment' => 'wallet',
          'store' => 'badge-check',
          'review' => 'star',
          'dispute' => 'scale',
          default => 'bell',
        }; @endphp
        <div class="px-5 py-4 flex items-start gap-3 {{ $n->read_at ? '' : 'bg-accent/[.04]' }}">
          <span class="grid place-items-center w-10 h-10 rounded-xl {{ $n->read_at ? 'bg-sandsoft text-ink/45' : 'bg-accent text-white' }} shrink-0">
            <i data-lucide="{{ $icon }}" class="w-[18px] h-[18px]"></i>
          </span>
          <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
              <p class="text-xs font-extrabold text-navy">{{ $n->title }}</p>
              @if(!$n->read_at)<span class="chip !px-2 !py-0.5 !text-[8px] bg-accent/10 text-accent">Baru</span>@endif
              <span class="text-[10px] text-ink/35">{{ $n->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-xs text-ink/55 mt-1 leading-relaxed">{{ $n->body }}</p>
            <div class="mt-2 flex flex-wrap items-center gap-3">
              @if($n->link)<a href="{{ $n->link }}" class="text-[10px] font-extrabold text-accent hover:text-navy transition">Lihat detail</a>@endif
              @if(!$n->read_at)
                <form method="POST" action="{{ route('notifications.read', $n) }}">
                  @csrf
                  <button class="text-[10px] font-bold text-ink/40 hover:text-navy transition">Tandai dibaca</button>
                </form>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <div class="px-5 py-4 border-t border-sand/70">{{ $notifications->links() }}</div>
  @else
    <div class="p-12 text-center">
      <span class="grid place-items-center w-14 h-14 rounded-2xl bg-sandsoft text-accent mx-auto"><i data-lucide="bell" class="w-6 h-6"></i></span>
      <p class="text-sm font-extrabold text-navy mt-4">Belum ada notifikasi</p>
      <p class="text-xs text-ink/45 mt-1">Informasi penting akan muncul di sini saat ada aktivitas baru.</p>
    </div>
  @endif
</section>
@endsection
