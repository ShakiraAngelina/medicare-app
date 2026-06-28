<div class="modal-overlay" id="modal-edit-med">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">✏️ Edit Obat</span><span class="modal-close" onclick="closeModal('modal-edit-med')">✕</span></div>
    <div class="form-group"><label class="form-label">Nama Obat</label><input type="text" id="edit-med-name" class="input-field"></div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Dosis</label><input type="text" id="edit-med-dose" class="input-field"></div>
      <div class="form-group"><label class="form-label">Stok</label><input type="number" id="edit-med-stock" class="input-field"></div>
    </div>
    <div class="form-group"><label class="form-label">Catatan</label><input type="text" id="edit-med-note" class="input-field"></div>
    <div style="display:flex;gap:8px;margin-top:4px">
      <button class="btn-soft red sm" onclick="deleteMed()">🗑️ Hapus</button>
      <button class="btn-ghost sm" onclick="closeModal('modal-edit-med')">Batal</button>
      <button class="btn-primary sm" style="flex:1" onclick="saveEditMed()">💾 Simpan</button>
    </div>
  </div>
</div>