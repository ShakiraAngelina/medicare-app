@extends('layouts.app')
@section('title','Jurnal')
@section('page_title', 'Mood Journal 📓')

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
  <span class="topbar-title">Mood Journal 📓</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>📓 Mood Journal</h1><p>Tulis perasaanmu — gak ada judgment di sini 💙</p></div>

  <div class="mood-card mb-20">
    <div class="mood-card-title">Hari ini kamu ngerasa...</div>
    <div class="mood-emoji-big" id="mood-emoji-big">😕</div>
    <div class="mood-val-row">
      <div class="mood-big-num" id="mood-val">4</div>
      <div class="mood-big-lbl" id="mood-lbl">Kurang enak</div>
    </div>
    <div class="mood-scale-row">
      <div class="mood-seg active" style="background:#4ade80" onclick="setMoodLevel(1)"></div>
      <div class="mood-seg" style="background:#86efac" onclick="setMoodLevel(2)"></div>
      <div class="mood-seg" style="background:#a3e635" onclick="setMoodLevel(3)"></div>
      <div class="mood-seg" style="background:#fbbf24" onclick="setMoodLevel(4)"></div>
      <div class="mood-seg" style="background:#fb923c" onclick="setMoodLevel(5)"></div>
      <div class="mood-seg" style="background:#f87171" onclick="setMoodLevel(6)"></div>
      <div class="mood-seg" style="background:#ef4444" onclick="setMoodLevel(7)"></div>
      <div class="mood-seg" style="background:#dc2626" onclick="setMoodLevel(8)"></div>
      <div class="mood-seg" style="background:#b91c1c" onclick="setMoodLevel(9)"></div>
      <div class="mood-seg" style="background:#7f1d1d" onclick="setMoodLevel(10)"></div>
    </div>
    <div class="mood-scale-labels"><span>Luar biasa 😄</span><span>Hari berat 😭</span></div>
    <div class="mood-pattern-notice" id="mood-pattern-notice">
      🌸 Mood turun saat menstruasi itu sangat wajar! Hormon lagi berubah — coba istirahat cukup & ngemil yang enak ya 💕
    </div>
  </div>

  <div class="affirmation-tap" onclick="nextAffirmation()">
    <div class="aff-sparkle">✨</div>
    <div class="aff-text" id="jurnal-affirmation">Kamu udah lakuin yang terbaik hari ini.</div>
    <div class="aff-hint">Ketuk untuk kata-kata baru 💙</div>
  </div>

  <div class="jurnal-card mb-20">
    <div class="jc-date">✏️ Rabu, 25 Juni 2026</div>
    <textarea class="jurnal-textarea" placeholder="Cerita apa aja di sini — gejala baru, perasaan, atau hal yang mau kamu ingat..."></textarea>
    <div class="jc-bottom">
      <div>
        <div class="form-label mb-4">Ekspresi hari ini:</div>
        <div class="jmood-row">
          <div class="jmood-btn" onclick="selectJMood(this)">😄</div>
          <div class="jmood-btn selected" onclick="selectJMood(this)">🙂</div>
          <div class="jmood-btn" onclick="selectJMood(this)">😐</div>
          <div class="jmood-btn" onclick="selectJMood(this)">😔</div>
          <div class="jmood-btn" onclick="selectJMood(this)">😢</div>
        </div>
      </div>
      <button class="btn-soft purple" onclick="showToast('📓 Catatan tersimpan!')">Simpan</button>
    </div>
  </div>

  <div class="tag-row mb-20">
    <span class="tag-chip purple" onclick="showToast('Tag ditambahkan')">💊 Obat</span>
    <span class="tag-chip green" onclick="showToast('Tag ditambahkan')">🏃 Olahraga</span>
    <span class="tag-chip amber" onclick="showToast('Tag ditambahkan')">😴 Kurang Tidur</span>
    <span class="tag-chip pink" onclick="showToast('Tag ditambahkan')">🌸 Menstruasi</span>
    <span class="tag-chip teal" onclick="showToast('Tag ditambahkan')">🔥 Diet</span>
    <span class="tag-chip blue" onclick="showToast('Tag ditambahkan')">😊 Hari Baik</span>
    <span class="tag-chip" onclick="showToast('Tag ditambahkan')">🍫 Craving</span>
    <span class="tag-chip" onclick="showToast('Tag ditambahkan')">☕ Kafein</span>
  </div>

  <div class="glass-card mb-20" style="background:linear-gradient(135deg,var(--pastel-blue),#fff)">
    <div class="gc-title" style="color:var(--teal)">🌬️ Mau Rileks Sebentar? (4-7-8)</div>
    <div class="breathing-steps">
      <div class="bs-item"><span class="bs-num">1</span>Tarik napas lewat hidung — <b>4 detik</b></div>
      <div class="bs-item"><span class="bs-num">2</span>Tahan napas — <b>7 detik</b></div>
      <div class="bs-item"><span class="bs-num">3</span>Hembuskan perlahan — <b>8 detik</b></div>
    </div>
    <button class="btn-soft teal w-full mt-12" onclick="startBreathing()">▶ Mulai (4 kali)</button>
  </div>

  <div class="gc-title mb-12">Catatan Sebelumnya</div>
  <div class="entry-card"><div class="ec-header"><span class="ec-date">Sel, 24 Jun 2026</span><span>🙂</span></div><div class="ec-text">Hari ini lumayan. Obat pagi tidak terlupa. Kram sedikit berkurang. Jalan kaki 20 menit sore hari, badan lebih ringan.</div><div class="ec-tags"><span>💊 Obat</span><span>🌸 Mens</span><span>🔥 Diet</span></div></div>
  <div class="entry-card"><div class="ec-header"><span class="ec-date">Sen, 23 Jun 2026</span><span>😔</span></div><div class="ec-text">Menstruasi mulai hari ini. Kram cukup kuat pagi hari. Gula darah pagi 148 — sedikit lebih tinggi dari biasanya.</div><div class="ec-tags"><span>🌸 Mens</span><span>💊 Obat</span></div></div>
  <div class="entry-card"><div class="ec-header"><span class="ec-date">Min, 22 Jun 2026</span><span>😄</span></div><div class="ec-text">Weekend menyenangkan. Masak sendiri — tumis brokoli dan ayam panggang. Tidur 8 jam. Gula darah 128, terendah minggu ini! 🎉</div><div class="ec-tags"><span>🥗 Sehat</span><span>😴 Tidur Cukup</span></div></div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    setMoodLevel(4);
    const af = document.getElementById('jurnal-affirmation');
    if (af) af.textContent = 'Kamu udah lakuin yang terbaik hari ini.';
  });
</script>
@endpush
