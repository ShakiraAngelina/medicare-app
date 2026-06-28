@extends('layouts.app')
@section('title','Gizi')
@section('page_title', 'Nutrisi & Hidrasi 🥗')

@section('content')
<div class="mobile-topbar">
  <button class="hamburger" onclick="toggleSidebar()"><span></span><span></span><span></span></button>
  <div class="mobile-logo"><span class="logo-mark-sm">✦</span><span class="mobile-logo-text">medi<span>care</span></span></div>
  <div style="display:flex;gap:4px;align-items:center">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow sm" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="topbar">
  <span class="topbar-title">Nutrisi & Hidrasi 🥗</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>🥗 Nutrisi & Hidrasi</h1><p>Pantau asupan gizi dan air minummu</p></div>

  <div class="glass-card mb-16" style="background:linear-gradient(135deg,var(--pastel-green),#fff)">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
      <span style="font-size:14px;font-weight:700;color:var(--teal)">🔥 Kalori Hari Ini</span>
      <span class="badge-pill green">1.420 / 1.800 kkal</span>
    </div>
    <div class="prog-track mb-6"><div class="prog-fill" style="width:79%"></div></div>
    <p style="font-size:12px;color:var(--muted)">Sisa 380 kkal</p>
  </div>

  <div class="gc-title mb-12">Makronutrien Hari Ini</div>
  <div class="macro-row mb-20">
    <div class="macro-item"><div class="macro-num" style="color:var(--blue)">148g</div><div class="macro-lbl">Karbohidrat</div><div class="macro-sub">Target 200g</div><div class="macro-bar"><div style="width:74%;background:var(--blue)"></div></div></div>
    <div class="macro-item"><div class="macro-num" style="color:var(--green)">72g</div><div class="macro-lbl">Protein</div><div class="macro-sub">Target 80g</div><div class="macro-bar"><div style="width:90%;background:var(--green)"></div></div></div>
    <div class="macro-item"><div class="macro-num" style="color:var(--amber)">41g</div><div class="macro-lbl">Lemak</div><div class="macro-sub">Target 60g</div><div class="macro-bar"><div style="width:68%;background:var(--amber)"></div></div></div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">Nutrisi Penting</div>
    <div class="nutrisi-item"><span>🩸</span><div class="ni-info"><span>Zat Besi</span><span style="color:var(--amber)">10/18mg</span></div><div class="ni-bar"><div style="width:56%;background:var(--amber)"></div></div></div>
    <div class="nutrisi-item"><span>🦴</span><div class="ni-info"><span>Kalsium</span><span style="color:var(--green)">820/1000mg</span></div><div class="ni-bar"><div style="width:82%;background:var(--green)"></div></div></div>
    <div class="nutrisi-item"><span>☀️</span><div class="ni-info"><span>Vitamin D</span><span style="color:var(--blue)">600/800 IU</span></div><div class="ni-bar"><div style="width:75%;background:var(--blue)"></div></div></div>
    <div class="nutrisi-item"><span>🫀</span><div class="ni-info"><span>Folat</span><span style="color:var(--purple)">320/400mcg</span></div><div class="ni-bar"><div style="width:80%;background:var(--purple)"></div></div></div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">💧 Hidrasi</div>
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:12px">
      <div class="water-big" id="water-num">5</div>
      <div><b>dari 8 gelas</b><p style="font-size:12px;color:var(--muted)">Perbanyak minum saat menstruasi ya!</p></div>
    </div>
    <div class="water-glasses" id="water-glasses"></div>
    <button class="btn-soft blue mt-12 w-full" onclick="addWater()">＋ Tambah 1 Gelas</button>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">🍽️ Rekomendasi Makanan Hari Ini</div>
    <div class="tip-inline mb-8" style="background:var(--pastel-pink)">🌸 Lagi menstruasi — prioritaskan makanan kaya zat besi!</div>
    <div class="food-rec-grid">
      <div class="food-rec-item"><div class="fri-icon">🥬</div><div><b>Bayam</b><span>Zat besi tinggi</span></div></div>
      <div class="food-rec-item"><div class="fri-icon">🫘</div><div><b>Kacang Merah</b><span>Zat besi + protein</span></div></div>
      <div class="food-rec-item"><div class="fri-icon">🍫</div><div><b>Dark Chocolate</b><span>Mood booster!</span></div></div>
      <div class="food-rec-item"><div class="fri-icon">🐟</div><div><b>Ikan Salmon</b><span>Omega-3 anti kram</span></div></div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    renderWaterGlasses();
  });
</script>
@endpush
