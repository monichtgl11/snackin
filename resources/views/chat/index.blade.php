@php $inPanel = auth()->user()->isAdmin() || auth()->user()->isSeller(); @endphp
@extends($inPanel ? 'layouts.panel' : 'layouts.app')
@section('title', 'Chat')
@section('eyebrow', $inPanel ? (auth()->user()->isAdmin() ? 'Admin workspace' : 'Seller workspace') : 'Pusat bantuan')
@section('heading', 'Chat')

@section('content')
<div class="grid lg:grid-cols-[320px_1fr] gap-5 items-start">
  <section class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-sand/70 flex items-center justify-between">
      <div>
        <h2 class="font-extrabold text-navy text-sm">Percakapan</h2>
        <p class="text-[10px] text-ink/40 mt-0.5">{{ $conversations->count() }} percakapan</p>
      </div>
      @if(auth()->user()->role !== 'admin')
        <form method="POST" action="{{ route('chat.withAdmin') }}">
          @csrf
          <input type="hidden" name="body" value="Halo, saya butuh bantuan.">
          <button class="btn btn-ghost !py-1.5 !px-3 !text-[10px]"><i data-lucide="life-buoy" class="w-3.5 h-3.5"></i>Bantuan</button>
        </form>
      @endif
    </div>

    @if($conversations->count())
      <div class="divide-y divide-sand/70 max-h-[560px] overflow-y-auto">
        @foreach($conversations as $c)
          @php $activeId = $active?->id === $c->id; @endphp
          <a href="{{ route('chat', ['c' => $c->id]) }}" class="block px-5 py-4 transition {{ $activeId ? 'bg-accent/10 border-l-2 border-accent' : 'hover:bg-sandsoft/50 border-l-2 border-transparent' }}">
            <div class="flex items-start gap-3">
              <span class="grid place-items-center w-9 h-9 rounded-xl {{ $activeId ? 'bg-accent text-white' : 'bg-sandsoft text-navy' }} shrink-0">
                <i data-lucide="{{ $c->is_support ? 'life-buoy' : 'message-circle' }}" class="w-4 h-4"></i>
              </span>
              <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-2">
                  <p class="text-xs font-extrabold text-navy truncate">{{ $c->titleFor(auth()->user()) }}</p>
                  <span class="text-[9px] text-ink/35 shrink-0">{{ $c->updated_at->diffForHumans(null, true) }}</span>
                </div>
                <p class="text-[10px] text-ink/45 truncate mt-0.5">{{ $c->latestMessage?->body ?? 'Belum ada pesan' }}</p>
                @if($c->status === 'closed')<span class="chip !px-2 !py-0.5 !text-[8px] bg-rose/10 text-rose mt-1.5">Ditutup</span>@endif
              </div>
            </div>
          </a>
        @endforeach
      </div>
    @else
      <div class="p-8 text-center">
        <span class="grid place-items-center w-12 h-12 rounded-2xl bg-sandsoft text-accent mx-auto"><i data-lucide="messages-square" class="w-5 h-5"></i></span>
        <p class="text-xs font-bold text-navy mt-3">Belum ada percakapan</p>
        <p class="text-[10px] text-ink/45 mt-1">Buka toko lalu klik “Chat penjual”, atau minta bantuan lewat tombol Bantuan.</p>
      </div>
    @endif
  </section>

  <section class="card overflow-hidden min-h-[560px] flex flex-col" id="chatPane"
    @if($active) data-conversation="{{ $active->id }}" @endif>
    @if($active)
      <div class="px-5 py-4 border-b border-sand/70 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <span class="grid place-items-center w-10 h-10 rounded-xl bg-accent/10 text-accent"><i data-lucide="{{ $active->is_support ? 'life-buoy' : 'store' }}" class="w-5 h-5"></i></span>
          <div>
            <h2 class="font-extrabold text-navy text-sm">{{ $active->titleFor(auth()->user()) }}</h2>
            <p class="text-[10px] text-ink/40 mt-0.5">{{ $active->is_support ? 'Chat dengan tim Snackin' : ($active->store?->name ?? 'Chat toko') }} · {{ $active->status === 'open' ? 'Aktif' : 'Ditutup' }}</p>
          </div>
        </div>
        @can('close', $active)
          @if($active->status === 'open')
            <form method="POST" action="{{ route('chat.close', $active) }}">
              @csrf
              <button class="btn btn-ghost !py-1.5 !px-3 !text-[10px]"><i data-lucide="circle-check" class="w-3.5 h-3.5"></i>Tutup chat</button>
            </form>
          @endif
        @endcan
      </div>

      <div id="messageList" class="flex-1 overflow-y-auto p-5 space-y-3 bg-sandsoft/25" data-last-id="{{ $active->messages->max('id') ?? 0 }}">
        @forelse($active->messages as $m)
          <div class="flex {{ $m->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[78%]">
              <div class="text-[9px] text-ink/35 mb-1 {{ $m->user_id === auth()->id() ? 'text-right' : '' }}">{{ $m->user?->name ?? 'Pengguna' }} · {{ $m->created_at->format('H:i') }}</div>
              <div class="rounded-2xl px-4 py-2.5 text-xs leading-relaxed shadow-card {{ $m->user_id === auth()->id() ? 'bg-navy text-white rounded-br-md' : 'bg-white text-ink/75 rounded-bl-md border border-sand' }}">
                {!! nl2br(e($m->body)) !!}
              </div>
            </div>
          </div>
        @empty
          <div class="h-full grid place-items-center text-center">
            <div>
              <i data-lucide="message-circle" class="w-7 h-7 text-ink/25 mx-auto"></i>
              <p class="text-xs text-ink/45 mt-2">Mulai percakapan dengan mengirim pesan pertama.</p>
            </div>
          </div>
        @endforelse
      </div>

      @if($active->status === 'open')
        <form method="POST" action="{{ route('chat.send', $active) }}" class="p-4 border-t border-sand/70 flex items-end gap-3">
          @csrf
          <textarea name="body" rows="2" maxlength="2000" required placeholder="Tulis pesan…" class="field resize-none"></textarea>
          <button class="btn btn-primary !px-5 !py-3"><i data-lucide="send" class="w-4 h-4"></i>Kirim</button>
        </form>
      @else
        <div class="p-4 border-t border-sand/70 text-center text-[11px] text-ink/45">Percakapan ini sudah ditutup.</div>
      @endif
    @else
      <div class="h-full grid place-items-center text-center p-8">
        <div>
          <span class="grid place-items-center w-16 h-16 rounded-3xl bg-sandsoft text-accent mx-auto"><i data-lucide="messages-square" class="w-7 h-7"></i></span>
          <p class="text-sm font-extrabold text-navy mt-4">Pilih percakapan</p>
          <p class="text-xs text-ink/45 mt-1">Pesan dari pembeli, penjual, atau tim Snackin akan muncul di sini.</p>
        </div>
      </div>
    @endif
  </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const pane = document.getElementById('chatPane');
  const list = document.getElementById('messageList');
  if (!pane || !list || !pane.dataset.conversation) return;

  let lastId = Number(list.dataset.lastId || 0);
  const url = '{{ route('chat.poll', $active ?? 0) }}';

  function render(m) {
    const wrap = document.createElement('div');
    wrap.className = 'flex ' + (m.mine ? 'justify-end' : 'justify-start');
    const bubble = document.createElement('div');
    bubble.className = 'max-w-[78%]';
    const meta = document.createElement('div');
    meta.className = 'text-[9px] text-ink/35 mb-1 ' + (m.mine ? 'text-right' : '');
    meta.textContent = m.name + ' · ' + m.time;
    const text = document.createElement('div');
    text.className = 'rounded-2xl px-4 py-2.5 text-xs leading-relaxed shadow-card ' +
      (m.mine ? 'bg-navy text-white rounded-br-md' : 'bg-white text-ink/75 rounded-bl-md border border-sand');
    text.style.whiteSpace = 'pre-wrap';
    text.textContent = m.body;
    bubble.append(meta, text);
    wrap.append(bubble);
    return wrap;
  }

  setInterval(async () => {
    try {
      const res = await fetch(url + '?after=' + lastId, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) return;
      const data = await res.json();
      (data.messages || []).forEach(m => {
        if (m.id <= lastId) return;
        list.querySelector('.h-full.grid')?.remove();
        list.append(render(m));
        lastId = m.id;
      });
      if (data.messages && data.messages.length) list.scrollTop = list.scrollHeight;
    } catch (e) {}
  }, 4000);
})();
</script>
@endpush
