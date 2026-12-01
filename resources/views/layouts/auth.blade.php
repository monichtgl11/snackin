<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Masuk') · Snackin</title>
@include('partials.theme')
</head>
<body class="bg-ivory text-ink font-sans antialiased min-h-screen">

<div class="min-h-screen grid lg:grid-cols-2">

  {{-- ===== VISUAL PANEL ===== --}}
  <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden mesh-hero noise text-white p-10 xl:p-14">
    <div class="absolute inset-0 dot-grid opacity-25"></div>
    <div class="absolute -right-20 -bottom-24 w-80 h-80 rounded-full bg-accent/20 blur-3xl"></div>
    <div class="absolute right-16 top-24 w-28 h-28 rounded-full border border-white/10 animate-floaty"></div>

    <div class="relative">
      @include('partials.logo', ['word' => 'text-2xl', 'onDark' => true])
    </div>

    <div class="relative max-w-md">
      <span class="chip bg-white/10 border border-white/15 text-white/75"><i data-lucide="cookie" class="w-3.5 h-3.5 text-sun"></i>Cemilan kurasi · banyak toko</span>
      <h1 class="text-4xl xl:text-5xl font-extrabold leading-[1.06] mt-5">Cemilan enak,<br>satu keranjang.</h1>
      <p class="text-sm text-white/55 mt-4 leading-relaxed">Belanja camilan dari toko terverifikasi, bayar sekali, lalu pantau setiap pesanan sampai tiba di rumah.</p>

      <div class="mt-8 space-y-3">
        @foreach([
          ['shield-check', 'Pembayaran tervalidasi server-side'],
          ['split', 'Pesanan otomatis dipisah per toko'],
          ['message-square-heart', 'Ulasan hanya dari pembeli asli'],
        ] as [$ic, $txt])
          <div class="flex items-center gap-3 text-sm text-white/70">
            <span class="grid place-items-center w-8 h-8 rounded-lg bg-white/10 text-white/70"><i data-lucide="{{ $ic }}" class="w-4 h-4"></i></span>{{ $txt }}
          </div>
        @endforeach
      </div>
    </div>

    <div class="relative flex items-center gap-3">
    </div>
  </aside>

  {{-- ===== FORM PANEL ===== --}}
  <main class="flex flex-col min-h-screen">
    <div class="lg:hidden flex items-center justify-between px-5 h-16 border-b border-accent/15">
      @include('partials.logo', ['word' => 'text-lg'])
      <a href="{{ route('home') }}" class="text-xs font-bold text-ink/50 hover:text-accent transition">Ke beranda</a>
    </div>

    <div class="flex-1 flex items-center justify-center px-5 py-10">
      <div class="w-full max-w-md card p-6 sm:p-8 shadow-lift">
        @if(session('ok'))
          <div class="mb-4 rounded-2xl border border-mint/25 bg-mint/10 px-4 py-3 text-sm text-navy">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
          <div class="mb-4 rounded-2xl border border-rose/25 bg-rose/10 px-4 py-3 text-sm text-navy space-y-0.5">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
          </div>
        @endif

        @yield('content')
      </div>
    </div>

    <div class="px-5 pb-6 text-center text-[11px] text-ink/35">
      © {{ date('Y') }} Snackin · <a href="{{ route('home') }}" class="hover:text-accent transition">Kembali ke marketplace</a>
    </div>
  </main>
</div>

<script>if (window.lucide) lucide.createIcons();</script>
@stack('scripts')
</body>
</html>
