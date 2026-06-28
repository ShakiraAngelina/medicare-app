@extends('layouts.app')
@section('title','Siklus')
@section('page_title', 'Siklus-ku 🌸')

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
  <span class="topbar-title">Siklus-ku 🌸</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>🌸 Siklus-ku</h1><p>Kenali ritme tubuhmu setiap bulan</p></div>
  <div class="cycle-hero-card mb-20">
    <div class="chc-phase">⟳ Fase Aktif Sekarang</div>
    <div class="chc-title">Fase Menstruasi · Hari ke-3</div>
    <div class="chc-sub">Mulai 23 Juni · Perkiraan selesai 27 Juni</div>
    <div class="cycle-stats-row">
      <div class="csr-item"><b>28 hr</b><span>Avg Siklus</span></div>
      <div class="csr-item"><b>5 hr</b><span>Avg Durasi</span></div>
      <div class="csr-item"><b>7 Jul</b><span>Prediksi Ovulasi</span></div>
    </div>
  </div>

  <div class="glass-card mb-20">
    <div class="gc-title">Kalender Juni 2026 <span class="gc-link" onclick="openAddCycle()">＋ Tambah</span></div>
    <div class="cycle-calendar" id="cycle-cal"></div>
    <div class="cal-legend mt-8">
      <div class="cll"><div class="cll-dot" style="background:var(--pastel-pink);border:1px solid var(--rose)"></div>Menstruasi</div>
      <div class="cll"><div class="cll-dot" style="background:#fef3c7;border:1px solid var(--amber)"></div>Masa Subur</div>
      <div class="cll"><div class="cll-dot" style="background:var(--pastel-amber);border:2px solid var(--orange)"></div>Ovulasi</div>
    </div>
  </div>

  <div class="gc-title mb-12">4 Fase Siklus</div>
  <div class="phase-card p-menstruasi"><div class="pc-title" style="color:var(--rose)">🩸 Menstruasi (Hari 1–5)</div><div class="pc-desc">Lapisan rahim luruh. Mungkin terasa kram, lelah, atau mood swing. Perbanyak istirahat dan konsumsi zat besi.</div></div>
  <div class="phase-card p-folikuler"><div class="pc-title" style="color:var(--blue)">🌱 Folikuler (Hari 6–13)</div><div class="pc-desc">Energi meningkat, mood membaik! Waktu terbaik untuk olahraga dan mulai proyek baru.</div></div>
  <div class="phase-card p-ovulasi"><div class="pc-title" style="color:var(--orange)">🔆 Ovulasi (Hari 14–16)</div><div class="pc-desc">Puncak kesuburan. Tubuh paling bertenaga. Buat kamu yang merencanakan kehamilan, ini waktu paling tepat.</div></div>
  <div class="phase-card p-luteal"><div class="pc-title" style="color:var(--purple)">🌙 Luteal (Hari 17–28)</div><div class="pc-desc">PMS mungkin muncul di akhir fase. Kurangi gula & garam, perbanyak tidur berkualitas.</div></div>

  <div class="glass-card mt-20 mb-16">
    <div class="gc-title">Log Gejala Hari Ini</div>
    <div class="symptom-log-grid">
      <div class="sym-chip" onclick="toggleSym(this)"><span>🩸</span>Kram perut</div>
      <div class="sym-chip selected" onclick="toggleSym(this)"><span>😴</span>Lemas</div>
      <div class="sym-chip" onclick="toggleSym(this)"><span>🤯</span>Sakit kepala</div>
      <div class="sym-chip selected" onclick="toggleSym(this)"><span>😔</span>Mood turun</div>
      <div class="sym-chip" onclick="toggleSym(this)"><span>🫃</span>Kembung</div>
      <div class="sym-chip" onclick="toggleSym(this)"><span>🍫</span>Craving</div>
    </div>
    <div style="display:flex;gap:8px;margin-bottom:12px">
      <button class="flow-btn active" id="flow-ringan" onclick="selectFlow('ringan')">Ringan</button>
      <button class="flow-btn" id="flow-sedang" onclick="selectFlow('sedang')">Sedang</button>
      <button class="flow-btn" id="flow-deras" onclick="selectFlow('deras')">Deras</button>
      <button class="flow-btn" id="flow-bercak" onclick="selectFlow('bercak')">Bercak</button>
    </div>
    <button class="btn-primary w-full" onclick="showToast('✓ Gejala hari ini disimpan!')">💾 Simpan Log</button>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">Riwayat Siklus <span class="gc-link" onclick="openAddCycle()">＋ Tambah</span></div>
    <div id="cycle-history-list"></div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    buildCycleCalendar();
    renderCycleHistory();
  });
</script>
@endpush
