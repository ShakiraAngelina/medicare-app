<div class="modal-overlay" id="modal-add-goal">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">🏆 Buat Tantangan Baru</span><span class="modal-close" onclick="closeModal('modal-add-goal')">✕</span></div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Ikon</label><input id="new-goal-icon" type="text" value="⭐" class="input-field" maxlength="2"></div>
      <div class="form-group"><label class="form-label">Kategori</label>
        <select id="new-goal-cat" class="input-field"><option value="daily">Harian</option><option value="weekly">Mingguan</option></select>
      </div>
    </div>
    <div class="form-group"><label class="form-label">Nama Tantangan</label><input id="new-goal-name" type="text" class="input-field" placeholder="Minum air putih 2L"></div>
    <div class="form-group"><label class="form-label">Deskripsi</label><input id="new-goal-desc" type="text" class="input-field" placeholder="Detail tantanganmu..."></div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Target</label><input id="new-goal-total" type="number" value="1" min="1" class="input-field"></div>
      <div class="form-group"><label class="form-label">Reward (poin)</label><input id="new-goal-reward" type="number" value="30" class="input-field"></div>
    </div>
    <div style="display:flex;gap:10px;margin-top:4px">
      <button class="btn-ghost" style="flex:1" onclick="closeModal('modal-add-goal')">Batal</button>
      <button class="btn-primary" style="flex:1;background:var(--orange)" onclick="saveNewGoal()">Tambahkan</button>
    </div>
  </div>
</div>