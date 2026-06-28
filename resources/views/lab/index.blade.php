@extends('layouts.app')
@section('title','Lab')
@section('page_title', 'Hasil Lab 🔬')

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
  <span class="topbar-title">Hasil Lab 🔬</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>🔬 Hasil Lab</h1><p>Simpan & lihat hasil pemeriksaanmu</p></div>

  <!-- Simplified header — no jargon -->
  <div class="lab-hero-card mb-16">
    <div class="lhc-title">Pemeriksaan Terakhir</div>
    <div class="lhc-sub">Jum, 28 Maret 2026 · RS Dr. Cipto Mangunkusumo</div>
    <div class="lhc-summary">
      <div class="lhs-item"><b>14</b><span>Total Tes</span></div>
      <div class="lhs-item"><b>10</b><span>Normal ✅</span></div>
      <div class="lhs-item" style="color:#fcd34d"><b>3</b><span>Perlu Pantau</span></div>
      <div class="lhs-item" style="color:#f87171"><b>1</b><span>Diskusi Dokter</span></div>
    </div>
  </div>

  <!-- Friendly reminder — replaces clinical disclaimer -->
  <div class="lab-friendly-banner mb-16">
    <div class="lfb-icon">💡</div>
    <div class="lfb-text">
      <b>Catatan singkat:</b> Angka di sini hanyalah catatan pribadimu, bukan diagnosa. Kalau ada yang bikin penasaran atau khawatir, tanya doktermu atau langsung chat MediAI ya!
      <button class="lfb-ai-btn" onclick="navigate('ai');setTimeout(()=>{ document.getElementById('ai-input').value='Tolong jelaskan hasil lab darahku secara sederhana'; sendAiMessage(); },300)">🤖 Tanya MediAI →</button>
    </div>
  </div>

  <!-- Simplified Lab Rows -->
  <div class="lab-section-title">🩸 Darah</div>

  <div class="lab-simple-card normal">
    <div class="lsc-left">
      <div class="lsc-name">Hemoglobin (Hb)</div>
      <div class="lsc-note">Protein pembawa oksigen dalam darah</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val normal-val">12.8 <span>g/dL</span></div>
      <div class="lsc-badge ok">✅ Normal</div>
    </div>
  </div>

  <div class="lab-simple-card warning">
    <div class="lsc-left">
      <div class="lsc-name">Zat Besi (Ferritin)</div>
      <div class="lsc-note">Cadangan zat besi dalam tubuh</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val warn-val">11.2 <span>ng/mL</span></div>
      <div class="lsc-badge warn">⚠️ Agak Rendah</div>
    </div>
    <div class="lsc-tip">💡 Perbanyak bayam, daging merah, dan kacang-kacangan. Diskusi ke dokter di kontrol berikutnya ya!</div>
  </div>

  <div class="lab-simple-card normal">
    <div class="lsc-left">
      <div class="lsc-name">Trombosit</div>
      <div class="lsc-note">Sel pembekuan darah</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val normal-val">287.000 <span>/µL</span></div>
      <div class="lsc-badge ok">✅ Normal</div>
    </div>
  </div>

  <div class="lab-section-title mt-16">🍭 Gula Darah</div>

  <div class="lab-simple-card critical">
    <div class="lsc-left">
      <div class="lsc-name">HbA1c</div>
      <div class="lsc-note">Rata-rata gula darah 3 bulan terakhir</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val crit-val">7.2 <span>%</span></div>
      <div class="lsc-badge crit">🔴 Diskusi Dokter</div>
    </div>
    <div class="lsc-tip">💬 Target dokter biasanya di bawah 7%. Angka ini sedikit di atasnya — pastikan bahas ini di kontrol 30 Juni!</div>
  </div>

  <div class="lab-simple-card warning">
    <div class="lsc-left">
      <div class="lsc-name">Gula Darah Puasa</div>
      <div class="lsc-note">Kadar gula saat perut kosong</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val warn-val">142 <span>mg/dL</span></div>
      <div class="lsc-badge warn">⚠️ Perlu Pantau</div>
    </div>
    <div class="lsc-tip">💡 Angka normal di bawah 100. Terus jaga pola makan dan minum Metformin rutin ya!</div>
  </div>

  <div class="lab-section-title mt-16">💛 Kolesterol</div>

  <div class="lab-simple-card normal">
    <div class="lsc-left">
      <div class="lsc-name">Total Kolesterol</div>
      <div class="lsc-note">Lemak total dalam darah</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val normal-val">182 <span>mg/dL</span></div>
      <div class="lsc-badge ok">✅ Normal</div>
    </div>
  </div>

  <div class="lab-simple-card normal">
    <div class="lsc-left">
      <div class="lsc-name">HDL (Kolesterol Baik)</div>
      <div class="lsc-note">Membersihkan kolesterol jahat</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val normal-val">58 <span>mg/dL</span></div>
      <div class="lsc-badge ok">✅ Bagus!</div>
    </div>
  </div>

  <div class="lab-simple-card warning">
    <div class="lsc-left">
      <div class="lsc-name">LDL (Kolesterol Jahat)</div>
      <div class="lsc-note">Bisa menumpuk di pembuluh darah</div>
    </div>
    <div class="lsc-right">
      <div class="lsc-val warn-val">108 <span>mg/dL</span></div>
      <div class="lsc-badge warn">⚠️ Perlu Pantau</div>
    </div>
    <div class="lsc-tip">💡 Kurangi gorengan dan makanan berlemak. Target untuk penderita diabetes di bawah 100 ya!</div>
  </div>

  <div class="glass-card mt-20 mb-16" style="background:linear-gradient(135deg,var(--pastel-purple),rgba(255,255,255,.8));border-color:#ddd6fe">
    <div class="gc-title" style="color:var(--purple-d)">🤖 Mau penjelasan lebih lanjut?</div>
    <p style="font-size:13.5px;color:var(--ink-2);line-height:1.6;margin-bottom:12px">Tanyakan langsung ke MediAI — asisten AI-mu yang bisa jelasin hasil lab dengan bahasa yang mudah dipahami!</p>
    <button class="btn-primary w-full" onclick="navigate('ai');setTimeout(()=>{ document.getElementById('ai-input').value='Tolong jelaskan hasil lab darahku secara sederhana dan apa yang perlu aku lakukan'; sendAiMessage(); },300)">🤖 Tanya MediAI tentang hasil labku</button>
  </div>

  <div style="display:flex;gap:10px;margin-bottom:16px">
    <button class="btn-ghost" style="flex:1" onclick="openUploadLab()">📎 Upload Hasil Lab</button>
    <button class="btn-soft teal" style="flex:1" onclick="showToast('Laporan PDF disiapkan...')">📄 Unduh PDF</button>
  </div>
@endsection
