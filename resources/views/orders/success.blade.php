@extends('layouts.app')
@section('title', 'Pesanan Berhasil — Pakistani Baba Biryani')

@push('styles')
<style>
  .success-wrap { max-width: 640px; margin: 60px auto 80px; padding: 0 5%; text-align: center; }
  .success-icon { font-size: 5rem; margin-bottom: 1.5rem; }
  .success-card { background: #fff; border-radius: var(--radius); padding: 2.5rem; border: 1px solid var(--border); margin-bottom: 2rem; text-align: left; }
  .success-card h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--emerald); }
  .order-code { font-size: 1.2rem; font-weight: 700; color: var(--saffron); background: var(--saffron-light); padding: 8px 16px; border-radius: var(--radius-sm); display: inline-block; margin-bottom: 1.5rem; }
  .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
  .info-row:last-child { border-bottom: none; }
  .info-label { color: var(--muted); font-weight: 600; }
  .info-val { font-weight: 700; color: var(--charcoal); }
  .items-list { margin: 1.5rem 0; }
  .item-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 0.9rem; }
  .total-row { display: flex; justify-content: space-between; padding: 14px; background: var(--emerald-light); border-radius: var(--radius-sm); margin-top: 1rem; }
  .total-row span { font-weight: 700; color: var(--emerald); }
  .total-row strong { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--emerald); }
  .wa-btn { display: flex; align-items: center; justify-content: center; gap: 10px; background: #25D366; color: #fff; padding: 16px 32px; border-radius: 50px; text-decoration: none; font-weight: 700; font-size: 1rem; margin-bottom: 1rem; transition: all 0.2s; }
  .wa-btn:hover { background: #1da851; }
  .status-badge { display: inline-block; padding: 5px 14px; border-radius: 50px; font-size: 0.82rem; font-weight: 700; background: var(--saffron-light); color: var(--saffron); }
</style>
@endpush

@section('content')
<div class="success-wrap">
  <div class="success-icon">🎉</div>
  <h1 style="font-family:'Playfair Display',serif;font-size:2rem;margin-bottom:0.5rem;">Pesanan Berhasil!</h1>
  <p style="color:var(--muted);margin-bottom:2rem;">Terima kasih! Segera konfirmasi via WhatsApp agar kami siapkan biryani terbaik untuk Anda.</p>

  <div class="success-card">
    <h2>Detail Pesanan</h2>
    <div class="order-code">📋 {{ $order->order_code }}</div>

    <div class="info-row">
      <span class="info-label">Nama</span>
      <span class="info-val">{{ $order->customer_name }}</span>
    </div>
    <div class="info-row">
      <span class="info-label">No. WhatsApp</span>
      <span class="info-val">{{ $order->customer_phone }}</span>
    </div>
    <div class="info-row">
      <span class="info-label">Tanggal</span>
      <span class="info-val">{{ $order->pickup_date->format('d F Y') }}</span>
    </div>
    <div class="info-row">
      <span class="info-label">Metode</span>
      <span class="info-val">{{ $order->method === 'pickup' ? '🏠 Ambil Sendiri' : '🛵 Pesan Antar' }}</span>
    </div>
    <div class="info-row">
      <span class="info-label">Status</span>
      <span class="status-badge">⏳ Menunggu Konfirmasi</span>
    </div>

    <div class="items-list">
      <p style="font-weight:700;margin-bottom:0.5rem;font-size:0.85rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.04em;">Menu Dipesan</p>
      @foreach($order->items as $item)
      <div class="item-row">
        <span>{{ $item->menu_name }} × {{ $item->quantity }}</span>
        <span style="font-weight:700;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
      </div>
      @endforeach
      @if($order->notes)
      <p style="font-size:0.85rem;color:var(--muted);margin-top:0.8rem;">📝 Catatan: {{ $order->notes }}</p>
      @endif
    </div>

    <div class="total-row">
      <span>Total</span>
      <strong>{{ $order->total_formatted }}</strong>
    </div>
  </div>

  <a href="https://wa.me/{{ $waNumber }}?text={{ $order->whatsapp_message }}" target="_blank" class="wa-btn">
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
    Konfirmasi via WhatsApp
  </a>

  <p style="color:var(--muted);font-size:0.85rem;margin-bottom:1.5rem;">Klik tombol di atas untuk mengirimkan detail pesanan ke WhatsApp kami.</p>

  <a href="{{ route('home') }}" class="btn btn-outline">← Kembali ke Beranda</a>
</div>
@endsection
