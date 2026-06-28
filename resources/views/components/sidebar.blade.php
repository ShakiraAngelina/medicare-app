<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">✦</div>
    <span class="logo-text">medi<span>care</span></span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-item {{ request()->is('/') ? 'active' : '' }}" onclick="window.location='/'"><span class="nav-icon">🏡</span><span>Home</span></div>
    <div class="nav-item {{ request()->is('obat') ? 'active' : '' }}" onclick="window.location='/obat'"><span class="nav-icon">💊</span><span>Obatku</span><span class="nav-badge">2</span></div>
    <div class="nav-item {{ request()->is('jadwal') ? 'active' : '' }}" onclick="window.location='/jadwal'"><span class="nav-icon">📅</span><span>Jadwal Kontrol</span></div>
    <div class="nav-item {{ request()->is('analisa') ? 'active' : '' }}" onclick="window.location='/analisa'"><span class="nav-icon">📊</span><span>Progress-ku</span></div>
    <div class="nav-item {{ request()->is('notifikasi') ? 'active' : '' }}" onclick="window.location='/notifikasi'"><span class="nav-icon">🔔</span><span>Notifikasi</span><span class="nav-badge" id="notif-badge-sidebar">3</span></div>
    <div class="nav-item {{ request()->is('ai') ? 'active' : '' }}" onclick="window.location='/ai'"><span class="nav-icon">🤖</span><span>Tanya MediAI</span></div>
    <div class="nav-section-label">Tubuh & Perasaan</div>
    <div class="nav-item {{ request()->is('siklus') ? 'active' : '' }}" onclick="window.location='/siklus'"><span class="nav-icon">🌸</span><span>Siklus</span></div>
    <div class="nav-item {{ request()->is('diet') ? 'active' : '' }}" onclick="window.location='/diet'"><span class="nav-icon">🔥</span><span>Diet & Gerak</span></div>
    <div class="nav-item {{ request()->is('sleep') ? 'active' : '' }}" onclick="window.location='/sleep'"><span class="nav-icon">😴</span><span>Tidurku</span></div>
    <div class="nav-item {{ request()->is('jurnal') ? 'active' : '' }}" onclick="window.location='/jurnal'"><span class="nav-icon">📓</span><span>Mood Journal</span></div>
    <div class="nav-section-label">Data & Info</div>
    <div class="nav-item {{ request()->is('gizi') ? 'active' : '' }}" onclick="window.location='/gizi'"><span class="nav-icon">🥗</span><span>Nutrisi & Hidrasi</span></div>
    <div class="nav-item {{ request()->is('lab') ? 'active' : '' }}" onclick="window.location='/lab'"><span class="nav-icon">🔬</span><span>Hasil Lab</span></div>
    <div class="nav-item {{ request()->is('goals') ? 'active' : '' }}" onclick="window.location='/goals'"><span class="nav-icon">🏆</span><span>Goals-ku</span></div>
    <div class="nav-divider"></div>
    <div class="nav-item {{ request()->is('settings') ? 'active' : '' }}" onclick="window.location='/settings'"><span class="nav-icon">⚙️</span><span>Pengaturan</span></div>
  </nav>
  <div class="sidebar-footer">
    <div class="user-pill" onclick="window.location='/settings'">
      <div class="avatar-glow">SR</div>
      <div>
        <div class="user-name">Siti Rahayu</div>
        <div class="user-role">🌸 Silver Health Hero</div>
      </div>
    </div>
  </div>
</aside>
