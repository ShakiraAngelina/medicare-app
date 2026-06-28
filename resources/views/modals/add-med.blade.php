<div class="modal-overlay" id="modal-add-med">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">💊 Tambah Obat Baru</span><span class="modal-close" onclick="closeModal('modal-add-med')">✕</span></div>
    <div class="form-group"><label class="form-label">Nama Obat</label><input type="text" id="new-med-name" class="input-field" placeholder="Contoh: Metformin 500mg"></div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Kategori</label>
        <select id="new-med-cat" class="input-field">
          <option>🩺 Diabetes</option>
          <option>❤️ Tekanan Darah</option>
          <option>🌸 Kewanitaan</option>
          <option>💪 Suplemen</option>
          <option>🧴 Skincare/Topikal</option>
          <option>💊 Lainnya</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Dosis</label><input type="text" id="new-med-dose" class="input-field" placeholder="1 tablet"></div>
    </div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Waktu</label>
        <select id="new-med-time" class="input-field">
          <option>🌅 Pagi</option>
          <option>☀️ Siang</option>
          <option>🌙 Malam</option>
          <option>Sesuai kebutuhan</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Stok Awal</label><input type="number" id="new-med-stock" class="input-field" placeholder="30"></div>
    </div>
    <div class="form-group"><label class="form-label">Catatan (opsional)</label><input type="text" id="new-med-note" class="input-field" placeholder="Sesudah makan, hindari antasida..."></div>
    <div style="display:flex;gap:10px;margin-top:4px">
      <button class="btn-ghost" style="flex:1" onclick="closeModal('modal-add-med')">Batal</button>
      <button class="btn-primary" style="flex:1" onclick="saveNewMed()">Tambahkan</button>
    </div>
  </div>
</div>