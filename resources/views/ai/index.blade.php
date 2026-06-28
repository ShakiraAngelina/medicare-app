@extends('layouts.app')
@section('title','AI')
@section('page_title', 'Tanya MediAI 🤖')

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
  <span class="topbar-title">Tanya MediAI 🤖</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="page-header"><h1>🤖 Tanya MediAI</h1><p>Cek kondisi & tanya info kesehatan — asisten pintarmu!</p></div>

  <div class="ai-disclaimer mb-16">
    <div class="aidisc-icon">🛡️</div>
    <div class="aidisc-text">MediAI memberikan informasi kesehatan umum dan membantu cek gejalamu — <b>bukan diagnosa medis</b>. Untuk kondisi serius, selalu konsultasi ke dokter ya!</div>
  </div>

  <!-- Quick symptom check section -->
  <div class="ai-quick-check mb-16">
    <div class="aqc-title">🩺 Ada keluhan hari ini?</div>
    <div class="aqc-chips">
      <button class="aqc-chip" onclick="sendSymptomQ('Aku pusing dari tadi pagi, kira-kira kenapa ya dan apa yang perlu aku lakukan?')">😵 Pusing</button>
      <button class="aqc-chip" onclick="sendSymptomQ('Aku merasa lemas dan lelah banget hari ini. Apa penyebabnya dan apa yang bisa aku lakukan?')">😴 Lemas</button>
      <button class="aqc-chip" onclick="sendSymptomQ('Perutku mual dari tadi. Apa yang perlu aku lakukan dan kapan harus ke dokter?')">🤢 Mual</button>
      <button class="aqc-chip" onclick="sendSymptomQ('Gula darahku naik. Apa yang bisa aku lakukan sekarang untuk membantu menurunkannya?')">🩸 Gula Naik</button>
      <button class="aqc-chip" onclick="sendSymptomQ('Aku kram perut karena lagi menstruasi. Ada tips untuk meredakannya?')">🌸 Kram Haid</button>
      <button class="aqc-chip" onclick="sendSymptomQ('Kepalaku sakit. Ini bisa karena apa ya dan apa yang bisa aku lakukan?')">🤕 Sakit Kepala</button>
    </div>
  </div>

  <div class="gc-title mb-12">💬 Atau tanya langsung:</div>
  <div class="ai-suggestions mb-16">
    <button class="ai-sug-chip" onclick="sendSuggestedQ(this)">Apa itu HbA1c dan artinya?</button>
    <button class="ai-sug-chip" onclick="sendSuggestedQ(this)">Cara atur makan buat penderita diabetes</button>
    <button class="ai-sug-chip" onclick="sendSuggestedQ(this)">Kenapa gula darah naik setelah makan?</button>
    <button class="ai-sug-chip" onclick="sendSuggestedQ(this)">Tips olahraga saat menstruasi</button>
    <button class="ai-sug-chip" onclick="sendSuggestedQ(this)">Apa efek samping Metformin?</button>
    <button class="ai-sug-chip" onclick="sendSuggestedQ(this)">Makanan yang baik untuk tekanan darah</button>
    <button class="ai-sug-chip" onclick="sendSuggestedQ(this)">Jelaskan hasil lab darahku</button>
  </div>

  <div class="ai-chat-window" id="ai-chat-window">
    <div class="ai-msg bot">
      <div class="ai-avatar">🤖</div>
      <div class="ai-bubble">
        <p>Halo Siti! 👋 Aku MediAI, asisten info kesehatanmu.</p>
        <p>Aku bisa bantu kamu:</p>
        <ul>
          <li>Cek gejala yang kamu rasakan</li>
          <li>Menjelaskan hasil lab atau istilah medis</li>
          <li>Info tentang obat-obatan yang kamu konsumsi</li>
          <li>Tips gaya hidup sehat untuk kondisimu</li>
        </ul>
        <p>Tapi ingat ya — untuk keputusan medis, selalu andalkan doktermu! 💙</p>
        <p>Ada yang mau ditanyakan atau ada keluhan hari ini?</p>
      </div>
    </div>
  </div>

  <div class="ai-input-area">
    <textarea class="ai-input-field" id="ai-input" placeholder="Ketik pertanyaan atau ceritain keluhanmu..." rows="1" onkeydown="handleAiKey(event)" oninput="autoResize(this)"></textarea>
    <button class="ai-send-btn" onclick="sendAiMessage()" id="ai-send-btn">→</button>
  </div>
  <p style="font-size:11px;color:var(--muted);text-align:center;margin-top:8px">MediAI menggunakan AI — selalu verifikasi info penting ke dokter 🩺</p>
@endsection
