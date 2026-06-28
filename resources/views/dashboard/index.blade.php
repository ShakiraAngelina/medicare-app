@extends('layouts.app')
@section('title','Home')
@section('page_title', 'Home ✨')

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
  <span class="topbar-title">Home ✨</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="alert-pill mb-16" onclick="navigate('obat')">
    <span>⚠️</span> Stok <b>Metformin</b> habis dalam 3 hari · <span class="alert-cta">Lihat →</span>
  </div>

  <div class="hero-card mb-20">
    <div class="hero-blob b1"></div>
    <div class="hero-blob b2"></div>
    <div class="hero-blob b3"></div>
    <div class="hero-content">
      <div>
        <p class="hero-date" id="hero-date">Rabu, 25 Juni 2026</p>
        <h2 class="hero-name">Selamat pagi, Siti! 👋</h2>
        <div class="streak-chip">🔥 14 hari streak • terus jaga ya!</div>
      </div>
      <div class="hero-score">
        <svg width="80" height="80" viewBox="0 0 80 80">
          <circle cx="40" cy="40" r="34" fill="none" stroke="rgba(255,255,255,.2)" stroke-width="7"/>
          <circle cx="40" cy="40" r="34" fill="none" stroke="rgba(255,255,255,.92)" stroke-width="7" stroke-dasharray="213.6" stroke-dashoffset="42.7" stroke-linecap="round" transform="rotate(-90 40 40)"/>
          <text x="40" y="44" text-anchor="middle" fill="white" font-family="Plus Jakarta Sans" font-size="18" font-weight="800">82</text>
        </svg>
        <p class="hero-score-lbl">Skor Sehat</p>
      </div>
    </div>
  </div>

  <div class="stat-grid mb-20">
    <div class="stat-pill" onclick="navigate('obat')">
      <span class="stat-pill-icon">💊</span>
      <div><div class="sp-val">3/5</div><div class="sp-lbl">Obat hari ini</div></div>
      <span class="sp-badge ok">On track</span>
    </div>
    <div class="stat-pill" onclick="navigate('diet')">
      <span class="stat-pill-icon">🔥</span>
      <div><div class="sp-val">−480</div><div class="sp-lbl">Defisit Kalori</div></div>
      <span class="sp-badge ok">👍</span>
    </div>
    <div class="stat-pill" onclick="navigate('sleep')">
      <span class="stat-pill-icon">😴</span>
      <div><div class="sp-val">7.2j</div><div class="sp-lbl">Tidur semalam</div></div>
      <span class="sp-badge ok">Cukup</span>
    </div>
    <div class="stat-pill" onclick="navigate('siklus')">
      <span class="stat-pill-icon">🌸</span>
      <div><div class="sp-val">H+3</div><div class="sp-lbl">Siklus</div></div>
      <span class="sp-badge pink">Menstruasi</span>
    </div>
    <div class="stat-pill" onclick="navigate('jurnal')">
      <span class="stat-pill-icon">😊</span>
      <div><div class="sp-val">7/10</div><div class="sp-lbl">Mood</div></div>
      <span class="sp-badge ok">Lumayan</span>
    </div>
    <div class="stat-pill" onclick="navigate('jadwal')">
      <span class="stat-pill-icon">📅</span>
      <div><div class="sp-val">5 hr</div><div class="sp-lbl">Kontrol lagi</div></div>
      <span class="sp-badge blue">30 Jun</span>
    </div>
  </div>

  <div class="quick-row mb-20">
    <button class="qa" onclick="navigate('obat')"><div class="qa-icon-wrap" style="background:var(--pastel-blue)">💊</div><span>Obat</span></button>
    <button class="qa" onclick="navigate('diet')"><div class="qa-icon-wrap" style="background:var(--pastel-green)">🔥</div><span>Diet</span></button>
    <button class="qa" onclick="navigate('sleep')"><div class="qa-icon-wrap" style="background:var(--pastel-purple)">😴</div><span>Tidur</span></button>
    <button class="qa" onclick="navigate('jurnal')"><div class="qa-icon-wrap" style="background:var(--pastel-pink)">📓</div><span>Jurnal</span></button>
    <button class="qa" onclick="navigate('ai')"><div class="qa-icon-wrap" style="background:var(--pastel-amber)">🤖</div><span>MediAI</span></button>
  </div>

  <div class="grid-2 mb-16">
    <div class="glass-card">
      <div class="gc-title">💊 Obat Hari Ini <span class="gc-link" onclick="navigate('obat')">lihat semua</span></div>
      <div class="med-mini-list">
        <div class="med-mini done" id="dm1"><div class="mm-icon" style="background:var(--pastel-blue)">💊</div><div class="mm-info"><b>Metformin 500mg</b><span>07:00</span></div><button class="mm-check checked" onclick="toggleDashMed('dm1',this)">✓</button></div>
        <div class="med-mini done" id="dm2"><div class="mm-icon" style="background:var(--pastel-pink)">🌸</div><div class="mm-info"><b>Asam Folat</b><span>07:00</span></div><button class="mm-check checked" onclick="toggleDashMed('dm2',this)">✓</button></div>
        <div class="med-mini" id="dm3"><div class="mm-icon" style="background:var(--pastel-purple)">💊</div><div class="mm-info"><b>Amlodipine 5mg</b><span>20:00</span></div><button class="mm-check" onclick="toggleDashMed('dm3',this)">○</button></div>
      </div>
    </div>
    <div class="glass-card">
      <div class="gc-title">🔥 Kalori Hari Ini</div>
      <div class="kcal-display">1.020 <span>/ 1.500 kkal</span></div>
      <div class="prog-track mb-8"><div class="prog-fill" style="width:68%"></div></div>
      <p style="font-size:12px;color:var(--muted)">Sisa <b style="color:var(--green)">480 kkal</b></p>
      <div class="tip-inline mt-8">🩸 Lagi menstruasi? Tambahin bayam ya buat zat besi!</div>
      <button class="btn-soft green mt-8 w-full" onclick="navigate('diet')">Lihat Program →</button>
    </div>
  </div>

  <div class="grid-2">
    <div class="glass-card" style="background:linear-gradient(135deg,var(--pastel-pink),#fff)">
      <div class="gc-title" style="color:var(--rose)">🌸 Status Siklus</div>
      <div style="display:flex;gap:8px;margin-bottom:10px">
        <div class="siklus-mini-stat"><b>Hari ke-3</b><span>Menstruasi</span></div>
        <div class="siklus-mini-stat"><b>12 hari</b><span>ke Ovulasi</span></div>
      </div>
      <button class="btn-soft pink w-full" onclick="navigate('siklus')">Lihat Kalender →</button>
    </div>
    <div class="glass-card" style="background:linear-gradient(135deg,var(--pastel-amber),#fff)">
      <div class="gc-title" style="color:var(--amber)">🏆 Goals Hari Ini</div>
      <div class="goals-mini-list">
        <div><span class="gml-check done">✓</span> Minum obat pagi</div>
        <div><span class="gml-check done">✓</span> Target kalori</div>
        <div><span class="gml-check">○</span> <span style="color:var(--muted)">Tidur &lt; 23:00</span></div>
      </div>
      <button class="btn-soft amber w-full mt-8" onclick="navigate('goals')">Lihat Semua →</button>
    </div>
  </div>
@endsection
