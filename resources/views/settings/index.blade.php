@extends('layouts.app')
@section('title','Settings')
@section('page_title', 'Pengaturan ⚙️')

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
  <span class="topbar-title">Pengaturan ⚙️</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>⚙️ Pengaturan</h1><p>Sesuaikan MediCare sesuai kebutuhanmu</p></div>

  <div class="profile-card mb-24" id="profile-card-display">
    <div class="profile-avatar-wrap">
      <div class="profile-avatar" id="profile-avatar-display">SR</div>
      <button class="avatar-edit-btn" onclick="triggerAvatarUpload()" title="Ganti foto">📷</button>
      <input type="file" id="avatar-upload-input" accept="image/*" style="display:none" onchange="handleAvatarUpload(event)">
    </div>
    <div class="profile-info">
      <div class="profile-name" id="profile-name-display">Siti Rahayu</div>
      <div class="profile-meta" id="profile-gender-display">♀ Perempuan · <span id="profile-age-display">28</span> tahun</div>
      <div class="profile-meta" id="profile-email-display">📧 siti.rahayu@email.com</div>
    </div>
  </div>

  <div class="settings-section">
    <div class="settings-label">Data Diri</div>
    <div class="glass-card">
      <div class="form-group"><label class="form-label">Nama Lengkap</label><input id="set-name" type="text" value="Siti Rahayu" class="input-field" oninput="liveUpdateProfile()"></div>
      <div class="form-row-2">
        <div><label class="form-label">Jenis Kelamin</label>
          <select id="set-gender" class="input-field" onchange="liveUpdateProfile()">
            <option value="female" selected>♀ Perempuan</option>
            <option value="male">♂ Laki-laki</option>
          </select>
        </div>
        <div><label class="form-label">Tanggal Lahir</label><input id="set-dob" type="date" value="1998-03-15" class="input-field" oninput="liveUpdateProfile()"></div>
      </div>
      <div class="form-group"><label class="form-label">Email</label><input id="set-email" type="email" value="siti.rahayu@email.com" class="input-field" oninput="liveUpdateProfile()"></div>
      <!-- Live age display -->
      <div class="age-display-box" id="age-display-box">
        <span class="adb-icon">🎂</span>
        <span id="age-display-text">Usia: <b>28 tahun</b> (15 Maret 1998)</span>
      </div>
    </div>
  </div>

  <div class="settings-section">
    <div class="settings-label">Kondisi Kesehatan Utama</div>
    <div class="glass-card">
      <div class="health-cond-grid" id="health-cond-grid">
        <div class="hcg-chip selected" onclick="toggleHealthCond(this)">🍭 Diabetes Tipe 2</div>
        <div class="hcg-chip selected" onclick="toggleHealthCond(this)">❤️ Hipertensi</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">❤️ Penyakit Jantung</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">🫁 Asma / Paru</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">🦴 Asam Urat</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">🧠 Migrain</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">🩸 Anemia</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">🦋 Tiroid</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">🏥 Kolesterol</div>
        <div class="hcg-chip" onclick="toggleHealthCond(this)">🌸 PCOS / Hormonal</div>
      </div>
      <div class="other-cond-wrap mt-12">
        <label class="form-label">Kondisi lainnya</label>
        <input type="text" id="other-cond-input" class="input-field" placeholder="Misal: Maag, Vertigo...">
      </div>
    </div>
  </div>

  <div class="settings-section">
    <div class="settings-label">Target Kesehatanku</div>
    <div class="glass-card">
      <div class="form-row-2">
        <div><label class="form-label">🔥 Target Kalori (kkal)</label><input id="set-diet-target" type="number" value="1500" class="input-field"></div>
        <div><label class="form-label">😴 Target Tidur (jam)</label><input id="set-sleep-target" type="number" value="8" class="input-field"></div>
      </div>
      <div><label class="form-label">⏰ Pengingat Minum Obat</label><input id="set-reminder-obat" type="time" value="07:00" class="input-field"></div>
    </div>
  </div>

  <div class="settings-section">
    <div class="settings-label">Notifikasi & Pengingat</div>
    <div class="glass-card">
      <div class="setting-row"><div class="sr-icon">💊</div><div class="sr-info"><div class="sr-label">Pengingat Minum Obat</div><div class="sr-desc">Notifikasi di jam yang kamu atur</div></div><label class="toggle"><input type="checkbox" id="set-notif-obat" checked><span class="ts"></span></label></div>
      <div class="setting-row"><div class="sr-icon">🌸</div><div class="sr-info"><div class="sr-label">Prediksi Siklus</div><div class="sr-desc">2 hari sebelum siklus baru</div></div><label class="toggle"><input type="checkbox" id="set-notif-siklus" checked><span class="ts"></span></label></div>
      <div class="setting-row"><div class="sr-icon">😴</div><div class="sr-info"><div class="sr-label">Pengingat Waktu Tidur</div><div class="sr-desc">30 mnt sebelum jam tidur target</div></div><label class="toggle"><input type="checkbox" id="set-notif-tidur" checked><span class="ts"></span></label></div>
      <div class="setting-row"><div class="sr-icon">🏆</div><div class="sr-info"><div class="sr-label">Update Goals</div><div class="sr-desc">Notif saat ada tantangan baru</div></div><label class="toggle"><input type="checkbox" id="set-notif-goals"><span class="ts"></span></label></div>
      <div class="setting-row"><div class="sr-icon">💧</div><div class="sr-info"><div class="sr-label">Pengingat Minum Air</div><div class="sr-desc">Setiap 2 jam sekali</div></div><label class="toggle"><input type="checkbox" checked><span class="ts"></span></label></div>
    </div>
  </div>

  <div class="settings-section">
    <div class="settings-label">Privasi & Keamanan</div>
    <div class="glass-card">
      <div class="setting-row clickable" onclick="openChangePIN()"><div class="sr-icon">🔒</div><div class="sr-info"><div class="sr-label">Ganti PIN / Password</div><div class="sr-desc">Terakhir diubah 3 bulan lalu</div></div><span class="sr-arrow">›</span></div>
      <div class="setting-row clickable" onclick="showToast('Data dibagikan ke dokter')"><div class="sr-icon">🔗</div><div class="sr-info"><div class="sr-label">Berbagi Data ke Dokter</div><div class="sr-desc">Dr. Siti Rahayu, Sp.PD</div></div><label class="toggle"><input type="checkbox" checked><span class="ts"></span></label></div>
    </div>
  </div>

  <div class="settings-section">
    <div class="settings-label">Tentang Aplikasi</div>
    <div class="glass-card">
      <div class="setting-row clickable" onclick="showToast('MediCare v3.0.0 — Terbaru!')"><div class="sr-icon">ℹ️</div><div class="sr-info"><div class="sr-label">Versi Aplikasi</div><div class="sr-desc">MediCare v3.0.0</div></div><span class="sr-arrow">›</span></div>
      <div class="setting-row clickable" onclick="showToast('Membuka Syarat & Ketentuan')"><div class="sr-icon">📄</div><div class="sr-info"><div class="sr-label">Syarat & Ketentuan</div></div><span class="sr-arrow">›</span></div>
      <div class="setting-row clickable" onclick="showToast('Buka kebijakan privasi')"><div class="sr-icon">🛡️</div><div class="sr-info"><div class="sr-label">Kebijakan Privasi</div></div><span class="sr-arrow">›</span></div>
    </div>
  </div>

  <button class="btn-primary w-full mb-12" onclick="saveSettings()">💾 Simpan Pengaturan</button>

  <div class="danger-zone mb-20">
    <div class="dz-title">⚠️ Zona Berbahaya</div>
    <div class="dz-desc">Tindakan ini tidak bisa dibatalkan.</div>
    <div style="display:flex;gap:10px">
      <button class="btn-soft amber sm" onclick="showToast('Data direset ke default')">🔄 Reset Data</button>
      <button class="btn-soft red sm" onclick="confirmDeleteAccount()">🗑️ Hapus Akun</button>
    </div>
  </div>

  <button class="btn-ghost w-full mb-20" onclick="showToast('Sampai jumpa! 👋')">🚪 Keluar dari Akun</button>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    loadSettings();
    document.getElementById('set-dob')?.addEventListener('input', liveUpdateProfile);
    document.getElementById('set-name')?.addEventListener('input', liveUpdateProfile);
    document.getElementById('set-gender')?.addEventListener('change', liveUpdateProfile);
    document.getElementById('set-email')?.addEventListener('input', liveUpdateProfile);
  });
</script>
@endpush
