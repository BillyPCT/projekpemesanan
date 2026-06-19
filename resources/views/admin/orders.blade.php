@extends('layouts.app')
@section('title', 'Semua Pesanan — Admin')

@push('styles')
<style>
  .admin-wrap { padding: 40px 5% 80px; }
  .filter-bar { display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; margin-bottom: 1.5rem; }
  .filter-bar form { display: flex; gap: 0.8rem; align-items: center; flex-wrap: wrap; }
  .filter-bar input[type=text], .filter-bar select { padding: 8px 14px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-size: 0.9rem; font-family:'Lato',sans-serif; background: var(--smoke); }
  .orders-table { background: #fff; border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; min-width: 700px; }
  th { background: var(--smoke); padding: 12px 16px; text-align: left; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); font-weight: 700; }
  td { padding: 12px 16px; border-top: 1px solid var(--border); font-size: 0.88rem; vertical-align: middle; }
  tr:hover td { background: var(--smoke); }
  .status-badge { display: inline-block; padding: 3px 10px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; white-space: nowrap; }
  .s-pending { background: #FFF3D6; color: #B7791F; }
  .s-confirmed { background: var(--emerald-light); color: var(--emerald); }
  .s-ready { background: #E9F5E1; color: #276749; }
  .s-completed { background: #EDF7EE; color: #276749; }
  .s-cancelled { background: #FEECEC; color: #C53030; }
  .pagination { margin-top: 1.5rem; display: flex; gap: 0.5rem; justify-content: center; }
  .pagination a, .pagination span { padding: 7px 14px; border-radius: var(--radius-sm); font-size: 0.85rem; font-weight: 600; text-decoration: none; background: #fff; border: 1px solid var(--border); color: var(--charcoal); }
  .pagination span.active { background: var(--emerald); color: #fff; border-color: var(--emerald); }
</style>
@endpush

@section('content')
<div class="admin-wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
    <div>
      <div class="section-tag">Admin</div>
      <h1 class="section-title" style="font-size:1.8rem;">Semua Pesanan</h1>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">← Dashboard</a>
  </div>

  <div class="filter-bar">
    <form method="GET">
      <input type="text" name="search" placeholder="Cari nama / kode / HP..." value="{{ $search }}">
      <select name="status">
        <option value="">Semua Status</option>
        @foreach(['pending','confirmed','ready','completed','cancelled'] as $s)
        <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-emerald btn-sm">Cari</button>
      <a href="{{ route('admin.orders') }}" class="btn btn-outline btn-sm">Reset</a>
    </form>
  </div>

  <div class="orders-table">
    <table>
      <thead>
        <tr>
          <th>Kode</th><th>Nama</th><th>WhatsApp</th><th>Tanggal</th><th>Metode</th><th>Total</th><th>Status</th><th>Update Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
        <tr>
          <td><strong style="color:var(--emerald);">{{ $order->order_code }}</strong></td>
          <td>{{ $order->customer_name }}</td>
          <td>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank" style="color:var(--emerald);">{{ $order->customer_phone }}</a>
          </td>
          <td>{{ $order->pickup_date->format('d/m/Y') }}</td>
          <td>{{ $order->method === 'pickup' ? '🏠 Pick-up' : '🛵 Antar' }}</td>
          <td><strong>{{ $order->total_formatted }}</strong></td>
          <td><span class="status-badge s-{{ $order->status }}">{{ $order->status_label }}</span></td>
          <td>
            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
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
        <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--muted);">Tidak ada pesanan ditemukan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pagination">
    {{ $orders->appends(request()->query())->links() }}
  </div>
</div>
@endsection
