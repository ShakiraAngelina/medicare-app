<div class="modal-overlay" id="modal-change-pin">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">🔒 Ganti PIN</span><span class="modal-close" onclick="closeModal('modal-change-pin')">✕</span></div>
    <div class="form-group"><label class="form-label">PIN Lama</label><input type="password" id="old-pin" class="input-field" placeholder="••••" maxlength="6"></div>
    <div class="form-group"><label class="form-label">PIN Baru</label><input type="password" id="new-pin" class="input-field" placeholder="••••" maxlength="6"></div>
    <div class="form-group"><label class="form-label">Konfirmasi PIN Baru</label><input type="password" id="confirm-pin" class="input-field" placeholder="••••" maxlength="6"></div>
    <div style="display:flex;gap:10px;margin-top:4px">
      <button class="btn-ghost" style="flex:1" onclick="closeModal('modal-change-pin')">Batal</button>
      <button class="btn-primary" style="flex:1" onclick="saveNewPIN()">💾 Ganti PIN</button>
    </div>
  </div>
</div>