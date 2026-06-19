@extends('layouts.app')
@section('title', 'Tentang Biryani — Pakistani Baba Biryani')

@push('styles')
<style>
  .about-wrap { padding: 60px 5% 80px; }
  .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center; }
  .about-img { background: var(--emerald-light); border-radius: var(--radius); aspect-ratio: 1; display: flex; align-items: center; justify-content: center; font-size: 10rem; }
  .about-text .section-title { text-align: left; }
  .about-text p { color: var(--muted); line-height: 1.8; margin-bottom: 1rem; font-size: 0.97rem; }
  .about-facts { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1.8rem; }
  .fact-card { background: var(--smoke); border-radius: var(--radius-sm); padding: 1rem 1.2rem; border-left: 3px solid var(--saffron); }
  .fact-card h4 { font-size: 0.82rem; color: var(--saffron); font-weight: 700; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em; }
  .fact-card p { font-size: 0.85rem; color: var(--muted); margin: 0; line-height: 1.5; }
  @media (max-width: 768px) { .about-grid { grid-template-columns: 1fr; } .about-img { aspect-ratio: auto; padding: 3rem; } }
</style>
@endpush

@section('content')
<div class="about-wrap">
  <div class="about-grid">
    <div class="about-img">🍛</div>
    <div class="about-text">
      <div class="section-tag">Apa itu Biryani?</div>
      <h2 class="section-title">Mahkota Kuliner Anak Benua Asia Selatan</h2>
      <p>Nasi Biryani adalah hidangan nasi campuran (mixed rice dish) yang lahir dari perpaduan masakan Persia dan India di bawah Kekaisaran Mughal. Kata "biryani" berasal dari bahasa Persia <em>biriyan</em> yang berarti "digoreng sebelum dimasak."</p>
      <p>Di Pakistan, biryani bukan sekadar makanan — ini adalah identitas budaya, hadir di setiap perayaan pernikahan, hari raya, dan acara keluarga. Versi Pakistan dikenal lebih kaya rempah, lebih aromatik, dan memiliki lapisan cita rasa yang kompleks dibanding versi India.</p>
      <p>Ciri khas biryani Pakistan: beras basmati panjang yang pulen, daging sapi atau ayam yang dimasak lambat (slow-cooked) dengan yogurt dan 15+ rempah khas, lalu dikukus bersama (dum pukht) hingga seluruh aroma menyatu sempurna.</p>
      <div class="about-facts">
        <div class="fact-card"><h4>Asal Usul</h4><p>Berasal dari Persia, berkembang di era Mughal (abad 16-17)</p></div>
        <div class="fact-card"><h4>Metode Masak</h4><p>Dum Pukht — dikukus dalam panci tertutup rapat untuk aroma maksimal</p></div>
        <div class="fact-card"><h4>Rempah Kunci</h4><p>Saffron, kayu manis, kapulaga, cengkeh, kunyit, dan garam masala</p></div>
        <div class="fact-card"><h4>Beras</h4><p>Basmati panjang premium — wangi, pulen, dan tidak lengket</p></div>
      </div>
    </div>
  </div>
</div>
@endsection
