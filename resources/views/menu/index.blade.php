@extends('layouts.app')
@section('title', 'Menu — Pakistani Baba Biryani')

@push('styles')
<style>
  .menu-wrap { padding: 50px 5% 80px; }
  .filters { display: flex; gap: 0.7rem; flex-wrap: wrap; margin-bottom: 2.5rem; justify-content: center; }
  .filter-btn {
    padding: 8px 22px; border-radius: 50px; border: 1.5px solid var(--border);
    background: transparent; color: var(--muted); font-size: 0.85rem; font-weight: 600;
    cursor: pointer; text-decoration: none; transition: all 0.2s; display: inline-block;
  }
  .filter-btn.active, .filter-btn:hover { background: var(--emerald); color: #fff; border-color: var(--emerald); }
  .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
  .menu-card { background: #fff; border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; position: relative; }
  .menu-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0,0,0,0.1); }
  .menu-card.coming-soon { opacity: 0.72; }
  .card-img { height: 185px; overflow: hidden; position: relative; }
  .card-img img { width: 100%; height: 100%; object-fit: cover; }
  .badge-popular { position: absolute; top: 12px; left: 12px; background: var(--saffron); color: #fff; font-size: 0.7rem; font-weight: 700; padding: 3px 10px; border-radius: 50px; }
  .badge-spicy { position: absolute; top: 12px; right: 12px; background: #E53E3E; color: #fff; font-size: 0.7rem; font-weight: 700; padding: 3px 10px; border-radius: 50px; }
  .badge-soon { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
  .badge-soon span { background: rgba(27,94,59,0.92); color: #fff; font-weight: 800; font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase; padding: 6px 16px; border-radius: 50px; border: 2px solid rgba(255,255,255,0.3); }
  .card-body { padding: 1.2rem 1.4rem 1.4rem; }
  .card-body h3 { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; margin-bottom: 5px; }
  .card-body p { font-size: 0.84rem; color: var(--muted); line-height: 1.6; margin-bottom: 1rem; }
  .card-footer { display: flex; align-items: center; justify-content: space-between; }
  .price { font-size: 1.2rem; font-weight: 700; color: var(--emerald); font-family: 'Playfair Display', serif; }
  .stars-row { color: var(--saffron); font-size: 0.8rem; margin-bottom: 5px; }
</style>
@endpush

@section('content')
<div class="menu-wrap">
  <div class="section-header">
    <div class="section-tag">Menu Kami</div>
    <h2 class="section-title">Pilihan Biryani &amp; Pelengkap</h2>
    <p class="section-sub">Semua dibuat fresh setiap hari mulai pukul 12.00 — tanpa pengawet, hanya bahan pilihan.</p>
  </div>

  <div class="filters">
    <a href="{{ route('menu.index') }}" class="filter-btn {{ $cat === 'all' ? 'active' : '' }}">Semua</a>
    <a href="{{ route('menu.index') }}?kategori=biryani" class="filter-btn {{ $cat === 'biryani' ? 'active' : '' }}">Biryani</a>
    <a href="{{ route('menu.index') }}?kategori=minuman" class="filter-btn {{ $cat === 'minuman' ? 'active' : '' }}">Minuman</a>
    <a href="{{ route('menu.index') }}?kategori=pelengkap" class="filter-btn {{ $cat === 'pelengkap' ? 'active' : '' }}">Pelengkap</a>
  </div>

  <div class="menu-grid">
    @forelse($menus as $menu)
    <div class="menu-card {{ $menu->coming_soon ? 'coming-soon' : '' }}">
      @if($menu->image_url)
      <div class="card-img">
        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" loading="lazy">
        @if($menu->is_popular && !$menu->coming_soon)<span class="badge-popular">⭐ Favorit</span>@endif
        @if($menu->is_spicy && !$menu->coming_soon)<span class="badge-spicy">{{ $menu->spicy_badge }}</span>@endif
        @if($menu->coming_soon)<div class="badge-soon"><span>🔜 Coming Soon</span></div>@endif
      </div>
      @endif
      <div class="card-body">
        <div class="stars-row">
          @if($menu->coming_soon)
          ☆☆☆☆☆ <span style="color:var(--muted);font-size:0.76rem">(segera hadir)</span>
          @else
          ★★★★★ <span style="color:var(--muted);font-size:0.76rem">({{ $menu->reviews_count }} ulasan)</span>
          @endif
        </div>
        <h3>{{ $menu->name }}</h3>
        <p>{{ $menu->description }}</p>
        <div class="card-footer">
          @if($menu->coming_soon)
          <div class="price" style="color:var(--muted)">— <small>Segera hadir</small></div>
          @else
          <div class="price">{{ $menu->price_formatted }} <small style="font-size:0.78rem;font-weight:400;color:var(--muted);">/ porsi</small></div>
          <a href="{{ route('order.create') }}?menu={{ $menu->id }}" class="btn btn-emerald btn-sm">+ Pesan</a>
          @endif
        </div>
      </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:3rem;color:var(--muted);">
      <p style="font-size:3rem;margin-bottom:1rem;">🍽️</p>
      <p>Belum ada menu di kategori ini.</p>
    </div>
    @endforelse
  </div>
</div>
@endsection
