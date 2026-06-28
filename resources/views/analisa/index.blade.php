@extends('layouts.app')
@section('title','Analisa')
@section('page_title', 'Progress-ku 📊')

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
  <span class="topbar-title">Progress-ku 📊</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>📊 Progress-ku</h1><p>Lihat perjalanan kesehatanmu dari waktu ke waktu</p></div>

  <div class="tab-strip mb-16">
    <button class="tab-btn active" onclick="setRange(this,'minggu')">7 Hari</button>
    <button class="tab-btn" onclick="setRange(this,'bulan')">Bulan Ini</button>
    <button class="tab-btn" onclick="setRange(this,'3bulan')">3 Bulan</button>
  </div>

  <div class="score-hero-card mb-16">
    <div class="shc-ring">
      <svg width="110" height="110" viewBox="0 0 110 110">
        <circle cx="55" cy="55" r="46" fill="none" stroke="rgba(255,255,255,.2)" stroke-width="9"/>
        <circle cx="55" cy="55" r="46" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="9" stroke-dasharray="289" stroke-dashoffset="57.8" stroke-linecap="round" transform="rotate(-90 55 55)"/>
        <text x="55" y="60" text-anchor="middle" fill="white" font-family="Plus Jakarta Sans" font-size="26" font-weight="800">82</text>
      </svg>
    </div>
    <div class="shc-info">
      <div class="shc-label">Skor Kesehatan Bulan Ini</div>
      <div class="shc-val">82 <span>/100</span></div>
      <div class="shc-sub">Mantap! Terus jaga ya 🌟</div>
      <div class="shc-trend">↑ +5 dari bulan lalu</div>
      <div class="mini-stats-row">
        <div class="msr-item"><b>90%</b><span>Kepatuhan Obat</span></div>
        <div class="msr-item"><b>−480</b><span>Def. Kalori</span></div>
        <div class="msr-item"><b>7.2j</b><span>Avg Tidur</span></div>
      </div>
    </div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">Kepatuhan Obat (7 Hari)</div>
    <div class="bar-chart-wrap">
      <div class="bar-col-wrap"><div class="bar-col"><div class="bar-fill" style="height:100%;background:var(--green)"></div></div><span>Sen</span></div>
      <div class="bar-col-wrap"><div class="bar-col"><div class="bar-fill" style="height:80%;background:var(--blue)"></div></div><span>Sel</span></div>
      <div class="bar-col-wrap"><div class="bar-col"><div class="bar-fill" style="height:100%;background:var(--green)"></div></div><span>Rab</span></div>
      <div class="bar-col-wrap"><div class="bar-col"><div class="bar-fill" style="height:60%;background:var(--amber)"></div></div><span>Kam</span></div>
      <div class="bar-col-wrap"><div class="bar-col"><div class="bar-fill" style="height:100%;background:var(--green)"></div></div><span>Jum</span></div>
      <div class="bar-col-wrap"><div class="bar-col"><div class="bar-fill" style="height:100%;background:var(--green)"></div></div><span>Sab</span></div>
      <div class="bar-col-wrap"><div class="bar-col"><div class="bar-fill" style="height:60%;background:var(--blue)"></div></div><span>Min</span></div>
    </div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">Catatan Vital</div>
    <div class="tab-strip mb-12">
      <button class="tab-btn active" onclick="switchVital(this,'tekanan')">Tensi</button>
      <button class="tab-btn" onclick="switchVital(this,'gula')">Gula Darah</button>
    </div>
    <div id="vital-tekanan">
      <div class="vital-big">128/82 <span>mmHg</span> <span class="badge-pill green">Normal</span></div>
      <p style="font-size:11px;color:var(--muted);margin-bottom:8px">Diukur hari ini 07:15 WIB</p>
      <div class="line-chart-box">
        <svg viewBox="0 0 300 80" preserveAspectRatio="none" style="width:100%;height:80px">
          <defs><linearGradient id="g1" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#3b82f6" stop-opacity=".2"/><stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/></linearGradient></defs>
          <path d="M0,50 L43,45 L86,30 L129,40 L172,25 L215,35 L258,20 L300,30" fill="url(#g1)"/>
          <path d="M0,50 L43,45 L86,30 L129,40 L172,25 L215,35 L258,20 L300,30" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round"/>
          <circle cx="300" cy="30" r="5" fill="#3b82f6"/>
        </svg>
      </div>
    </div>
    <div id="vital-gula" style="display:none">
      <div class="vital-big" style="color:var(--amber)">142 <span>mg/dL</span> <span class="badge-pill amber">Perhatian</span></div>
      <p style="font-size:11px;color:var(--muted);margin-bottom:8px">GDP pagi 07:30 WIB</p>
      <div class="line-chart-box">
        <svg viewBox="0 0 300 80" preserveAspectRatio="none" style="width:100%;height:80px">
          <defs><linearGradient id="g2" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#f59e0b" stop-opacity=".2"/><stop offset="100%" stop-color="#f59e0b" stop-opacity="0"/></linearGradient></defs>
          <path d="M0,60 L43,50 L86,45 L129,55 L172,35 L215,42 L258,30 L300,38" fill="url(#g2)"/>
          <path d="M0,60 L43,50 L86,45 L129,55 L172,35 L215,42 L258,30 L300,38" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round"/>
          <circle cx="300" cy="38" r="5" fill="#f59e0b"/>
        </svg>
      </div>
    </div>
  </div>

  <div class="insight-chip mb-16">🧠 <b>Insight:</b> Gula darahmu cenderung lebih tinggi di Kamis–Jumat. Bisa jadi karena pola makan siang — coba lebih konsisten ya!</div>
  <button class="btn-soft blue w-full" onclick="showToast('Laporan PDF sedang disiapkan... 📄')">📄 Unduh Laporan PDF</button>
@endsection
