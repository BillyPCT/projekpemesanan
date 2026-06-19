@extends('layouts.app')
@section('title', 'Kelola Menu — Admin')

@push('styles')
<style>
  .admin-wrap { padding: 40px 5% 80px; }
  .menus-table { background: #fff; border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; overflow-x: auto; margin-bottom: 2rem; }
  table { width: 100%; border-collapse: collapse; min-width: 700px; }
  th { background: var(--smoke); padding: 12px 16px; text-align: left; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); font-weight: 700; }
  td { padding: 10px 16px; border-top: 1px solid var(--border); font-size: 0.88rem; vertical-align: middle; }
  tr:hover td { background: #f9f9f9; }
  .menu-thumb { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; }
  .badge { display: inline-block; padding: 2px 8px; border-radius: 50px; font-size: 0.72rem; font-weight: 700; }
  .badge-yes { background: var(--emerald-light); color: var(--emerald); }
  .badge-no { background: #f0f0f0; color: #999; }
  .add-form { background: #fff; border-radius: var(--radius); padding: 2rem; border: 1px solid var(--border); }
  .add-form h3 { font-family: 'Playfair Display', serif; font-size: 1.3rem; margin-bottom: 1.5rem; }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
  .form-group { display: flex; flex-direction: column; gap: 5px; }
  label { font-size: 0.82rem; font-weight: 700; color: var(--charcoal); }
  input, select { border: 1.5px solid var(--border); border-radius: var(--radius-sm); padding: 9px 12px; font-size: 0.9rem; font-family: 'Lato', sans-serif; background: var(--smoke); outline: none; }
  input:focus, select:focus { border-color: var(--emerald); background: #fff; }
  .check-row { display: flex; gap: 1.5rem; flex-wrap: wrap; margin-bottom: 1rem; }
  .check-item { display: flex; align-items: center; gap: 6px; font-size: 0.88rem; font-weight: 600; cursor: pointer; }
  .check-item input[type=checkbox] { width: 16px; height: 16px; accent-color: var(--emerald); }
  .delete-btn { background: #FEECEC; color: #C53030; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; cursor: pointer; }
  .delete-btn:hover { background: #E53E3E; color: #fff; }
  @media (max-width: 640px) { .form-row { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="admin-wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
    <div>
      <div class="section-tag">Admin</div>
      <h1 class="section-title" style="font-size:1.8rem;">Kelola Menu</h1>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">← Dashboard</a>
  </div>

  <!-- TABLE -->
  <div class="menus-table">
    <table>
      <thead>
        <tr>
          <th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Tersedia</th><th>Populer</th><th>Coming Soon</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($menus as $menu)
        <tr>
          <td>@if($menu->image_url)<img src="{{ $menu->image_url }}" class="menu-thumb" alt="{{ $menu->name }}">@else<span style="color:var(--muted);">—</span>@endif</td>
          <td><strong>{{ $menu->name }}</strong></td>
          <td>{{ ucfirst($menu->category) }}</td>
          <td>{{ $menu->price > 0 ? $menu->price_formatted : '—' }}</td>
          <td><span class="badge {{ $menu->is_available ? 'badge-yes' : 'badge-no' }}">{{ $menu->is_available ? '✅ Ya' : '❌ Tidak' }}</span></td>
          <td><span class="badge {{ $menu->is_popular ? 'badge-yes' : 'badge-no' }}">{{ $menu->is_popular ? '⭐ Ya' : '—' }}</span></td>
          <td><span class="badge {{ $menu->coming_soon ? 'badge-no' : 'badge-yes' }}">{{ $menu->coming_soon ? '🔜 Ya' : 'Tidak' }}</span></td>
          <td>
            <form method="POST" action="{{ route('admin.menus.destroy', $menu->id) }}" onsubmit="return confirm('Hapus menu ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="delete-btn">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--muted);">Belum ada menu.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- ADD FORM -->
  <div class="add-form">
    <h3>➕ Tambah Menu Baru</h3>
    <form method="POST" action="{{ route('admin.menus.store') }}">
      @csrf
      <div class="form-row">
        <div class="form-group"><label>Nama Menu *</label><input type="text" name="name" placeholder="Nama menu" required></div>
        <div class="form-group"><label>Harga (Rp) *</label><input type="number" name="price" placeholder="30000" min="0" required></div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Kategori *</label>
          <select name="category" required>
            <option value="biryani">Biryani</option>
            <option value="minuman">Minuman</option>
            <option value="pelengkap">Pelengkap</option>
          </select>
        </div>
        <div class="form-group">
          <label>Level Pedas</label>
          <select name="spicy_level">
            <option value="">Tidak Pedas</option>
            <option value="pedas">🌶️ Pedas</option>
            <option value="extra_pedas">🌶️🌶️ Extra Pedas</option>
          </select>
        </div>
      </div>
      <div class="form-group" style="margin-bottom:1rem;">
        <label>URL Gambar</label>
        <input type="url" name="image_url" placeholder="https://images.unsplash.com/...">
      </div>
      <div class="form-group" style="margin-bottom:1rem;">
        <label>Deskripsi</label>
        <input type="text" name="description" placeholder="Deskripsi singkat menu">
      </div>
      <div class="check-row">
        <label class="check-item"><input type="checkbox" name="is_available" value="1" checked> Tersedia</label>
        <label class="check-item"><input type="checkbox" name="is_popular" value="1"> Populer ⭐</label>
        <label class="check-item"><input type="checkbox" name="is_spicy" value="1"> Pedas 🌶️</label>
        <label class="check-item"><input type="checkbox" name="coming_soon" value="1"> Coming Soon 🔜</label>
      </div>
      <button type="submit" class="btn btn-emerald" style="margin-top:0.5rem;">Simpan Menu</button>
    </form>
  </div>
</div>
@endsection
