@extends('layouts.app')
@section('title','Obatku')
@section('page_title', 'Obatku 💊')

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
  <span class="topbar-title">Obatku 💊</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header">
    <h1>💊 Obatku</h1>
    <p>Jadwal & catatan minum obat harianmu</p>
  </div>

  <div class="glass-card mb-16">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
      <span style="font-size:13px;font-weight:600">3 dari 5 sudah diminum</span>
      <span class="badge-pill green" id="obat-pct-badge">60%</span>
    </div>
    <div class="prog-track"><div class="prog-fill" id="obat-bar" style="width:60%"></div></div>
  </div>

  <div class="alert-pill mb-16">⚠️ Stok <b>Metformin</b> habis dalam 3 hari · <span class="alert-cta">Beli sekarang →</span></div>

  <div class="tab-strip mb-16">
    <button class="tab-btn active" onclick="switchObatView(this,'semua')">Semua</button>
    <button class="tab-btn" onclick="switchObatView(this,'pagi')">🌅 Pagi</button>
    <button class="tab-btn" onclick="switchObatView(this,'siang')">☀️ Siang</button>
    <button class="tab-btn" onclick="switchObatView(this,'malam')">🌙 Malam</button>
  </div>

  <div id="obat-list">
    <div class="time-group" data-waktu="pagi">
      <div class="time-label-row"><span class="time-dot" style="background:var(--amber)"></span><b>🌅 Pagi — 07:00</b></div>
      <div class="med-card-new done-card" id="oc1" onclick="openMedDetail('oc1')">
        <div class="mcn-left">
          <div class="mcn-icon" style="background:var(--pastel-blue)">💊</div>
          <div class="mcn-info">
            <div class="mcn-name">Metformin 500mg</div>
            <div class="mcn-cat">🩺 Diabetes · Sesudah sarapan</div>
            <div class="mcn-stock"><span class="stock-warn">⚠️ Stok: 9 tablet (3 hr lagi)</span></div>
          </div>
        </div>
        <button class="done-check checked" onclick="event.stopPropagation();toggleObat('oc1',this)">✓</button>
      </div>
      <div class="med-card-new done-card" id="oc2" onclick="openMedDetail('oc2')">
        <div class="mcn-left">
          <div class="mcn-icon" style="background:var(--pastel-pink)">🌸</div>
          <div class="mcn-info">
            <div class="mcn-name">Asam Folat 400mcg</div>
            <div class="mcn-cat">🌸 Suplemen Kewanitaan · Pagi</div>
            <div class="mcn-stock" style="color:var(--green)">✓ Stok aman: 30 tablet</div>
          </div>
        </div>
        <button class="done-check checked" onclick="event.stopPropagation();toggleObat('oc2',this)">✓</button>
      </div>
    </div>

    <div class="time-group" data-waktu="siang">
      <div class="time-label-row"><span class="time-dot" style="background:var(--blue)"></span><b>☀️ Siang — 12:00</b></div>
      <div class="med-card-new" id="oc3" onclick="openMedDetail('oc3')">
        <div class="mcn-left">
          <div class="mcn-icon" style="background:var(--pastel-amber)">💊</div>
          <div class="mcn-info">
            <div class="mcn-name">Metformin 500mg</div>
            <div class="mcn-cat">🩺 Diabetes · Sesudah makan siang</div>
          </div>
        </div>
        <button class="done-check" onclick="event.stopPropagation();toggleObat('oc3',this)">○</button>
      </div>
    </div>

    <div class="time-group" data-waktu="malam">
      <div class="time-label-row"><span class="time-dot" style="background:var(--purple)"></span><b>🌙 Malam — 20:00</b></div>
      <div class="med-card-new" id="oc4" onclick="openMedDetail('oc4')">
        <div class="mcn-left">
          <div class="mcn-icon" style="background:var(--pastel-purple)">💊</div>
          <div class="mcn-info">
            <div class="mcn-name">Amlodipine 5mg</div>
            <div class="mcn-cat">❤️ Tekanan Darah · Sebelum tidur</div>
          </div>
        </div>
        <button class="done-check" onclick="event.stopPropagation();toggleObat('oc4',this)">○</button>
      </div>
      <div class="med-card-new" id="oc5" onclick="openMedDetail('oc5')">
        <div class="mcn-left">
          <div class="mcn-icon" style="background:var(--pastel-green)">☀️</div>
          <div class="mcn-info">
            <div class="mcn-name">Vitamin D3 1000 IU</div>
            <div class="mcn-cat">💪 Suplemen · Malam bersama makan</div>
          </div>
        </div>
        <button class="done-check" onclick="event.stopPropagation();toggleObat('oc5',this)">○</button>
      </div>
    </div>
  </div>

  <div class="divider my-16"></div>
  <div class="gc-title mb-12">📄 Resep Tersimpan</div>
  <div id="resep-list">
    <div class="resep-card" onclick="openResepDetail(0)">
      <div class="resep-icon">📋</div>
      <div style="flex:1">
        <div style="font-weight:700">Resep Dr. Siti Rahayu</div>
        <div style="font-size:12px;color:var(--muted)">28 Maret 2026 · 3 obat</div>
      </div>
      <div style="display:flex;gap:6px;align-items:center">
        <button class="btn-ghost sm" onclick="event.stopPropagation();editResep(0)">✏️ Edit</button>
        <span style="color:var(--muted)">›</span>
      </div>
    </div>
  </div>

  <button class="btn-primary mt-16 w-full" onclick="openAddMedModal()">＋ Tambah Obat Baru</button>
  <button class="btn-soft blue mt-8 w-full" onclick="openUploadResep()">📎 Upload Foto Resep</button>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    refreshObatList();
    renderResepList();
  });
</script>
@endpush
