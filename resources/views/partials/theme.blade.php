<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
      colors: {
        /* Snackin green — hangat, bersih, dan selaras dengan logo */
        navy: '#1B3A2A',       /* Hijau tua — heading, tombol, header */
        navysoft: '#2C5A42',   /* Hijau medium */
        ivory: '#FBFAF5',      /* Putih hangat */
        sand: '#EAE2D0',       /* Krem lembut */
        sandsoft: '#F5F1E7',   /* Krem hampir putih */
        mblue: '#DCE6D8',      /* Sage muda */
        accent: '#2F6B4F',     /* Hijau utama */
        accent2: '#1B3A2A',    /* Gradient */
        coral: '#4E8A69',      /* Hijau terang */
        sun: '#C9A227',        /* Emas */
        mint: '#2F8F5B',       /* Hijau sukses */
        sky: '#0F766E',        /* Teal info */
        grape: '#80613A',      /* Cokelat lembut */
        rose: '#B4651E',       /* Amber untuk promo / harga */
        ink: '#2F2A23',        /* Teks gelap hangat */
      },
      boxShadow: {
        soft: '0 24px 60px -30px rgba(27,58,42,.30)',
        card: '0 2px 14px rgba(27,58,42,.06)',
        lift: '0 20px 44px -24px rgba(27,58,42,.30)',
      },
      borderRadius: { '4xl': '1.75rem', '5xl': '2.5rem' },
      keyframes: {
        floaty: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
        rise: { '0%': { opacity: 0, transform: 'translateY(14px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
        shine: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } },
      },
      animation: {
        floaty: 'floaty 6s ease-in-out infinite',
        rise: 'rise .5s ease-out both',
        shine: 'shine 2.5s linear infinite',
      },
    },
  },
};
</script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
  html { scroll-behavior: smooth; }
  body { background-color: #FBFAF5; }
  ::selection { background: #2F6B4F; color: #fff; }

  /* --- layout rhythm --- */
  section[id], div[id] { scroll-margin-top: 110px; }
  h1, h2, h3 { text-wrap: balance; }
  p { text-wrap: pretty; }
  main img, aside img { image-rendering: auto; }
  table { width: 100%; border-collapse: separate; border-spacing: 0; }
  th, td { vertical-align: middle; }
  tbody tr { transition: background-color .18s ease; }

  /* --- scrollbars --- */
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  .panel-scroll { scrollbar-width: thin; scrollbar-color: rgba(47,107,79,.45) transparent; }
  .panel-scroll::-webkit-scrollbar { width: 6px; }
  .panel-scroll::-webkit-scrollbar-thumb { background: rgba(47,107,79,.4); border-radius: 9999px; }

  /* --- buttons --- */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; font-weight: 700; border-radius: 9999px; transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease, color .2s ease; }
  .btn:active { transform: scale(.97); }
  .btn-primary {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #2F6B4F 0%, #1B3A2A 100%);
    color: #fff;
    box-shadow: inset 0 1px 0 rgba(201,162,39,.32), 0 14px 30px -14px rgba(27,58,42,.58);
  }
  .btn-primary::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(105deg, transparent 22%, rgba(201,162,39,.28) 50%, transparent 78%);
    transform: translateX(-120%);
    transition: transform .65s ease;
    pointer-events: none;
  }
  .btn-primary:hover::after { transform: translateX(120%); }
  .btn-primary:hover { filter: brightness(1.06); box-shadow: inset 0 1px 0 rgba(201,162,39,.42), 0 18px 34px -14px rgba(27,58,42,.66); transform: translateY(-1px); }
  .btn-navy { background: #1B3A2A; color: #fff; }
  .btn-navy:hover { background: #2C5A42; transform: translateY(-1px); }
  .btn-ghost { border: 1.5px solid rgba(27,58,42,.16); color: #1B3A2A; background: #fff; }
  .btn-ghost:hover { border-color: #2F6B4F; color: #2F6B4F; background: #F5F1E7; }

  /* --- cards --- */
  .card {
    position: relative;
    background: #fff;
    border: 1px solid rgba(27,58,42,.08);
    border-radius: 1.35rem;
    box-shadow: 0 1px 0 rgba(47,107,79,.08), 0 12px 30px -22px rgba(27,58,42,.32);
  }
  .card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 1.25rem;
    right: 1.25rem;
    height: 2px;
    border-radius: 9999px;
    background: linear-gradient(90deg, transparent, rgba(201,162,39,.6), transparent);
    pointer-events: none;
  }
  .card-hover { transition: transform .28s cubic-bezier(.2,.8,.2,1), box-shadow .28s ease, border-color .28s ease; }
  .card-hover:hover { transform: translateY(-6px); box-shadow: 0 26px 50px -26px rgba(27,58,42,.4); border-color: rgba(47,107,79,.3); }
  .lift { transition: transform .28s cubic-bezier(.2,.8,.2,1), box-shadow .28s ease; }
  .lift:hover { transform: translateY(-4px); box-shadow: 0 24px 44px -26px rgba(27,58,42,.36); }

  /* --- kartu yang ikut gerak saat kursor dekat --- */
  .magnetic-card {
    position: relative;
    transform-style: preserve-3d;
    will-change: transform;
    transition: transform .14s ease-out, box-shadow .25s ease;
  }
  .magnetic-card > * { position: relative; z-index: 1; }
  .magnetic-card::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(180px circle at var(--mx, 50%) var(--my, 50%), rgba(201,162,39,.26), transparent 70%);
    opacity: var(--glow, 0);
    transition: opacity .22s ease;
  }

  /* --- carousel --- */
  .banner-dot { width: 7px; height: 7px; border-radius: 9999px; background: rgba(27,58,42,.22); transition: all .25s ease; }
  .banner-dot.is-active { width: 22px; background: #2F6B4F; }
  .banner-dot.on-dark { background: rgba(255,255,255,.42); }
  .banner-dot.on-dark.is-active { background: #F0D89C; }

  /* --- text helpers --- */
  .line-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
  .line-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .line-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
  .text-gradient { background: linear-gradient(100deg, #1B3A2A, #2F6B4F 50%, #C9A227); -webkit-background-clip: text; background-clip: text; color: transparent; }

  /* --- decorative --- */
  .mesh-hero {
    background:
      radial-gradient(58% 82% at 86% 8%, rgba(201,162,39,.28) 0%, transparent 62%),
      radial-gradient(52% 70% at 8% 100%, rgba(78,138,105,.34) 0%, transparent 62%),
      linear-gradient(120deg, #1B3A2A 0%, #234C36 48%, #2F6B4F 100%);
  }
  .mesh-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: linear-gradient(105deg, transparent 26%, rgba(201,162,39,.16) 48%, transparent 70%);
    background-size: 220% 100%;
    animation: heroSheen 9s ease-in-out infinite;
  }
  @keyframes heroSheen {
    0%, 100% { background-position: -120% 0; }
    50% { background-position: 120% 0; }
  }
  .dot-grid { background-image: radial-gradient(rgba(255,255,255,.18) 1px, transparent 0); background-size: 18px 18px; }
  .dot-grid-gold { background-image: radial-gradient(rgba(201,162,39,.22) 1px, transparent 0); background-size: 16px 16px; }
  .noise { position: relative; }
  .noise::after { content: ""; position: absolute; inset: 0; opacity: .22; pointer-events: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='140' height='140'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.22'/%3E%3C/svg%3E"); mix-blend-mode: overlay; }

  /* --- form controls --- */
  .field { width: 100%; border: 1.5px solid rgba(27,58,42,.13); background: #fff; border-radius: 1rem; padding: .72rem 1rem; font-size: .9rem; color: #2F2A23; transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease; }
  .field:hover { border-color: rgba(47,107,79,.35); }
  .field:focus { outline: none; border-color: #2F6B4F; box-shadow: 0 0 0 4px rgba(47,107,79,.14); }
  .field::placeholder { color: rgba(47,42,35,.42); }
  select.field { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%232F2A23' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 1rem center; padding-right: 2.5rem; -webkit-appearance: none; appearance: none; }

  /* --- misc --- */
  .chip { display: inline-flex; align-items: center; gap: .35rem; border-radius: 9999px; padding: .35rem .75rem; font-size: .72rem; font-weight: 700; letter-spacing: .01em; }
  .ticker { animation: shine 3s linear infinite; background-size: 200% auto; }
  .safe-bottom { padding-bottom: calc(5.5rem + env(safe-area-inset-bottom)); }
  @media (min-width: 768px) { .safe-bottom { padding-bottom: 0; } }
  .nav-link { position: relative; }
  .nav-link::after { content: ""; position: absolute; left: 0; right: 100%; bottom: -6px; height: 2px; background: #2F6B4F; transition: right .25s ease; border-radius: 2px; }
  .nav-link:hover::after { right: 0; }
  [x-cloak] { display: none !important; }
</style>
