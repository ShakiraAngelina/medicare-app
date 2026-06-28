@extends('layouts.app')
@section('title','Diet')
@section('page_title', 'Diet & Gerak 🔥')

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
  <span class="topbar-title">Diet & Gerak 🔥</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>🔥 Diet & Gerak</h1><p>Kalori, gerakan, dan rekomendasi olahraga harianmu</p></div>

  <div class="diet-hero-card mb-20">
    <div class="dhc-label">⚡ Target Kalori Hari Ini</div>
    <div class="dhc-kcal">1.500 <span>kkal</span></div>
    <div class="dhc-sub">Defisit 500 kkal · Estimasi turun ~0.5 kg/minggu</div>
    <div class="dhc-pill">🔥 Sisa 480 kkal hari ini</div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">Kalori Hari Ini</div>
    <div class="calorie-ring-wrap">
      <svg width="180" height="180" viewBox="0 0 180 180">
        <circle cx="90" cy="90" r="78" fill="none" stroke="var(--line)" stroke-width="14"/>
        <circle id="calorie-ring-fill" cx="90" cy="90" r="78" fill="none" stroke="url(#dietGrad)" stroke-width="14" stroke-dasharray="490" stroke-dashoffset="157" stroke-linecap="round" transform="rotate(-90 90 90)" style="transition:stroke-dashoffset .6s ease"/>
        <defs><linearGradient id="dietGrad" x1="0" y1="0" x2="1" y2="0"><stop offset="0%" stop-color="#166534"/><stop offset="100%" stop-color="#22c55e"/></linearGradient></defs>
      </svg>
      <div class="calorie-ring-center"><div class="crc-val" id="diet-kcal-consumed">1.020</div><div class="crc-lbl">dari 1.500 kkal</div></div>
    </div>
    <div class="kcal-summary-row">
      <div class="ksr-item green"><div id="diet-kcal-remaining">480</div><span>kkal tersisa</span></div>
      <div class="ksr-item blue"><div id="diet-kcal-pct">68%</div><span>sudah dimakan</span></div>
      <div class="ksr-item orange"><div>−180</div><span>kkal olahraga</span></div>
    </div>
  </div>

  <div class="gc-title mb-12">🍽️ Rencana Makan</div>
  <div class="meal-grid">
    <div class="meal-slot logged" data-kcal="350" onclick="logMeal(this)">
      <div class="ms-header"><span class="ms-type">☀️ Sarapan</span><span class="ms-kcal">350 kkal</span></div>
      <div class="ms-name">Nasi merah + telur rebus + tumis bayam</div>
      <div class="ms-macros"><span>K:45g</span><span>P:18g</span><span>L:8g</span></div>
      <button class="portion-btn" onclick="event.stopPropagation();openPortionDetail('sarapan')">⚖️ Detail Porsi</button>
    </div>
    <div class="meal-slot logged" data-kcal="160" onclick="logMeal(this)">
      <div class="ms-header"><span class="ms-type">🍎 Snack</span><span class="ms-kcal">160 kkal</span></div>
      <div class="ms-name">1 apel + 10 almond</div>
      <div class="ms-macros"><span>K:32g</span><span>P:5g</span><span>L:9g</span></div>
      <button class="portion-btn" onclick="event.stopPropagation();openPortionDetail('snack')">⚖️ Detail Porsi</button>
    </div>
    <div class="meal-slot logged" data-kcal="375" onclick="logMeal(this)">
      <div class="ms-header"><span class="ms-type">🍽️ Siang</span><span class="ms-kcal">375 kkal</span></div>
      <div class="ms-name">Dada ayam panggang + salad + nasi merah</div>
      <div class="ms-macros"><span>K:38g</span><span>P:32g</span><span>L:12g</span></div>
      <button class="portion-btn" onclick="event.stopPropagation();openPortionDetail('siang')">⚖️ Detail Porsi</button>
    </div>
    <div class="meal-slot" data-kcal="420" onclick="logMeal(this)">
      <div class="ms-header"><span class="ms-type">🌙 Malam</span><span class="ms-kcal">420 kkal</span></div>
      <div class="ms-name">Ikan kakap + tempe bacem + sayur bening</div>
      <div class="ms-macros"><span>K:35g</span><span>P:28g</span><span>L:14g</span></div>
      <button class="portion-btn" onclick="event.stopPropagation();openPortionDetail('malam')">⚖️ Detail Porsi</button>
    </div>
  </div>

  <div class="gc-title mt-20 mb-12">🏃 Rekomendasi Gerak Hari Ini</div>
  <div class="tip-inline mb-12" style="background:var(--pastel-pink)">🌸 Lagi menstruasi — pilih olahraga ringan yang nyaman untukmu ya!</div>
  <div class="exercise-list">
    <div class="exercise-card" onclick="logExercise(this,'Jalan Santai')">
      <div class="exc-icon" style="background:var(--pastel-blue)">🚶</div>
      <div class="exc-info">
        <div class="exc-name">Jalan Santai</div>
        <div class="exc-detail">20–30 menit · ~2.500–3.000 langkah · −120 kkal</div>
        <div class="exc-badge">😌 Cocok saat menstruasi</div>
      </div>
      <button class="exc-log">+ Catat</button>
    </div>
    <div class="exercise-card" onclick="logExercise(this,'Yoga Ringan')">
      <div class="exc-icon" style="background:var(--pastel-purple)">🧘</div>
      <div class="exc-info">
        <div class="exc-name">Yoga / Stretching</div>
        <div class="exc-detail">15 menit · Bantu kurangi kram · −60 kkal</div>
        <div class="exc-badge">🌸 Bantu redakan kram</div>
      </div>
      <button class="exc-log">+ Catat</button>
    </div>
    <div class="exercise-card" onclick="logExercise(this,'Sepeda Santai')">
      <div class="exc-icon" style="background:var(--pastel-green)">🚴</div>
      <div class="exc-info">
        <div class="exc-name">Sepeda Santai</div>
        <div class="exc-detail">20 menit · Intensitas rendah · −100 kkal</div>
        <div class="exc-badge">💪 Jaga kebugaran</div>
      </div>
      <button class="exc-log">+ Catat</button>
    </div>
  </div>

  <div class="glass-card mt-16 mb-16">
    <div class="gc-title">👣 Tracker Langkah</div>
    <div class="step-display">
      <div class="step-num" id="step-count">4.280</div>
      <div class="step-target">dari 8.000 langkah target</div>
    </div>
    <div class="prog-track mb-8"><div class="prog-fill" style="width:53.5%;background:linear-gradient(90deg,var(--blue),var(--teal))"></div></div>
    <div style="font-size:12px;color:var(--muted)">Sisa <b>3.720 langkah</b> — ayo jalan-jalan dikit!</div>
    <button class="btn-ghost mt-12 w-full" onclick="addSteps()">+ Tambah Langkah Manual</button>
  </div>

  <div class="glass-card mb-16" style="background:linear-gradient(135deg,var(--pastel-blue),#fff)">
    <div class="gc-title" style="color:var(--blue)">📏 BMI & Kebutuhan Kalori</div>
    <div class="bmi-form-grid">
      <div><label class="form-label">Berat (kg)</label><input id="diet-weight" type="number" value="62" class="input-field"></div>
      <div><label class="form-label">Tinggi (cm)</label><input id="diet-height" type="number" value="158" class="input-field"></div>
      <div><label class="form-label">Umur</label><input id="diet-age" type="number" value="28" class="input-field"></div>
      <div><label class="form-label">Aktivitas</label>
        <select id="diet-activity" class="input-field">
          <option value="1.2">Sangat ringan</option>
          <option value="1.375" selected>Ringan</option>
          <option value="1.55">Sedang</option>
          <option value="1.725">Aktif banget</option>
        </select>
      </div>
    </div>
    <div><label class="form-label">Tujuan</label>
      <select id="diet-goal" class="input-field mb-12">
        <option value="deficit" selected>🔥 Turun Berat (defisit 500 kkal)</option>
        <option value="maintain">⚖️ Pertahankan Berat</option>
        <option value="bulk">💪 Naik Berat (surplus 300 kkal)</option>
      </select>
    </div>
    <button class="btn-primary w-full mb-16" onclick="recalcDiet()">Hitung →</button>
    <div style="text-align:center">
      <div class="bmi-big" id="bmi-val">24.9</div>
      <div class="bmi-cat" id="bmi-cat">Ideal ✓</div>
    </div>
    <div class="bmi-scale-bar mt-12">
      <div style="background:#93c5fd;flex:2.5"></div>
      <div style="background:#4ade80;flex:6.5"></div>
      <div style="background:#fbbf24;flex:5"></div>
      <div style="background:#f87171;flex:5"></div>
    </div>
    <div class="bmi-labels"><span>Kurus</span><span>Normal</span><span>Lebih</span><span>Obesitas</span></div>
    <div class="bmi-pointer-row"><span class="bmi-ptr" id="bmi-pointer" style="left:54%">▲</span></div>
    <div class="tdee-row mt-12"><span>Total TDEE</span><b id="tdee-val">1.993 kkal</b></div>
    <div class="tdee-row"><span>Target Harianmu</span><b id="diet-target-val">1.500 kkal</b></div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">⚖️ Log Berat Badan <span class="gc-link" onclick="showToast('Tambah berat badan baru')">＋ Catat</span></div>
    <div class="weight-item"><div class="wi-num">62.0 kg</div><div class="wi-date">Rab, 25 Jun 2026</div><div class="wi-trend">↓ −0.3 kg</div></div>
    <div class="weight-item"><div class="wi-num">62.3 kg</div><div class="wi-date">Sen, 23 Jun 2026</div><div class="wi-trend">↓ −0.2 kg</div></div>
    <div class="tip-inline mt-8">💡 Berat naik sedikit saat menstruasi itu normal ya (retensi cairan) — jangan panik!</div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    updateDietRing();
    recalcDiet();
  });
</script>
@endpush
