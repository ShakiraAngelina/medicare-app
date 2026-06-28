@extends('layouts.app')
@section('title','Sleep')
@section('page_title', 'Tidurku 😴')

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
  <span class="topbar-title">Tidurku 😴</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>😴 Tidurku</h1><p>Analisis kualitas tidurmu untuk energi optimal</p></div>

  <div class="sleep-hero-card mb-20">
    <div class="shc-top">😴 Tadi Malam</div>
    <div class="sleep-score">82 <span>/100</span></div>
    <div class="sleep-dur">7 jam 45 menit · Tidur cukup ✨</div>
    <div class="sleep-stats-row">
      <div class="ssl-item"><b>22:30</b><span>Tidur</span></div>
      <div class="ssl-item"><b>06:15</b><span>Bangun</span></div>
      <div class="ssl-item"><b>92%</b><span>Efisiensi</span></div>
    </div>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">Catat Tidur Malam Ini</div>
    <div class="sleep-form-row">
      <div><label class="form-label">🌙 Jam Tidur</label><input id="sleep-bed" type="time" value="22:30" class="input-field" oninput="calcSleepPreview()"></div>
      <div><label class="form-label">🌅 Jam Bangun</label><input id="sleep-wake" type="time" value="06:15" class="input-field" oninput="calcSleepPreview()"></div>
    </div>
    <div class="sleep-preview-card" id="sleep-preview">
      <div class="spc-dur" id="sleep-dur-preview">7.75 jam</div>
      <div class="spc-qual" id="sleep-qual-preview">😊 Prediksi: Tidur Baik</div>
      <div class="spc-note" id="sleep-note-preview">Durasi ideal! Tubuh & otak akan recovery dengan baik.</div>
    </div>
    <div class="sleep-quality-btns">
      <button onclick="showToast('Tidur buruk dicatat 😵')">😵 Buruk</button>
      <button onclick="showToast('Tidur cukup dicatat 😐')">😐 Cukup</button>
      <button class="active" onclick="showToast('Tidur baik dicatat 😊')">😊 Baik</button>
    </div>
    <button class="btn-primary w-full mt-8" onclick="logSleep()" style="background:var(--purple)">💾 Simpan Catatan Tidur</button>
  </div>

  <div class="glass-card mb-16">
    <div class="gc-title">Fase Tidur (Estimasi)</div>
    <div class="sleep-timeline">
      <div class="sleep-seg deep" style="flex:2">Deep</div>
      <div class="sleep-seg light" style="flex:1.5">Light</div>
      <div class="sleep-seg rem" style="flex:1.5">REM</div>
      <div class="sleep-seg deep" style="flex:1.5">Deep</div>
      <div class="sleep-seg light" style="flex:1">Light</div>
      <div class="sleep-seg rem" style="flex:1">REM</div>
      <div class="sleep-seg awake" style="flex:.5">~</div>
    </div>
    <div class="sleep-time-row"><span>22:30</span><span>00:30</span><span>02:30</span><span>04:30</span><span>06:15</span></div>
  </div>

  <div class="sleep-tip-card" onclick="rotateSleepTip()">
    <div class="stc-icon">🌙</div>
    <div>
      <div class="stc-label">Tips Tidur</div>
      <div class="stc-text" id="sleep-tip-text">Hindari layar HP 30 menit sebelum tidur & atur suhu kamar 18–22°C.</div>
    </div>
    <div class="stc-tap">ketuk ›</div>
  </div>

  <div class="glass-card mt-16 mb-16">
    <div class="gc-title">Riwayat 7 Hari</div>
    <div class="sleep-log-item"><div class="sli-date"><b>25</b><span>Jun</span></div><div class="sli-info"><div class="sli-dur">7j 45m</div><div class="sli-time">22:30 → 06:15</div></div><span class="sleep-badge good">Baik</span></div>
    <div class="sleep-log-item"><div class="sli-date"><b>24</b><span>Jun</span></div><div class="sli-info"><div class="sli-dur">7j 15m</div><div class="sli-time">23:00 → 06:15</div></div><span class="sleep-badge good">Baik</span></div>
    <div class="sleep-log-item"><div class="sli-date"><b>23</b><span>Jun</span></div><div class="sli-info"><div class="sli-dur">6j 30m</div><div class="sli-time">23:45 → 06:15</div></div><span class="sleep-badge fair">Cukup</span></div>
    <div class="sleep-log-item"><div class="sli-date"><b>22</b><span>Jun</span></div><div class="sli-info"><div class="sli-dur">8j 00m</div><div class="sli-time">22:00 → 06:00</div></div><span class="sleep-badge good">Baik</span></div>
    <div class="sleep-log-item"><div class="sli-date"><b>21</b><span>Jun</span></div><div class="sli-info"><div class="sli-dur">5j 30m</div><div class="sli-time">01:00 → 06:30</div></div><span class="sleep-badge poor">Kurang</span></div>
  </div>
  <div class="insight-chip">🔍 Rata-rata tidurmu 7j 12m. Tidur lebih pendek sebelum menstruasi itu normal karena perubahan hormon!</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    calcSleepPreview();
    const st = document.getElementById('sleep-tip-text');
    if (st) st.textContent = 'Hindari layar HP 30 menit sebelum tidur & atur suhu kamar 18–22°C.';
  });
</script>
@endpush
