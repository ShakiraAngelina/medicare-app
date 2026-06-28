<div class="modal-overlay" id="modal-add-jadwal">
  <div class="modal-box">
    <div class="modal-header"><span class="modal-title">📅 Tambah Jadwal</span><span class="modal-close" onclick="closeModal('modal-add-jadwal')">✕</span></div>
    <div class="form-group"><label class="form-label">Judul</label><input id="jadwal-title" type="text" class="input-field" placeholder="Kontrol Dr. Rahayu / Tes Darah..."></div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Tanggal</label><input id="jadwal-date" type="date" class="input-field"></div>
      <div class="form-group"><label class="form-label">Jam</label><input id="jadwal-time" type="time" class="input-field" value="09:00"></div>
    </div>
    <div class="form-group"><label class="form-label">Jenis</label>
      <select id="jadwal-type" class="input-field">
        <option value="kontrol">🏥 Kontrol Dokter</option>
        <option value="lab">🔬 Lab / Tes</option>
        <option value="konsultasi">💬 Konsultasi</option>
        <option value="lainnya">📌 Lainnya</option>
      </select>
    </div>
    <div class="form-group"><label class="form-label">Lokasi (opsional)</label><input id="jadwal-loc" type="text" class="input-field" placeholder="RS Dr. Cipto, Poli Dalam..."></div>
    <div style="display:flex;gap:10px;margin-top:4px">
      <button class="btn-ghost" style="flex:1" onclick="closeModal('modal-add-jadwal')">Batal</button>
      <button class="btn-primary" style="flex:1" onclick="saveJadwal()">Simpan</button>
    </div>
  </div>
</div>