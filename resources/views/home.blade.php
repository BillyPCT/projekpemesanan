@extends('layouts.app')
@section('title', 'Beranda — Pakistani Baba Biryani')

@push('styles')
<style>
  .hero {
    background: linear-gradient(135deg, #0F2E1A 0%, #1B5E3B 50%, #2D7A4F 100%);
    min-height: 90vh; display: flex; align-items: center;
    padding: 80px 5% 60px; position: relative; overflow: hidden;
  }
  .hero::before {
    content: ''; position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4z'/%3E%3C/g%3E%3C/svg%3E");
  }
  .hero-content { position: relative; z-index: 1; max-width: 620px; }
  .hero-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(232,160,32,0.2); border: 1px solid rgba(232,160,32,0.4);
    color: var(--saffron); padding: 6px 14px; border-radius: 50px;
    font-size: 0.8rem; font-weight: 700; letter-spacing: 0.04em; margin-bottom: 1.5rem;
  }
  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.5rem, 6vw, 4.5rem); font-weight: 900;
    color: #fff; line-height: 1.08; margin-bottom: 1.2rem;
  }
  .hero h1 span { color: var(--saffron); }
  .hero p { color: rgba(255,255,255,0.75); font-size: 1.1rem; line-height: 1.7; margin-bottom: 2.5rem; }
  .hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
  .btn-hero-outline {
    display: inline-block; background: transparent; color: #fff;
    border: 2px solid rgba(255,255,255,0.4); padding: 12px 28px;
    border-radius: 50px; font-size: 0.95rem; font-weight: 700;
    text-decoration: none; transition: all 0.2s;
  }
  .btn-hero-outline:hover { border-color: #fff; }
  .hero-stats { display: flex; gap: 2.5rem; margin-top: 3rem; flex-wrap: wrap; }
  .stat-num { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--saffron); display: block; }
  .stat-label { font-size: 0.78rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em; }
  .hero-emoji { position: absolute; right: 5%; top: 50%; transform: translateY(-50%); font-size: clamp(8rem, 20vw, 16rem); animation: float 4s ease-in-out infinite; }
  @keyframes float { 0%,100%{transform:translateY(-50%)} 50%{transform:translateY(calc(-50% - 18px))} }

  /* FEATURED */
  .featured { padding: 80px 5%; background: #fff; }
  .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem; }
  .menu-card { background: var(--cream); border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; }
  .menu-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0,0,0,0.1); }
  .card-img { height: 180px; overflow: hidden; }
  .card-img img { width: 100%; height: 100%; object-fit: cover; }
  .card-body { padding: 1.2rem 1.4rem 1.4rem; }
  .card-body h3 { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 700; margin-bottom: 5px; }
  .card-body p { font-size: 0.83rem; color: var(--muted); line-height: 1.6; margin-bottom: 1rem; }
  .card-footer { display: flex; align-items: center; justify-content: space-between; }
  .price { font-size: 1.15rem; font-weight: 700; color: var(--emerald); font-family: 'Playfair Display', serif; }
  .price small { font-size: 0.78rem; font-weight: 400; color: var(--muted); }
  .stars-sm { color: var(--saffron); font-size: 0.78rem; }

  @media (max-width: 768px) { .hero-emoji { display: none; } }
</style>
@endpush

@section('content')
<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">🌶️ Authentic · Viral · Springhill Palembang</div>
    <h1>Nasi Biryani<br><span>Rasa Pakistan</span><br>Asli!</h1>
    <p>Merasakan kelezatan nasi biryani khas Pakistan yang autentik — dibuat dengan rempah pilihan, beras basmati premium, dan resep warisan keluarga dari Karachi.</p>
    <div class="hero-btns">
      <a href="{{ route('menu.index') }}" class="btn btn-gold">Lihat Menu</a>
      <a href="{{ route('tentang') }}" class="btn-hero-outline">Pelajari Lebih</a>
    </div>
    <div class="hero-stats">
      <div><span class="stat-num">{{ number_format($avgRating, 1) }}★</span><span class="stat-label">Rating Rata-rata</span></div>
      <div><span class="stat-num">{{ $totalOrders > 0 ? $totalOrders . '+' : '500+' }}</span><span class="stat-label">Pembeli Puas</span></div>
      <div><span class="stat-num">Sold Out</span><span class="stat-label">Setiap Hari</span></div>
    </div>
  </div>
  <div class="hero-emoji">🍛</div>
</section>

<!-- FEATURED MENU -->
<section class="featured">
  <div class="section-header">
    <div class="section-tag">Menu Unggulan</div>
    <h2 class="section-title">Yang Paling Disukai</h2>
    <p class="section-sub">Pilihan terfavorit pelanggan kami setiap harinya.</p>
  </div>
  <div class="menu-grid">
    @forelse($featuredMenus as $menu)
    <div class="menu-card">
      @if($menu->image_url)
      <div class="card-img"><img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" loading="lazy"></div>
      @endif
      <div class="card-body">
        <div class="stars-sm">★★★★★ <span style="color:var(--muted);font-size:0.76rem">({{ $menu->reviews_count }} ulasan)</span></div>
        <h3>{{ $menu->name }}</h3>
        <p>{{ Str::limit($menu->description, 90) }}</p>
        <div class="card-footer">
          <div class="price">{{ $menu->price_formatted }} <small>/ porsi</small></div>
          <a href="{{ route('order.create') }}" class="btn btn-emerald btn-sm">Pesan</a>
        </div>
      </div>
    </div>
    @empty
    <p style="color:var(--muted)">Belum ada menu tersedia.</p>
    @endforelse
  </div>
  <div style="text-align:center; margin-top:2.5rem;">
    <a href="{{ route('menu.index') }}" class="btn btn-emerald">Lihat Semua Menu →</a>
  </div>
</section>
@endsection
