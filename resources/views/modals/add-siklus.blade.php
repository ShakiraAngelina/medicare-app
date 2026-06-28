<div class="modal-overlay" id="modal-add-cycle">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">🌸 Catat Siklus Baru</span><span class="modal-close" onclick="closeModal('modal-add-cycle')">✕</span></div>
    <div class="form-group"><label class="form-label">Tanggal Pertama Menstruasi</label><input id="new-cycle-date" type="date" class="input-field"></div>
    <div class="form-group"><label class="form-label">Durasi Haid (hari)</label><input id="new-cycle-duration" type="number" value="5" min="1" max="10" class="input-field"></div>
    <div class="form-group"><label class="form-label">Catatan (opsional)</label><input id="new-cycle-note" type="text" class="input-field" placeholder="kram ringan, durasi lebih pendek..."></div>
    <div style="margin-bottom:12px"><label style="display:flex;align-items:center;gap:10px;font-size:13px;cursor:pointer"><input type="checkbox" id="new-cycle-irreg" style="accent-color:var(--rose)"> Siklus ini tidak teratur</label></div>
    <div class="tip-inline mb-12">💡 Siklus tidak teratur? Itu normal! Stres, berat badan, dan kondisi kesehatan bisa mempengaruhi.</div>
    <div style="display:flex;gap:10px">
      <button class="btn-ghost" style="flex:1" onclick="closeModal('modal-add-cycle')">Batal</button>
      <button class="btn-primary" style="flex:1;background:var(--rose)" onclick="saveNewCycle()">💾 Simpan</button>
    </div>
  </div>
</div>