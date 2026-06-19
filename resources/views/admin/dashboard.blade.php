@extends('layouts.app')
@section('title', 'Admin Dashboard — Pakistani Baba Biryani')

@push('styles')
<style>
  .admin-wrap { padding: 40px 5% 80px; }
  .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
  .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1.2rem; margin-bottom: 2.5rem; }
  .stat-card { background: #fff; border-radius: var(--radius-sm); padding: 1.4rem; border: 1px solid var(--border); }
  .stat-card .num { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--emerald); }
  .stat-card .lbl { font-size: 0.8rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; font-weight: 600; margin-top: 4px; }
  .stat-card.gold .num { color: var(--saffron); }
  .orders-table { background: #fff; border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; }
  table { width: 100%; border-collapse: collapse; }
  th { background: var(--smoke); padding: 12px 16px; text-align: left; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); font-weight: 700; }
  td { padding: 12px 16px; border-top: 1px solid var(--border); font-size: 0.88rem; }
  tr:hover td { background: var(--smoke); }
  .status-badge { display: inline-block; padding: 3px 10px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; }
  .s-pending { background: #FFF3D6; color: #B7791F; }
  .s-confirmed { background: var(--emerald-light); color: var(--emerald); }
  .s-ready { background: #E9F5E1; color: #276749; }
  .s-completed { background: #EDF7EE; color: #276749; }
  .s-cancelled { background: #FEECEC; color: #C53030; }
  .nav-tabs { display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 2px solid var(--border); padding-bottom: 0; }
  .nav-tab { padding: 10px 20px; text-decoration: none; font-weight: 700; font-size: 0.9rem; color: var(--muted); border-bottom: 3px solid transparent; margin-bottom: -2px; }
  .nav-tab.active { color: var(--emerald); border-bottom-color: var(--emerald); }
  .section-divider { font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 700; margin: 2rem 0 1rem; color: var(--charcoal); }
</style>
@endpush

@section('content')
<div class="admin-wrap">
  <div class="admin-header">
    <div>
      <div class="section-tag">Admin Panel</div>
      <h1 class="section-title" style="font-size:1.8rem;">Dashboard 🇵🇰</h1>
    </div>
    <div style="display:flex;gap:0.8rem;">
      <a href="{{ route('admin.menus') }}" class="btn btn-outline btn-sm">🍛 Kelola Menu</a>
      <a href="{{ route('admin.orders') }}" class="btn btn-emerald btn-sm">📋 Semua Pesanan</a>
    </div>
  </div>

  <div class="stats-grid">
    <div class="stat-card gold">
      <div class="num">{{ $stats['today_orders'] }}</div>
      <div class="lbl">Pesanan Hari Ini</div>
    </div>
    <div class="stat-card">
      <div class="num">{{ $stats['pending'] }}</div>
      <div class="lbl">⏳ Menunggu</div>
    </div>
    <div class="stat-card">
      <div class="num">{{ $stats['confirmed'] }}</div>
      <div class="lbl">✅ Dikonfirmasi</div>
    </div>
    <div class="stat-card">
      <div class="num">{{ $stats['total_orders'] }}</div>
      <div class="lbl">Total Semua Pesanan</div>
    </div>
    <div class="stat-card gold">
      <div class="num">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</div>
      <div class="lbl">💰 Pendapatan Hari Ini</div>
    </div>
    <div class="stat-card">
      <div class="num">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
      <div class="lbl">💰 Total Pendapatan</div>
    </div>
  </div>

  <h2 class="section-divider">📋 Pesanan Terbaru</h2>
  <div class="orders-table">
    <table>
      <thead>
        <tr>
          <th>Kode</th><th>Nama</th><th>WhatsApp</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentOrders as $order)
        <tr>
          <td><strong>{{ $order->order_code }}</strong></td>
          <td>{{ $order->customer_name }}</td>
          <td><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank">{{ $order->customer_phone }}</a></td>
          <td>{{ $order->pickup_date->format('d/m/Y') }}</td>
          <td><strong>{{ $order->total_formatted }}</strong></td>
          <td><span class="status-badge s-{{ $order->status }}">{{ $order->status_label }}</span></td>
          <td>
            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" style="display:inline;">
              @csrf @method('PATCH')
              <select name="status" onchange="this.form.submit()" style="padding:5px 8px;font-size:0.8rem;border-radius:6px;border:1px solid var(--border);background:var(--smoke);">
                @foreach(['pending','confirmed','ready','completed','cancelled'] as $s)
                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
              </select>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--muted);">Belum ada pesanan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div style="text-align:center;margin-top:1.5rem;">
    <a href="{{ route('admin.orders') }}" class="btn btn-emerald">Lihat Semua Pesanan →</a>
  </div>
</div>
@endsection
