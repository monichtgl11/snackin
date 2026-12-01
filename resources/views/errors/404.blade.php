<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <title>Halaman tidak ditemukan · Snackin</title>
  @include('partials.theme')
</head>
<body class="bg-ivory text-ink font-sans antialiased">
  <main class="min-h-screen grid place-items-center px-5 py-12">
    <div class="w-full max-w-lg text-center">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-navy font-extrabold text-lg mb-10">
        <span class="grid place-items-center w-10 h-10 rounded-xl bg-navy text-white shadow-soft"><i data-lucide="zap" class="w-5 h-5 fill-current"></i></span>
        Snackin
      </a>

      <div class="relative mx-auto w-40 h-40 md:w-48 md:h-48">
        <div class="absolute inset-0 rounded-full bg-sun/25 blur-2xl"></div>
        <div class="relative h-full rounded-5xl bg-white border border-sand shadow-soft grid place-items-center">
          <span class="text-7xl md:text-8xl font-extrabold text-navy tracking-tighter">404</span>
        </div>
        <span class="absolute -right-3 -top-3 grid place-items-center w-12 h-12 rounded-2xl bg-accent text-white shadow-lift rotate-6"><i data-lucide="cookie" class="w-6 h-6"></i></span>
      </div>

      <span class="chip bg-accent/10 text-accent mt-9"><i data-lucide="compass" class="w-3.5 h-3.5"></i>Jalurnya bukan camilan</span>
      <h1 class="text-2xl md:text-3xl font-extrabold text-navy mt-4">Halaman tidak ditemukan</h1>
      <p class="text-sm text-ink/50 mt-2 max-w-md mx-auto">Alamat yang kamu buka mungkin salah, dipindahkan, atau tidak tersedia. Yuk kembali cari cemilan favoritmu.</p>

      <div class="mt-7 flex flex-wrap items-center justify-center gap-2.5">
        <a href="{{ route('home') }}" class="btn btn-primary px-5 py-3 text-sm"><i data-lucide="house" class="w-4 h-4"></i>Ke beranda</a>
        <a href="{{ route('home') }}#katalog" class="btn btn-ghost px-5 py-3 text-sm"><i data-lucide="layout-grid" class="w-4 h-4"></i>Lihat katalog</a>
      </div>
    </div>
  </main>
  <script>if (window.lucide) lucide.createIcons();</script>
</body>
</html>
