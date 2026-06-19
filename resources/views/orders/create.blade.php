@extends('layouts.app')
@section('title', 'Pesan Sekarang — Pakistani Baba Biryani')

@push('styles')
<style>
  .order-wrap { padding: 50px 5% 80px; max-width: 860px; margin: 0 auto; }
  .order-box { background: #fff; border-radius: var(--radius); padding: 2.5rem 3rem; border: 1px solid var(--border); }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; margin-bottom: 1.2rem; }
  .form-group { display: flex; flex-direction: column; gap: 6px; }
  .form-group.full { grid-column: 1/-1; }
  label { font-size: 0.85rem; font-weight: 700; color: var(--charcoal); }
  input, select, textarea {
    border: 1.5px solid var(--border); border-radius: var(--radius-sm);
    padding: 10px 14px; font-size: 0.95rem; font-family: 'Lato', sans-serif;
    background: var(--smoke); color: var(--charcoal); outline: none; transition: border-color 0.2s;
  }
  input:focus, select:focus, textarea:focus { border-color: var(--emerald); background: #fff; }
  textarea { min-height: 90px; resize: vertical; }
  .menu-order-list { display: flex; flex-direction: column; gap: 0.8rem; margin-bottom: 1.5rem; }
  .menu-row {
    display: flex; flex-direction: column;
    border: 1.5px solid var(--border); border-radius: var(--radius-sm);
    background: var(--smoke); overflow: hidden; transition: border-color 0.2s;
  }
  .menu-row.selected { border-color: var(--emerald); background: var(--emerald-light); }
  .menu-row-top { display: flex; align-items: center; gap: 12px; padding: 12px 16px; cursor: pointer; }
  .menu-row-top input[type=checkbox] { width: 18px; height: 18px; accent-color: var(--emerald); flex-shrink: 0; cursor: pointer; }
  .menu-img { width: 46px; height: 46px; border-radius: 8px; object-fit: cover; flex-shrink: 0; background: #eee; }
  .menu-info { flex: 1; }
  .menu-name { font-size: 0.9rem; font-weight: 700; }
  .menu-price { font-size: 0.82rem; color: var(--emerald); font-weight: 700; }
  .qty-area { display: none; align-items: center; justify-content: space-between; padding: 8px 16px 12px; border-top: 1px solid rgba(0,0,0,0.06); }
  .menu-row.selected .qty-area { display: flex; }
  .qty-ctrl { display: flex; align-items: center; gap: 10px; }
  .qty-btn { width: 30px; height: 30px; border-radius: 50%; border: 2px solid var(--emerald); background: #fff; color: var(--emerald); font-size: 1.1rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s; line-height: 1; }
  .qty-btn:hover { background: var(--emerald); color: #fff; }
  .qty-num { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; min-width: 24px; text-align: center; }
  .order-total { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.4rem; background: var(--smoke); border-radius: var(--radius-sm); margin: 1.5rem 0; border: 1.5px solid var(--border); }
  .order-total span { font-weight: 700; color: var(--muted); }
  .order-total strong { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--emerald); }
  .submit-btn { width: 100%; background: var(--emerald); color: #fff; border: none; padding: 15px; border-radius: 50px; font-size: 1rem; font-weight: 700; cursor: pointer; font-family: 'Lato', sans-serif; transition: all 0.2s; }
  .submit-btn:hover { background: #0f3d22; }
  @media (max-width: 640px) { .form-row { grid-template-columns: 1fr; } .order-box { padding: 1.5rem; } }
</style>
@endpush

@section('content')
<div class="order-wrap">
  <div class="section-header" style="text-align:left; margin-bottom:2rem;">
    <div class="section-tag">Pesan Sekarang</div>
    <h2 class="section-title">Form Pemesanan</h2>
    <p class="section-sub">Isi formulir dan tim kami konfirmasi via WhatsApp dalam 5 menit. Buka setiap hari pukul 12.00!</p>
  </div>

  <div class="order-box">
    <form method="POST" action="{{ route('order.store') }}" id="orderForm">
      @csrf

      <div class="form-row">
        <div class="form-group">
          <label for="customer_name">Nama Lengkap *</label>
          <input type="text" id="customer_name" name="customer_name" placeholder="Nama Anda" value="{{ old('customer_name') }}" required>
        </div>
        <div class="form-group">
          <label for="customer_phone">No. WhatsApp *</label>
          <input type="tel" id="customer_phone" name="customer_phone" placeholder="08xx-xxxx-xxxx" value="{{ old('customer_phone') }}" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="pickup_date">Tanggal Pengambilan *</label>
          <input type="date" id="pickup_date" name="pickup_date" min="{{ date('Y-m-d') }}" value="{{ old('pickup_date', date('Y-m-d')) }}" required>
        </div>
        <div class="form-group">
          <label for="method">Metode *</label>
          <select id="method" name="method" required>
            <option value="">Pilih metode...</option>
            <option value="pickup" {{ old('method') === 'pickup' ? 'selected' : '' }}>Ambil Sendiri (Pick-up) — Springhill Palembang</option>
            <option value="delivery" {{ old('method') === 'delivery' ? 'selected' : '' }}>Pesan Antar (Grab/GoFood)</option>
          </select>
        </div>
      </div>

      <div class="form-group full" style="margin-bottom:1rem;">
        <label>Pilih Menu *</label>
      </div>

      <div class="menu-order-list">
        @foreach($menus as $i => $menu)
        @php $idx = $i + 1; @endphp
        <div class="menu-row" id="row-{{ $idx }}" data-idx="{{ $idx }}" data-price="{{ $menu->price }}">
          <div class="menu-row-top" onclick="toggleRow({{ $idx }}, {{ $menu->price }})">
            <input type="checkbox" id="chk-{{ $idx }}" name="check_{{ $idx }}" onchange="calcTotal()">
            @if($menu->image_url)
            <img class="menu-img" src="{{ $menu->image_url }}" alt="{{ $menu->name }}">
            @endif
            <div class="menu-info">
              <div class="menu-name">{{ $menu->name }}</div>
              <div class="menu-price">{{ $menu->price_formatted }} / {{ str_contains($menu->name, 'Nampan') ? 'nampan' : 'porsi' }}</div>
            </div>
          </div>
          <div class="qty-area">
            <span style="font-size:0.8rem;color:var(--muted);font-weight:600;">Jumlah:</span>
            <div class="qty-ctrl">
              <button type="button" class="qty-btn" onclick="changeQty({{ $idx }}, -1, {{ $menu->price }})">−</button>
              <span class="qty-num" id="qty-{{ $idx }}">1</span>
              <button type="button" class="qty-btn" onclick="changeQty({{ $idx }}, 1, {{ $menu->price }})">+</button>
            </div>
            <span style="font-size:0.82rem;color:var(--muted);" id="sub-{{ $idx }}">{{ $menu->price_formatted }}</span>
          </div>
          <!-- Hidden inputs for form submission -->
          <input type="hidden" name="items[{{ $i }}][id]" value="{{ $menu->id }}" id="item-id-{{ $idx }}">
          <input type="hidden" name="items[{{ $i }}][qty]" value="1" id="item-qty-{{ $idx }}">
          <input type="hidden" name="items[{{ $i }}][active]" value="0" id="item-active-{{ $idx }}">
        </div>
        @endforeach
      </div>

      <div class="form-group full" style="margin-bottom:1rem;">
        <label for="notes">Catatan Khusus</label>
        <textarea id="notes" name="notes" placeholder="Contoh: tanpa pedas, extra raita, dll...">{{ old('notes') }}</textarea>
      </div>

      <div class="order-total">
        <span>Total Estimasi:</span>
        <strong id="totalDisplay">Rp 0</strong>
      </div>

      <button type="submit" class="submit-btn" onclick="return prepareSubmit()">🍛 Buat Pesanan & Konfirmasi via WhatsApp</button>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const qtyMap = {};
  const priceMap = {};

  // Init qty map dari semua row
  document.querySelectorAll('.menu-row').forEach(row => {
    const idx = row.dataset.idx;
    qtyMap[idx] = 1;
    priceMap[idx] = parseFloat(row.dataset.price);
  });

  function toggleRow(idx, price) {
    const chk = document.getElementById('chk-' + idx);
    const row = document.getElementById('row-' + idx);
    chk.checked = !chk.checked;
    row.classList.toggle('selected', chk.checked);
    document.getElementById('item-active-' + idx).value = chk.checked ? 1 : 0;
    calcTotal();
  }

  function changeQty(idx, delta, price) {
    let q = (qtyMap[idx] || 1) + delta;
    if (q < 1) q = 1; if (q > 99) q = 99;
    qtyMap[idx] = q;
    document.getElementById('qty-' + idx).textContent = q;
    document.getElementById('item-qty-' + idx).value = q;
    document.getElementById('sub-' + idx).textContent = 'Rp ' + (price * q).toLocaleString('id-ID');
    calcTotal();
  }

  function calcTotal() {
    let total = 0;
    document.querySelectorAll('.menu-row').forEach(row => {
      const idx = row.dataset.idx;
      const chk = document.getElementById('chk-' + idx);
      if (chk && chk.checked) {
        total += priceMap[idx] * (qtyMap[idx] || 1);
      }
    });
    document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
  }

  function prepareSubmit() {
    const checked = document.querySelectorAll('.menu-row input[type=checkbox]:checked');
    if (checked.length === 0) {
      alert('⚠️ Pilih minimal 1 menu!');
      return false;
    }
    // Disable unchecked items so they don't get sent
    document.querySelectorAll('.menu-row').forEach(row => {
      const idx = row.dataset.idx;
      const chk = document.getElementById('chk-' + idx);
      if (!chk.checked) {
        document.getElementById('item-id-' + idx).disabled = true;
        document.getElementById('item-qty-' + idx).disabled = true;
        document.getElementById('item-active-' + idx).disabled = true;
      }
    });
    return true;
  }

  // Auto select menu from URL param
  const urlParams = new URLSearchParams(window.location.search);
  const menuId = urlParams.get('menu');
  if (menuId) {
    document.querySelectorAll('.menu-row').forEach(row => {
      const hiddenId = row.querySelector('input[name^="items"][name$="[id]"]');
      if (hiddenId && hiddenId.value == menuId) {
        const idx = row.dataset.idx;
        const chk = document.getElementById('chk-' + idx);
        chk.checked = true;
        row.classList.add('selected');
        document.getElementById('item-active-' + idx).value = 1;
        calcTotal();
      }
    });
  }
</script>
@endpush
