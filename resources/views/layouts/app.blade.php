<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Pakistani Baba Biryani') 🇵🇰</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<style>
  :root {
    --saffron: #E8A020; --saffron-light: #FFF3D6;
    --emerald: #1B5E3B; --emerald-light: #E8F5EE;
    --cream: #FDF6EC; --smoke: #F7F3EE;
    --charcoal: #1C1C1C; --muted: #6B6460;
    --border: rgba(0,0,0,0.10);
    --radius: 16px; --radius-sm: 8px;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Lato', sans-serif; background: var(--cream); color: var(--charcoal); }

  /* NAV */
  nav.topnav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    background: rgba(253,246,236,0.97); backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 5%; height: 64px;
  }
  .nav-logo {
    font-family: 'Playfair Display', serif; font-size: 1.2rem;
    font-weight: 700; color: var(--emerald); text-decoration: none;
  }
  .nav-links { display: flex; gap: 2rem; list-style: none; align-items: center; }
  .nav-links a {
    text-decoration: none; color: var(--charcoal);
    font-size: 0.9rem; font-weight: 600; transition: color 0.2s;
  }
  .nav-links a:hover, .nav-links a.active { color: var(--emerald); }
  .nav-links a.btn-nav {
    background: var(--emerald); color: #fff;
    padding: 8px 20px; border-radius: 50px;
  }
  .nav-links a.btn-nav:hover { background: #0f3d22; }

  /* MAIN */
  main { padding-top: 64px; min-height: calc(100vh - 120px); }

  /* ALERTS */
  .alert { padding: 14px 20px; border-radius: var(--radius-sm); margin-bottom: 1.2rem; font-size: 0.9rem; }
  .alert-success { background: var(--emerald-light); color: var(--emerald); border-left: 4px solid var(--emerald); }
  .alert-error   { background: #FEECEC; color: #C53030; border-left: 4px solid #E53E3E; }

  /* SECTION COMMONS */
  .section-tag {
    display: inline-block; background: var(--saffron-light); color: var(--saffron);
    font-size: 0.75rem; font-weight: 700; letter-spacing: 0.08em;
    text-transform: uppercase; padding: 4px 12px; border-radius: 50px; margin-bottom: 1rem;
  }
  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 700;
    color: var(--charcoal); line-height: 1.2; margin-bottom: 0.8rem;
  }
  .section-sub { color: var(--muted); font-size: 1rem; line-height: 1.7; }
  .section-header { text-align: center; margin-bottom: 3rem; }

  /* BUTTONS */
  .btn { display: inline-block; padding: 12px 28px; border-radius: 50px; font-size: 0.95rem; font-weight: 700; text-decoration: none; border: none; cursor: pointer; transition: all 0.2s; font-family: 'Lato', sans-serif; }
  .btn-emerald { background: var(--emerald); color: #fff; }
  .btn-emerald:hover { background: #0f3d22; }
  .btn-gold { background: var(--saffron); color: #fff; }
  .btn-gold:hover { background: #d4900d; }
  .btn-outline { background: transparent; border: 2px solid var(--emerald); color: var(--emerald); }
  .btn-sm { padding: 7px 18px; font-size: 0.82rem; }

  /* FOOTER */
  footer {
    background: #0F2E1A; color: rgba(255,255,255,0.6);
    padding: 3rem 5% 2rem;
  }
  .footer-top {
    display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem;
    padding-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.08);
    margin-bottom: 2rem;
  }
  .footer-brand { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: #fff; margin-bottom: 0.7rem; }
  .footer-text { font-size: 0.87rem; line-height: 1.7; }
  .footer-col h4 { color: var(--saffron); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700; margin-bottom: 1rem; }
  .footer-col a { display: block; color: rgba(255,255,255,0.55); text-decoration: none; font-size: 0.87rem; margin-bottom: 0.5rem; transition: color 0.2s; }
  .footer-col a:hover { color: var(--saffron); }
  .footer-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
  .footer-bottom p { font-size: 0.8rem; }

  @media (max-width: 768px) {
    .nav-links { display: none; }
    .footer-top { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 480px) {
    .footer-top { grid-template-columns: 1fr; }
  }
</style>
@stack('styles')
</head>
<body>

<nav class="topnav">
  <a href="{{ route('home') }}" class="nav-logo">🇵🇰 Pakistani Baba Biryani</a>
  <ul class="nav-links">
    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
    <li><a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a></li>
    <li><a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">Menu</a></li>
    <li><a href="{{ route('ulasan') }}" class="{{ request()->routeIs('ulasan') ? 'active' : '' }}">Ulasan</a></li>
    <li><a href="{{ route('order.create') }}" class="btn-nav">🛒 Pesan Sekarang</a></li>
  </ul>
</nav>

<main>
  @if(session('success'))
    <div style="padding: 0 5%; margin-top: 1rem;">
      <div class="alert alert-success">✅ {{ session('success') }}</div>
    </div>
  @endif
  @if($errors->any())
    <div style="padding: 0 5%; margin-top: 1rem;">
      <div class="alert alert-error">
        ⚠️ {{ $errors->first() }}
      </div>
    </div>
  @endif

  @yield('content')
</main>

<footer>
  <div class="footer-top">
    <div>
      <div class="footer-brand">🇵🇰 Pakistani Baba Biryani</div>
      <p class="footer-text">Biryani Pakistan autentik, dibuat dengan cinta dan rempah pilihan. Buka setiap hari pukul 12.00 di Springhill, Palembang Utara.</p>
    </div>
    <div class="footer-col">
      <h4>Menu</h4>
      <a href="{{ route('menu.index') }}?kategori=biryani">Biryani Ayam</a>
      <a href="{{ route('menu.index') }}?kategori=biryani">Biryani Daging</a>
      <a href="{{ route('menu.index') }}?kategori=biryani">Biryani Nampan</a>
    </div>
    <div class="footer-col">
      <h4>Info</h4>
      <a href="{{ route('tentang') }}">Tentang Biryani</a>
      <a href="{{ route('ulasan') }}">Ulasan Pelanggan</a>
      <a href="{{ route('order.create') }}">Cara Pesan</a>
    </div>
    <div class="footer-col">
      <h4>Kontak</h4>
      <a href="https://www.tiktok.com/@fera.moiz.mughal" target="_blank">TikTok @fera.moiz.mughal</a>
      <a href="https://www.instagram.com/pakistani.bababiryani" target="_blank">Instagram @pakistani.bababiryani</a>
      <a href="https://wa.me/6282199988214" target="_blank">WhatsApp: 0821-9998-8214</a>
      <a href="#">Springhill, Palembang</a>
      <a href="#">Buka: Setiap Hari 12.00</a>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© {{ date('Y') }} Pakistani Baba Biryani. Semua hak dilindungi.</p>
    <p>Dibuat dengan ❤️ untuk pecinta biryani Indonesia</p>
  </div>
</footer>

@stack('scripts')
</body>
</html>
