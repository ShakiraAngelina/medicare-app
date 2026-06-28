<div class="modal-overlay" id="modal-upload-lab">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">🔬 Upload Hasil Lab</span><span class="modal-close" onclick="closeModal('modal-upload-lab')">✕</span></div>
    <div class="upload-area" id="lab-upload-area" onclick="document.getElementById('lab-file-input').click()">
      <div class="ua-icon">🔬</div>
      <div class="ua-text">Ketuk untuk pilih foto hasil lab</div>
      <div class="ua-sub">JPG, PNG, atau PDF · Maks 10MB</div>
      <input type="file" id="lab-file-input" accept="image/*,.pdf" style="display:none" onchange="handleLabUpload(event)">
    </div>
    <div id="lab-upload-preview" style="display:none"></div>
    <div class="form-group mt-12"><label class="form-label">Nama Lab / RS</label><input type="text" id="lab-place" class="input-field" placeholder="RS Dr. Cipto Mangunkusumo"></div>
    <div class="form-group"><label class="form-label">Tanggal Pemeriksaan</label><input type="date" id="lab-date" class="input-field"></div>
    <div style="display:flex;gap:10px;margin-top:4px">
      <button class="btn-ghost" style="flex:1" onclick="closeModal('modal-upload-lab')">Batal</button>
      <button class="btn-primary" style="flex:1" onclick="saveLabUpload()">💾 Simpan</button>
    </div>
  </div>
</div>