@extends('layouts.app')
@section('title','Goals')
@section('page_title', 'Goals-ku 🏆')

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
  <span class="topbar-title">Goals-ku 🏆</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>🏆 Goals-ku</h1><p>Kumpulkan poin & raih badge kesehatanmu!</p></div>
  <div class="goals-hero-card mb-20">
    <div class="ghc-label">⭐ Total Poin</div>
    <div class="ghc-points" id="goals-points">1.240</div>
    <div class="ghc-lbl">poin terkumpul</div>
    <div class="ghc-level">🥈 Silver Health Hero</div>
  </div>

  <div class="glass-card mb-16">
    <div class="level-row"><span class="level-name">🥈 Silver → 🥇 Gold Champion</span></div>
    <div class="level-xp"><span>1.240 XP</span><span>Target: 2.000 XP</span></div>
    <div class="prog-track mb-8"><div class="prog-fill orange-fill" style="width:62%"></div></div>
    <p style="font-size:12px;color:var(--muted)">760 XP lagi untuk naik level!</p>
  </div>

  <div class="goals-section-header">
    <span>Tantangan Harian</span>
    <button class="btn-soft amber sm" onclick="openAddGoal()">＋ Buat Tantangan</button>
  </div>
  <div id="goals-list-daily"></div>

  <div class="goals-section-header mt-16"><span>Tantangan Mingguan</span></div>
  <div id="goals-list-weekly"></div>

  <div class="glass-card mt-20 mb-16">
    <div class="gc-title">🔥 Streak 14 Hari</div>
    <div class="streak-cal">
      <div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot done"></div>
      <div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot miss"></div><div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot done"></div><div class="sc-dot today"></div>
    </div>
    <div class="streak-legend"><span><i class="sl-dot" style="background:var(--green)"></i>Selesai</span><span><i class="sl-dot" style="background:var(--orange)"></i>Hari ini</span><span><i class="sl-dot" style="background:#fca5a5"></i>Terlewat</span></div>
  </div>

  <div class="gc-title mb-12">🏅 Badge Koleksiku</div>
  <div class="badge-grid">
    <div class="badge-item earned"><div class="bi-icon">🔥</div><div class="bi-name">7-Day Streak</div></div>
    <div class="badge-item earned"><div class="bi-icon">💊</div><div class="bi-name">Med Master</div></div>
    <div class="badge-item earned"><div class="bi-icon">🥗</div><div class="bi-name">Diet Starter</div></div>
    <div class="badge-item earned"><div class="bi-icon">💧</div><div class="bi-name">Hydrated</div></div>
    <div class="badge-item locked"><div class="bi-icon">🏆</div><div class="bi-name">Gold Hero</div></div>
    <div class="badge-item locked"><div class="bi-icon">💪</div><div class="bi-name">Fit Month</div></div>
    <div class="badge-item locked"><div class="bi-icon">🧠</div><div class="bi-name">Zen Master</div></div>
    <div class="badge-item locked"><div class="bi-icon">😴</div><div class="bi-name">Sleep Pro</div></div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    renderGoals();
  });
</script>
@endpush
