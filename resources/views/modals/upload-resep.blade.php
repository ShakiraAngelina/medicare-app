<div class="modal-overlay" id="modal-upload-resep">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">📎 Upload Resep</span><span class="modal-close" onclick="closeModal('modal-upload-resep')">✕</span></div>
    <div class="upload-area" id="resep-upload-area" onclick="document.getElementById('resep-file-input').click()">
      <div class="ua-icon">📋</div>
      <div class="ua-text">Ketuk untuk pilih foto atau file</div>
      <div class="ua-sub">JPG, PNG, atau PDF · Maks 10MB</div>
      <input type="file" id="resep-file-input" accept="image/*,.pdf" style="display:none" onchange="handleResepUpload(event)">
    </div>
    <div id="resep-upload-preview" style="display:none"></div>
    <div class="form-group mt-12"><label class="form-label">Nama Dokter</label><input type="text" id="resep-doc-name" class="input-field" placeholder="Dr. Siti Rahayu, Sp.PD"></div>
    <div class="form-group"><label class="form-label">Tanggal Resep</label><input type="date" id="resep-date" class="input-field"></div>
    <div style="display:flex;gap:10px;margin-top:4px">
      <button class="btn-ghost" style="flex:1" onclick="closeModal('modal-upload-resep')">Batal</button>
      <button class="btn-primary" style="flex:1" onclick="saveResepUpload()">💾 Simpan</button>
    </div>
  </div>
</div>