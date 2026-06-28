@extends('layouts.app')
@section('title','Jadwal')
@section('page_title', 'Jadwal Kontrol 📅')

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
  <span class="topbar-title">Jadwal Kontrol 📅</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>📅 Jadwal Kontrol</h1><p>Pantau & atur pertemuanmu dengan dokter</p></div>

  <div class="glass-card mb-16">
    <div style="font-size:12px;color:var(--muted);margin-bottom:12px">Kunjungan ke-4 dari 8 yang direncanakan</div>
    <div class="journey-steps">
      <div class="j-step done">1</div><div class="j-line done"></div>
      <div class="j-step done">2</div><div class="j-line done"></div>
      <div class="j-step done">3</div><div class="j-line done"></div>
      <div class="j-step current">4</div><div class="j-line"></div>
      <div class="j-step">5</div><div class="j-line"></div>
      <div class="j-step">6</div><div class="j-line"></div>
      <div class="j-step">7</div><div class="j-line"></div>
      <div class="j-step">8</div>
    </div>
  </div>

  <div class="appt-hero mb-16">
    <div class="appt-badge">📌 Jadwal Berikutnya</div>
    <div class="appt-date-big">Selasa, 30 Juni 2026</div>
    <div class="appt-doc">Dr. Siti Rahayu, Sp.PD</div>
    <div class="appt-place">RS Dr. Cipto Mangunkusumo · Poli Dalam · 09:30 WIB</div>
    <div class="appt-actions">
      <button class="appt-btn" onclick="showToast('Ditambahkan ke kalender! 📆')">📆 Kalender</button>
      <button class="appt-btn" onclick="showToast('Membuka peta... 📍')">📍 Peta</button>
      <button class="appt-btn" onclick="showToast('Pengingat diaktifkan! 🔔')">🔔 Ingatkan</button>
    </div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">📆 Kalender Jadwalku <span class="gc-link" onclick="openAddJadwal()">＋ Tambah</span></div>
    <div class="cal-nav">
      <button onclick="prevMonth()" class="cal-nav-btn">‹</button>
      <span id="cal-month-label" class="cal-month-label">Juni 2026</span>
      <button onclick="nextMonth()" class="cal-nav-btn">›</button>
    </div>
    <div class="jadwal-calendar" id="jadwal-cal"></div>
    <div class="cal-legend mt-8">
      <div class="cll"><div class="cll-dot" style="background:#a78bfa"></div>Kontrol Dokter</div>
      <div class="cll"><div class="cll-dot" style="background:var(--blue)"></div>Lab/Tes</div>
      <div class="cll"><div class="cll-dot" style="background:var(--green)"></div>Konsultasi</div>
    </div>
    <div id="jadwal-events-list" class="events-list mt-12"></div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">📋 Persiapan Sebelum Kontrol</div>
    <div class="cl-item" onclick="toggleCl(this)"><div class="cl-box">✓</div>Bawa KTP dan kartu BPJS</div>
    <div class="cl-item" onclick="toggleCl(this)"><div class="cl-box">✓</div>Bawa buku rekam medis</div>
    <div class="cl-item done-cl" onclick="toggleCl(this)"><div class="cl-box checked">✓</div>Catat pertanyaan untuk dokter</div>
    <div class="cl-item" onclick="toggleCl(this)"><div class="cl-box">✓</div>Puasa 8 jam sebelum (jika tes darah)</div>
    <div class="cl-item" onclick="toggleCl(this)"><div class="cl-box">✓</div>Catat tanggal terakhir menstruasi</div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">📍 Fasilitas Kesehatan Terdekat</div>
    <div class="nearby-tabs">
      <button class="nearby-tab" onclick="findNearby('rs')">🏥 Rumah Sakit</button>
      <button class="nearby-tab" onclick="findNearby('apotek')">💊 Apotek</button>
      <button class="nearby-tab" onclick="findNearby('puskesmas')">🏢 Puskesmas</button>
    </div>
    <div id="nearby-results"></div>
  </div>

  <div class="glass-card">
    <div class="gc-title">Riwayat Kunjungan</div>
    <div class="history-item"><div class="history-date"><div class="hd-day">28</div><div class="hd-mon">Mar</div></div><div class="hi-info"><div class="hi-doc">Dr. Siti Rahayu, Sp.PD</div><div class="hi-note">GDS: 142 mg/dL · Dosis Metformin ditingkatkan</div></div></div>
    <div class="history-item"><div class="history-date"><div class="hd-day">14</div><div class="hd-mon">Feb</div></div><div class="hi-info"><div class="hi-doc">Dr. Siti Rahayu, Sp.PD</div><div class="hi-note">HbA1c: 7.2% · Kondisi stabil</div></div></div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    buildJadwalCalendar();
  });
</script>
@endpush
