<div class="modal-overlay" id="modal-edit-goal">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">✏️ Edit Tantangan</span><span class="modal-close" onclick="closeModal('modal-edit-goal')">✕</span></div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Ikon</label><input id="edit-goal-icon" type="text" class="input-field" maxlength="2"></div>
      <div class="form-group"><label class="form-label">Reward (poin)</label><input id="edit-goal-reward" type="number" class="input-field"></div>
    </div>
    <div class="form-group"><label class="form-label">Nama</label><input id="edit-goal-name" type="text" class="input-field"></div>
    <div class="form-group"><label class="form-label">Deskripsi</label><input id="edit-goal-desc" type="text" class="input-field"></div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Target</label><input id="edit-goal-total" type="number" class="input-field"></div>
      <div class="form-group"><label class="form-label">Progress</label><input id="edit-goal-progress" type="number" class="input-field"></div>
    </div>
    <div style="display:flex;gap:8px;margin-top:8px">
      <button class="btn-soft red sm" onclick="deleteGoal()">🗑️ Hapus</button>
      <button class="btn-ghost sm" onclick="closeModal('modal-edit-goal')">Batal</button>
      <button class="btn-primary sm" style="flex:1" onclick="saveEditGoal()">💾 Simpan</button>
    </div>
  </div>
</div>