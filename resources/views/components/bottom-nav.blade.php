<nav class="bottom-nav">
  <a class="bn-item {{ request()->is('/') ? 'active' : '' }}" href="/"><span class="bn-icon">🏡</span><span>Home</span></a>
  <a class="bn-item {{ request()->is('obat') ? 'active' : '' }}" href="/obat"><span class="bn-icon">💊</span><span>Obat</span></a>
  <a class="bn-item {{ request()->is('siklus') ? 'active' : '' }}" href="/siklus"><span class="bn-icon">🌸</span><span>Siklus</span></a>
  <a class="bn-item {{ request()->is('jurnal') ? 'active' : '' }}" href="/jurnal"><span class="bn-icon">📓</span><span>Jurnal</span></a>
  <a class="bn-item {{ request()->is('ai') ? 'active' : '' }}" href="/ai"><span class="bn-icon">🤖</span><span>MediAI</span></a>
</nav>
