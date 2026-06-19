@extends('layouts.app')
@section('title', 'Ulasan Pelanggan — Pakistani Baba Biryani')

@push('styles')
<style>
  .ulasan-wrap { background: var(--emerald); padding: 60px 5% 80px; }
  .ulasan-wrap .section-tag { background: rgba(232,160,32,0.2); color: var(--saffron); }
  .ulasan-wrap .section-title { color: #fff; }
  .ulasan-wrap .section-sub { color: rgba(255,255,255,0.65); }
  .review-summary { display: grid; grid-template-columns: 200px 1fr; gap: 3rem; align-items: center; margin-bottom: 3rem; }
  .big-score { text-align: center; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: var(--radius); padding: 2rem; }
  .big-score .num { font-family: 'Playfair Display', serif; font-size: 5rem; font-weight: 900; color: var(--saffron); line-height: 1; }
  .big-score .big-stars { color: var(--saffron); font-size: 1.4rem; }
  .big-score p { color: rgba(255,255,255,0.5); font-size: 0.82rem; margin-top: 6px; }
  .rating-bars { display: flex; flex-direction: column; gap: 10px; }
  .rating-row { display: flex; align-items: center; gap: 12px; }
  .rating-label { color: rgba(255,255,255,0.65); font-size: 0.85rem; min-width: 40px; }
  .bar-bg { flex: 1; height: 8px; background: rgba(255,255,255,0.1); border-radius: 50px; overflow: hidden; }
  .bar-fill { height: 100%; background: var(--saffron); border-radius: 50px; }
  .rating-pct { color: rgba(255,255,255,0.5); font-size: 0.8rem; min-width: 35px; text-align: right; }
  .reviews-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; }
  .review-card { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: var(--radius); padding: 1.6rem; }
  .review-header { display: flex; align-items: center; gap: 12px; margin-bottom: 1rem; }
  .avatar { width: 46px; height: 46px; border-radius: 50%; background: var(--saffron); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; flex-shrink: 0; font-family: 'Playfair Display', serif; }
  .reviewer-name { color: #fff; font-weight: 700; font-size: 0.95rem; }
  .reviewer-date { color: rgba(255,255,255,0.45); font-size: 0.8rem; }
  .review-stars { color: var(--saffron); font-size: 1rem; margin-bottom: 0.8rem; }
  .review-text { color: rgba(255,255,255,0.75); font-size: 0.9rem; line-height: 1.7; }
  .review-tag { display: inline-block; margin-top: 0.8rem; background: rgba(232,160,32,0.15); color: var(--saffron); font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 50px; }
  @media (max-width: 640px) { .review-summary { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="ulasan-wrap">
  <div class="section-header">
    <div class="section-tag">Ulasan Pelanggan</div>
    <h2 class="section-title">Apa Kata Mereka?</h2>
    <p class="section-sub">Pelanggan setia dari Springhill, Palembang, dan seluruh Indonesia telah membuktikannya.</p>
  </div>

  <div class="review-summary">
    <div class="big-score">
      <div class="num">{{ number_format($avg, 1) }}</div>
      <div class="big-stars">★★★★★</div>
      <p>dari {{ $total }} ulasan</p>
    </div>
    <div class="rating-bars">
      @for($i = 5; $i >= 1; $i--)
      <div class="rating-row">
        <span class="rating-label">{{ $i }} ★</span>
        <div class="bar-bg"><div class="bar-fill" style="width:{{ $distribution[$i] ?? 0 }}%"></div></div>
        <span class="rating-pct">{{ $distribution[$i] ?? 0 }}%</span>
      </div>
      @endfor
    </div>
  </div>

  <div class="reviews-grid">
    @forelse($reviews as $review)
    <div class="review-card">
      <div class="review-header">
        <div class="avatar">{{ strtoupper(substr($review->reviewer_name, 0, 1)) }}</div>
        <div>
          <div class="reviewer-name">{{ $review->reviewer_name }}</div>
          <div class="reviewer-date">
            {{ $review->created_at->diffForHumans() }}
            @if($review->location) · {{ $review->location }} @endif
          </div>
        </div>
      </div>
      <div class="review-stars">{{ $review->stars }}</div>
      <p class="review-text">{{ $review->review_text }}</p>
      @if($review->menu_tag)
      <span class="review-tag">{{ $review->menu_tag }}</span>
      @endif
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;color:rgba(255,255,255,0.5);padding:3rem;">
      <p>Belum ada ulasan.</p>
    </div>
    @endforelse
  </div>
</div>
@endsection
