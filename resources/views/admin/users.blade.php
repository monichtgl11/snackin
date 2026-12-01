@extends('layouts.panel')
@section('title', 'Pengguna')
@section('eyebrow', 'Admin workspace')
@section('heading', 'Kelola pengguna')

@section('content')
@php
  $customers = $users->where('role', 'customer')->count();
  $sellersCount = $users->where('role', 'seller')->count();
  $inactive = $users->where('is_active', false)->count();
@endphp

<div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-5">
  @foreach([
    ['Pembeli', $customers, 'users', 'bg-sky/10 text-sky'],
    ['Penjual', $sellersCount, 'store', 'bg-grape/10 text-grape'],
    ['Nonaktif', $inactive, 'user-x', 'bg-rose/10 text-rose'],
  ] as [$label, $val, $icon, $style])
    <div class="card p-4 flex items-center gap-3">
      <span class="grid place-items-center w-9 h-9 rounded-xl {{ $style }}"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></span>
      <div><div class="text-[10px] text-ink/40 font-bold uppercase tracking-wider">{{ $label }}</div><div class="text-lg font-extrabold text-navy">{{ $val }}</div></div>
    </div>
  @endforeach
</div>

<section class="card overflow-hidden">
  <div class="px-5 py-4 border-b border-navy/5 flex flex-wrap items-center justify-between gap-3">
    <div>
      <div class="text-[10px] font-extrabold uppercase tracking-widest text-ink/35">Daftar akun</div>
      <h2 class="font-extrabold text-navy mt-0.5">Pembeli & penjual</h2>
    </div>
    <div class="relative w-full sm:w-64">
      <i data-lucide="search" class="w-3.5 h-3.5 text-ink/30 absolute left-3 top-1/2 -translate-y-1/2"></i>
      <input id="userSearch" placeholder="Cari nama atau email…" class="field !pl-9 !py-2 text-xs">
    </div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-xs min-w-[640px]">
      <thead class="bg-ivory/70 text-left text-[10px] uppercase tracking-wider text-ink/35">
        <tr><th class="px-5 py-2.5">Pengguna</th><th>Role</th><th>Telepon</th><th>Status</th><th class="text-right px-5">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-navy/5" id="userRows">
        @foreach($users as $u)
          <tr class="user-row hover:bg-ivory/60 transition" data-search="{{ strtolower($u->name.' '.$u->email) }}">
            <td class="px-5 py-3">
              <div class="flex items-center gap-2.5">
                <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-navy to-navysoft text-white text-xs font-extrabold shrink-0">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                <div class="min-w-0">
                  <div class="font-bold text-navy truncate">{{ $u->name }}</div>
                  <div class="text-[10px] text-ink/40 truncate">{{ $u->email }}</div>
                  <div class="text-[9px] font-bold {{ $u->email_verified_at ? 'text-mint' : 'text-rose' }}">{{ $u->email_verified_at ? 'Email terverifikasi' : 'Email belum terverifikasi' }}</div>
                </div>
              </div>
            </td>
            <td><span class="chip {{ $u->role === 'seller' ? 'bg-grape/10 text-grape' : 'bg-sky/10 text-sky' }} capitalize">{{ $u->role }}</span></td>
            <td class="text-ink/55">{{ $u->phone ?: '—' }}</td>
            <td><span class="chip {{ $u->is_active ? 'bg-mint/10 text-mint' : 'bg-rose/10 text-rose' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="px-5 text-right">
              <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf
                <button class="btn text-[10px] px-3 py-2 {{ $u->is_active ? 'bg-rose/10 text-rose' : 'bg-mint/10 text-mint' }}">
                  <i data-lucide="{{ $u->is_active ? 'ban' : 'check' }}" class="w-3 h-3"></i>{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="px-5 py-3 border-t border-navy/5">{{ $users->links() }}</div>
</section>
@endsection

@push('scripts')
<script>
  document.getElementById('userSearch')?.addEventListener('input', function () {
    const term = this.value.toLowerCase();
    document.querySelectorAll('.user-row').forEach(row => {
      row.classList.toggle('hidden', !row.dataset.search.includes(term));
    });
  });
</script>
@endpush
