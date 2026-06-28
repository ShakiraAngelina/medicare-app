@extends('layouts.app')
@section('title','Notifikasi')
@section('page_title', 'Notifikasi 🔔')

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
  <span class="topbar-title">Notifikasi 🔔</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>🔔 Notifikasi</h1><p>Pengingat & info penting kesehatanmu</p></div>

  <div class="tab-strip mb-16">
    <button class="tab-btn active" onclick="filterNotif(this,'semua')">Semua</button>
    <button class="tab-btn" onclick="filterNotif(this,'obat')">Obat</button>
    <button class="tab-btn" onclick="filterNotif(this,'jadwal')">Jadwal</button>
    <button class="tab-btn" onclick="filterNotif(this,'info')">Info</button>
  </div>

  <div id="notif-list">
    <div class="notif-card unread" data-cat="obat">
      <div class="notif-icon" style="background:var(--pastel-blue)">💊</div>
      <div class="notif-body">
        <div class="notif-title">Waktunya Minum Obat!</div>
        <div class="notif-desc">Metformin 500mg perlu diminum sesudah makan siang ya — sudah jam 12:00 nih!</div>
        <div class="notif-time">Hari ini · 12:00</div>
      </div>
      <button class="notif-action" onclick="showToast('Dicatat!')">✓</button>
    </div>
    <div class="notif-card unread" data-cat="obat">
      <div class="notif-icon" style="background:var(--pastel-amber)">⚠️</div>
      <div class="notif-body">
        <div class="notif-title">Stok Obat Hampir Habis</div>
        <div class="notif-desc">Metformin 500mg hanya tersisa untuk 3 hari lagi. Segera beli di apotek ya!</div>
        <div class="notif-time">Hari ini · 08:00</div>
      </div>
      <button class="notif-action" onclick="showToast('Diarahkan ke apotek terdekat!')">🗺️</button>
    </div>
    <div class="notif-card unread" data-cat="jadwal">
      <div class="notif-icon" style="background:var(--pastel-purple)">📅</div>
      <div class="notif-body">
        <div class="notif-title">Kontrol 5 Hari Lagi!</div>
        <div class="notif-desc">Kunjungan ke Dr. Siti Rahayu, Sp.PD pada Selasa 30 Juni jam 09:30. Jangan lupa siapkan buku rekam medis!</div>
        <div class="notif-time">Kemarin · 09:00</div>
      </div>
      <button class="notif-action" onclick="showToast('Ditambah ke kalender!')">📆</button>
    </div>
    <div class="notif-card" data-cat="info">
      <div class="notif-icon" style="background:var(--pastel-pink)">🌸</div>
      <div class="notif-body">
        <div class="notif-title">Tips Menstruasi Hari Ini</div>
        <div class="notif-desc">Lagi di fase menstruasi hari ke-3. Perbanyak bayam & kacang merah untuk zat besi, dan tetap terhidrasi ya!</div>
        <div class="notif-time">Kemarin · 07:00</div>
      </div>
    </div>
    <div class="notif-card" data-cat="info">
      <div class="notif-icon" style="background:var(--pastel-green)">🏆</div>
      <div class="notif-body">
        <div class="notif-title">Streak 14 Hari! 🔥</div>
        <div class="notif-desc">Kamu berhasil jaga kepatuhan obat 14 hari berturut-turut. Keren banget! +50 poin bonus sudah ditambahkan.</div>
        <div class="notif-time">2 hari lalu</div>
      </div>
    </div>
  </div>

  <button class="btn-ghost w-full mt-16" onclick="showToast('Semua notifikasi sudah dibaca')">Tandai Semua Sudah Dibaca</button>
@endsection
