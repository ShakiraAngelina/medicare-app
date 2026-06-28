/* ═══════════════════════════════════════════════════════════
   MediCare v3.1 — app.js
   ═══════════════════════════════════════════════════════════ */

/* ─── PAGE NAMES ────────────────────────────────────────── */
const PAGE_NAMES = {
  dashboard:  'Home ✨',
  obat:       'Obatku 💊',
  jadwal:     'Jadwal Kontrol 📅',
  analisa:    'Progress-ku 📊',
  notifikasi: 'Notifikasi 🔔',
  siklus:     'Siklus-ku 🌸',
  diet:       'Diet & Gerak 🔥',
  sleep:      'Tidurku 😴',
  jurnal:     'Mood Journal 📓',
  gizi:       'Nutrisi & Hidrasi 🥗',
  lab:        'Hasil Lab 🔬',
  goals:      'Goals-ku 🏆',
  ai:         'Tanya MediAI 🤖',
  settings:   'Pengaturan ⚙️',
};

const BOTTOM_NAV_PAGES = ['dashboard','obat','siklus','jurnal','ai'];

/* ─── NAVIGATE ──────────────────────────────────────────── */
function navigate(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item[data-page]').forEach(n => n.classList.remove('active'));
  document.querySelectorAll('.bn-item[data-page]').forEach(n => n.classList.remove('active'));

  const pageEl = document.getElementById('page-' + page);
  if (pageEl) pageEl.classList.add('active');

  const titleEl = document.getElementById('topbar-title');
  if (titleEl) titleEl.textContent = PAGE_NAMES[page] || page;

  document.querySelectorAll(`.nav-item[data-page="${page}"]`).forEach(i => i.classList.add('active'));

  const bnIdx = BOTTOM_NAV_PAGES.indexOf(page);
  if (bnIdx >= 0) {
    const bnItems = document.querySelectorAll('.bn-item[data-page]');
    if (bnItems[bnIdx]) bnItems[bnIdx].classList.add('active');
  }

  window.scrollTo({ top: 0, behavior: 'smooth' });
  closeSidebar();
}

/* ─── SIDEBAR MOBILE ────────────────────────────────────── */
function toggleSidebar() {
  document.getElementById('sidebar')?.classList.toggle('open');
  document.getElementById('sidebar-overlay')?.classList.toggle('open');
}
function closeSidebar() {
  document.getElementById('sidebar')?.classList.remove('open');
  document.getElementById('sidebar-overlay')?.classList.remove('open');
}

/* ─── TOAST ─────────────────────────────────────────────── */
let _toastTimer;
function showToast(msg) {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(_toastTimer);
  _toastTimer = setTimeout(() => t.classList.remove('show'), 2800);
}

/* ─── MODAL ─────────────────────────────────────────────── */
function openModal(id)  { document.getElementById(id)?.classList.add('modal-open'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('modal-open'); }
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay'))
    document.querySelectorAll('.modal-overlay.modal-open').forEach(m => m.classList.remove('modal-open'));
});

/* ═══════════════════════════════════════════════════════════
   DASHBOARD
   ═══════════════════════════════════════════════════════════ */
function toggleDashMed(id, btn) {
  const row = document.getElementById(id);
  const chk = btn.classList.contains('checked');
  btn.classList.toggle('checked', !chk);
  btn.textContent = chk ? '○' : '✓';
  row?.classList.toggle('done', !chk);
  showToast(chk ? 'Dibatalkan' : '✓ Obat dicatat!');
}

/* ═══════════════════════════════════════════════════════════
   OBAT — Full functionality
   ═══════════════════════════════════════════════════════════ */
let obatCount = 3;

// Master data obat
let medData = {
  oc1: { name:'Metformin 500mg', cat:'🩺 Diabetes', dose:'1 tablet', waktu:'pagi', time:'07:00', note:'Sesudah Sarapan', stock:9, warn:true, color:'var(--pastel-blue)' },
  oc2: { name:'Asam Folat 400mcg', cat:'🌸 Suplemen', dose:'1 tablet', waktu:'pagi', time:'07:00', note:'Pagi', stock:30, warn:false, color:'var(--pastel-pink)' },
  oc3: { name:'Metformin 500mg', cat:'🩺 Diabetes', dose:'1 tablet', waktu:'siang', time:'12:00', note:'Sesudah Makan Siang', stock:9, warn:true, color:'var(--pastel-amber)' },
  oc4: { name:'Amlodipine 5mg', cat:'❤️ Tekanan Darah', dose:'1 tablet', waktu:'malam', time:'20:00', note:'Sebelum Tidur', stock:20, warn:false, color:'var(--pastel-purple)' },
  oc5: { name:'Vitamin D3 1000 IU', cat:'💪 Suplemen', dose:'1 kapsul', waktu:'malam', time:'20:00', note:'Malam bersama makan', stock:15, warn:false, color:'var(--pastel-green)' },
};

let currentEditMedId = null;
let medChecked = { oc1:true, oc2:true, oc3:false, oc4:false, oc5:false };

function toggleObat(id, btn) {
  const card = document.getElementById(id);
  const checked = btn.classList.contains('checked');
  btn.classList.toggle('checked', !checked);
  btn.textContent = checked ? '○' : '✓';
  card?.classList.toggle('done-card', !checked);
  medChecked[id] = !checked;
  obatCount = Object.values(medChecked).filter(Boolean).length;
  const total = Object.keys(medChecked).length;
  const pct = Math.round((obatCount / total) * 100);
  const pe = document.getElementById('obat-pct-badge');
  const be = document.getElementById('obat-bar');
  if (pe) pe.textContent = pct + '%';
  if (be) be.style.width = pct + '%';
  showToast(checked ? 'Dibatalkan' : '✓ Obat dicatat!');
}

function switchObatView(btn, waktu) {
  document.querySelectorAll('#page-obat .tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.time-group[data-waktu]').forEach(g => {
    g.style.display = (waktu === 'semua' || g.dataset.waktu === waktu) ? 'block' : 'none';
  });
}

function openMedDetail(id) {
  const med = medData[id];
  if (!med) return;
  currentEditMedId = id;
  document.getElementById('med-detail-title').textContent = '💊 ' + med.name;
  document.getElementById('med-detail-body').innerHTML = `
    <div style="display:flex;flex-direction:column;gap:12px">
      <div style="padding:14px;border-radius:var(--r-md);background:var(--pastel-purple)">
        <div style="font-size:11px;font-weight:700;color:var(--purple-d);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Kategori</div>
        <div style="font-size:14px;font-weight:700">${med.cat}</div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
        <div style="padding:12px;border-radius:var(--r-sm);background:var(--pastel-blue);text-align:center">
          <div style="font-size:11px;color:var(--blue-d);font-weight:700;margin-bottom:3px">Dosis</div>
          <div style="font-size:15px;font-weight:800;color:var(--blue-d)">${med.dose}</div>
        </div>
        <div style="padding:12px;border-radius:var(--r-sm);background:${med.warn?'var(--pastel-amber)':'var(--pastel-green)'};text-align:center">
          <div style="font-size:11px;color:${med.warn?'var(--amber-d)':'var(--green-d)'};font-weight:700;margin-bottom:3px">Stok</div>
          <div style="font-size:15px;font-weight:800;color:${med.warn?'var(--amber-d)':'var(--green-d)'}">
            ${med.stock} tablet ${med.warn?'⚠️':'✓'}
          </div>
        </div>
      </div>
      <div style="padding:14px;border-radius:var(--r-md);background:var(--bg);border:1.5px solid var(--line)">
        <div style="font-size:11px;font-weight:700;color:var(--muted);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Waktu Minum</div>
        <div style="font-size:14px;font-weight:600">${med.note} · ${med.time}</div>
      </div>
    </div>`;
  openModal('modal-med-detail');
}

function editCurrentMed() {
  closeModal('modal-med-detail');
  if (!currentEditMedId) return;
  const med = medData[currentEditMedId];
  document.getElementById('edit-med-name').value  = med.name;
  document.getElementById('edit-med-dose').value  = med.dose;
  document.getElementById('edit-med-stock').value = med.stock;
  document.getElementById('edit-med-note').value  = med.note;
  openModal('modal-edit-med');
}

function saveEditMed() {
  if (!currentEditMedId) return;
  const med = medData[currentEditMedId];
  const newName  = document.getElementById('edit-med-name')?.value?.trim();
  const newDose  = document.getElementById('edit-med-dose')?.value?.trim();
  const newStock = parseInt(document.getElementById('edit-med-stock')?.value);
  const newNote  = document.getElementById('edit-med-note')?.value?.trim();
  if (!newName) { showToast('⚠️ Nama obat tidak boleh kosong!'); return; }
  med.name  = newName || med.name;
  med.dose  = newDose || med.dose;
  med.stock = isNaN(newStock) ? med.stock : newStock;
  med.note  = newNote || med.note;
  med.warn  = med.stock <= 10;
  closeModal('modal-edit-med');
  refreshObatList();
  showToast('✓ Obat berhasil diperbarui!');
}

function deleteMed() {
  if (!currentEditMedId) return;
  if (!confirm(`Hapus ${medData[currentEditMedId]?.name}?`)) return;
  delete medData[currentEditMedId];
  delete medChecked[currentEditMedId];
  closeModal('modal-edit-med');
  refreshObatList();
  showToast('Obat dihapus');
}

function refreshObatList() {
  // Rebuild the obat list cards from medData
  const groups = { pagi: [], siang: [], malam: [] };
  Object.entries(medData).forEach(([id, med]) => {
    if (groups[med.waktu]) groups[med.waktu].push({ id, ...med });
  });
  const list = document.getElementById('obat-list');
  if (!list) return;
  const timeLabels = { pagi:'🌅 Pagi', siang:'☀️ Siang', malam:'🌙 Malam' };
  const timeColors = { pagi:'var(--amber)', siang:'var(--blue)', malam:'var(--purple)' };
  list.innerHTML = Object.entries(groups).filter(([,meds]) => meds.length).map(([waktu, meds]) => `
    <div class="time-group" data-waktu="${waktu}">
      <div class="time-label-row">
        <span class="time-dot" style="background:${timeColors[waktu]}"></span>
        <b>${timeLabels[waktu]} — ${meds[0].time}</b>
      </div>
      ${meds.map(med => `
        <div class="med-card-new ${medChecked[med.id]?'done-card':''}" id="${med.id}" onclick="openMedDetail('${med.id}')">
          <div class="mcn-left">
            <div class="mcn-icon" style="background:${med.color}">💊</div>
            <div class="mcn-info">
              <div class="mcn-name">${med.name}</div>
              <div class="mcn-cat">${med.cat} · ${med.note}</div>
              ${med.warn ? `<div class="mcn-stock"><span class="stock-warn">⚠️ Stok: ${med.stock} tablet</span></div>` :
                `<div class="mcn-stock" style="color:var(--green)">✓ Stok aman: ${med.stock} tablet</div>`}
            </div>
          </div>
          <button class="done-check ${medChecked[med.id]?'checked':''}"
            onclick="event.stopPropagation();toggleObat('${med.id}',this)">
            ${medChecked[med.id]?'✓':'○'}
          </button>
        </div>
      `).join('')}
    </div>
  `).join('');
}

function openAddMedModal() {
  ['new-med-name','new-med-dose','new-med-stock','new-med-note'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.value = '';
  });
  openModal('modal-add-med');
}

function saveNewMed() {
  const name  = document.getElementById('new-med-name')?.value?.trim();
  const dose  = document.getElementById('new-med-dose')?.value?.trim() || '1 tablet';
  const waktu = document.getElementById('new-med-time')?.value || 'pagi';
  const stock = parseInt(document.getElementById('new-med-stock')?.value) || 30;
  const note  = document.getElementById('new-med-note')?.value?.trim() || '';
  const cat   = document.getElementById('new-med-cat')?.value || '💊 Lainnya';
  if (!name) { showToast('⚠️ Isi nama obat dulu ya!'); return; }
  const id = 'oc' + Date.now();
  const waktuMap = { '🌅 Pagi':'pagi', '☀️ Siang':'siang', '🌙 Malam':'malam', 'Sesuai kebutuhan':'pagi' };
  const timeMap  = { pagi:'07:00', siang:'12:00', malam:'20:00' };
  const w = waktuMap[waktu] || 'pagi';
  medData[id] = { name, cat, dose, waktu: w, time: timeMap[w], note, stock, warn: stock <= 10, color:'var(--pastel-blue)' };
  medChecked[id] = false;
  closeModal('modal-add-med');
  refreshObatList();
  showToast('💊 ' + name + ' berhasil ditambahkan!');
}

// Resep data
let resepData = [
  { id: 0, doc:'Dr. Siti Rahayu, Sp.PD', date:'2026-03-28', meds:['Metformin 500mg', 'Amlodipine 5mg', 'Asam Folat 400mcg'], note:'Kontrol bulan depan' }
];

function openResepDetail(idx) {
  const r = resepData[idx];
  if (!r) return;
  document.getElementById('resep-detail-title').textContent = '📋 Resep ' + r.doc;
  document.getElementById('resep-detail-body').innerHTML = `
    <div style="margin-bottom:14px">
      <div style="font-size:12px;color:var(--muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:.05em;font-weight:700">Tanggal</div>
      <div style="font-size:14px;font-weight:600">${new Date(r.date).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</div>
    </div>
    <div style="margin-bottom:14px">
      <div style="font-size:12px;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:.05em;font-weight:700">Obat yang diresepkan</div>
      ${r.meds.map(m => `<div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:var(--pastel-purple);border-radius:var(--r-sm);margin-bottom:6px;font-size:13px;font-weight:600">💊 ${m}</div>`).join('')}
    </div>
    ${r.note ? `<div style="background:var(--pastel-amber);border-radius:var(--r-sm);padding:12px;font-size:13px;color:var(--amber-d)">📝 ${r.note}</div>` : ''}`;
  openModal('modal-resep-detail');
}

function editResep(idx) {
  const r = resepData[idx];
  if (!r) return;
  document.getElementById('resep-doc-name').value = r.doc;
  document.getElementById('resep-date').value     = r.date;
  openModal('modal-upload-resep');
}

function openUploadResep() {
  document.getElementById('resep-doc-name').value = '';
  document.getElementById('resep-date').value = '';
  document.getElementById('resep-upload-preview').style.display = 'none';
  openModal('modal-upload-resep');
}

function handleResepUpload(event) {
  const file = event.target.files[0];
  if (!file) return;
  const preview = document.getElementById('resep-upload-preview');
  if (file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = e => {
      preview.innerHTML = `<img src="${e.target.result}" class="upload-preview-img" alt="Preview resep">`;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  } else {
    preview.innerHTML = `<div style="padding:12px;background:var(--pastel-purple);border-radius:var(--r-sm);font-size:13px;font-weight:600;margin-top:8px">📄 ${file.name}</div>`;
    preview.style.display = 'block';
  }
  showToast('📎 File berhasil dipilih!');
}

function saveResepUpload() {
  const doc  = document.getElementById('resep-doc-name')?.value?.trim();
  const date = document.getElementById('resep-date')?.value;
  if (!doc || !date) { showToast('⚠️ Isi nama dokter dan tanggal dulu ya!'); return; }
  const newResep = { id: resepData.length, doc, date, meds: [], note: '' };
  resepData.unshift(newResep);
  closeModal('modal-upload-resep');
  renderResepList();
  showToast('✓ Resep berhasil disimpan!');
}

function renderResepList() {
  const list = document.getElementById('resep-list');
  if (!list) return;
  list.innerHTML = resepData.map((r, i) => `
    <div class="resep-card" onclick="openResepDetail(${i})">
      <div class="resep-icon">📋</div>
      <div style="flex:1">
        <div style="font-weight:700">${r.doc}</div>
        <div style="font-size:12px;color:var(--muted)">${new Date(r.date).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})} · ${r.meds.length || 0} obat</div>
      </div>
      <div class="resep-actions">
        <button class="btn-ghost sm" onclick="event.stopPropagation();editResep(${i})">✏️ Edit</button>
        <span style="color:var(--muted)">›</span>
      </div>
    </div>
  `).join('');
}

/* ═══════════════════════════════════════════════════════════
   JADWAL
   ═══════════════════════════════════════════════════════════ */
let calState = { year: 2026, month: 5 };
const jadwalEvents = [
  { date:'2026-06-30', title:'Kontrol Dr. Siti Rahayu', time:'09:30', type:'kontrol', loc:'RSCM Poli Dalam' },
  { date:'2026-07-15', title:'Tes Darah (HbA1c)', time:'07:00', type:'lab', loc:'Lab RSCM' },
];

function buildJadwalCalendar() {
  const cal   = document.getElementById('jadwal-cal');
  if (!cal) return;
  const y = calState.year, m = calState.month;
  const label = document.getElementById('cal-month-label');
  if (label) label.textContent = new Date(y,m,1).toLocaleDateString('id-ID',{month:'long',year:'numeric'});
  cal.innerHTML = '';
  ['Min','Sen','Sel','Rab','Kam','Jum','Sab'].forEach(d => {
    const h = document.createElement('div'); h.className = 'cal-header'; h.textContent = d; cal.appendChild(h);
  });
  const firstDay = new Date(y,m,1).getDay();
  for (let i=0;i<firstDay;i++) { const e=document.createElement('div'); e.className='cal-day empty'; cal.appendChild(e); }
  const daysInMonth = new Date(y,m+1,0).getDate();
  const today = new Date();
  const isCurrentMonth = (today.getFullYear()===y && today.getMonth()===m);
  for (let d=1;d<=daysInMonth;d++) {
    const dateStr=`${y}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const cell=document.createElement('div'); cell.className='cal-day'; cell.textContent=d;
    if (isCurrentMonth && d===today.getDate()) cell.classList.add('today');
    const ev=jadwalEvents.filter(e=>e.date===dateStr);
    if (ev.length) cell.classList.add('has-event');
    cell.onclick=()=>{
      if (ev.length) ev.forEach(e=>showToast(`📅 ${d} — ${e.title} (${e.time})`));
      else showToast(`📅 ${d} — belum ada jadwal`);
    };
    cal.appendChild(cell);
  }
  renderEventsList();
}

function renderEventsList() {
  const el = document.getElementById('jadwal-events-list');
  if (!el) return;
  const upcoming = jadwalEvents.filter(e => {
    const [y,m_,d]=e.date.split('-').map(Number);
    return calState.year===y && calState.month===(m_-1);
  });
  el.innerHTML = upcoming.length ? upcoming.map(e=>`
    <div class="event-item">
      <span>${e.title}</span>
      <span class="event-time">⏰ ${e.time}${e.loc?' · '+e.loc:''}</span>
    </div>`).join('') : '';
}

function prevMonth() { calState.month--; if(calState.month<0){calState.month=11;calState.year--;} buildJadwalCalendar(); }
function nextMonth() { calState.month++; if(calState.month>11){calState.month=0;calState.year++;} buildJadwalCalendar(); }

function openAddJadwal() { openModal('modal-add-jadwal'); }
function saveJadwal() {
  const t  = document.getElementById('jadwal-title')?.value?.trim();
  const d  = document.getElementById('jadwal-date')?.value;
  const ti = document.getElementById('jadwal-time')?.value;
  const ty = document.getElementById('jadwal-type')?.value;
  const lo = document.getElementById('jadwal-loc')?.value;
  if (!t||!d) { showToast('⚠️ Isi judul dan tanggal dulu ya!'); return; }
  jadwalEvents.push({date:d,title:t,time:ti,type:ty,loc:lo});
  closeModal('modal-add-jadwal');
  buildJadwalCalendar();
  showToast('✓ Jadwal berhasil ditambahkan!');
}

function toggleCl(item) {
  const box = item.querySelector('.cl-box');
  box?.classList.toggle('checked');
  item.classList.toggle('done-cl');
  showToast(item.classList.contains('done-cl') ? '✓ Selesai!' : 'Belum selesai');
}

function findNearby(type) {
  const container = document.getElementById('nearby-results');
  if (!container) return;
  container.innerHTML = '<div style="text-align:center;padding:16px;color:var(--muted);font-size:13px">📍 Mencari lokasi terdekat...</div>';
  const RESULTS = {
    rs: [{n:'RSUD Tarakan',d:'0.8 km',o:'24 jam',r:'⭐ 4.3'},{n:'RS Sumber Waras',d:'1.4 km',o:'24 jam',r:'⭐ 4.5'},{n:'RSCM',d:'2.1 km',o:'24 jam',r:'⭐ 4.7'}],
    apotek: [{n:'Apotek K24',d:'0.3 km',o:'24 jam',r:'⭐ 4.6'},{n:'Kimia Farma',d:'0.7 km',o:'08:00–22:00',r:'⭐ 4.4'},{n:'Guardian',d:'1.1 km',o:'09:00–21:00',r:'⭐ 4.2'}],
    puskesmas: [{n:'Puskesmas Gambir',d:'0.5 km',o:'07:30–12:00',r:'⭐ 4.1'},{n:'Puskesmas Sawah Besar',d:'1.2 km',o:'07:30–12:00',r:'⭐ 4.0'},{n:'Puskesmas Senen',d:'1.8 km',o:'07:30–12:00',r:'⭐ 4.2'}],
  };
  const icons = {rs:'🏥',apotek:'💊',puskesmas:'🏢'};
  setTimeout(() => {
    container.innerHTML = (RESULTS[type]||[]).map(i=>`
      <div class="nearby-item">
        <div class="nearby-icon">${icons[type]}</div>
        <div class="nearby-info"><div class="nearby-name">${i.n}</div><div class="nearby-meta">${i.d} · ${i.o} · ${i.r}</div></div>
        <button class="btn-soft blue sm" onclick="showToast('Membuka peta ke ${i.n}...')">Peta</button>
      </div>`).join('');
  }, 800);
}

/* ═══════════════════════════════════════════════════════════
   ANALISA
   ═══════════════════════════════════════════════════════════ */
function setRange(btn, range) {
  btn.closest('.tab-strip')?.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  showToast('Menampilkan data ' + range);
}
function switchVital(btn, type) {
  btn.closest('.glass-card')?.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('vital-tekanan').style.display = type==='tekanan' ? 'block' : 'none';
  document.getElementById('vital-gula').style.display    = type==='gula'    ? 'block' : 'none';
}

/* ═══════════════════════════════════════════════════════════
   NOTIFIKASI
   ═══════════════════════════════════════════════════════════ */
function filterNotif(btn, cat) {
  btn.closest('.tab-strip')?.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.notif-card').forEach(card=>{
    card.style.display = (cat==='semua' || card.dataset.cat===cat) ? 'flex' : 'none';
  });
}

/* ═══════════════════════════════════════════════════════════
   SIKLUS
   ═══════════════════════════════════════════════════════════ */
let cycleData = {
  cycles: [
    {start:'2026-06-23',duration:5,label:'Juni 2026'},
    {start:'2026-05-26',duration:5,label:'Mei 2026'},
    {start:'2026-04-28',duration:4,label:'April 2026'},
  ],
  avgCycle: 28,
};

function buildCycleCalendar() {
  const cal = document.getElementById('cycle-cal');
  if (!cal) return;
  cal.innerHTML = '';
  ['Min','Sen','Sel','Rab','Kam','Jum','Sab'].forEach(d=>{
    const h=document.createElement('div'); h.className='cal-header'; h.textContent=d; cal.appendChild(h);
  });
  const empty=document.createElement('div'); empty.className='cal-day empty'; cal.appendChild(empty);
  const c=cycleData.cycles[0];
  const startDay=parseInt(c.start.split('-')[2]);
  const endDay=startDay+c.duration-1;
  const fertile1=startDay+cycleData.avgCycle-18;
  const fertile2=startDay+cycleData.avgCycle-11;
  const ovul=startDay+cycleData.avgCycle-14;
  const today=25;
  for (let d=1;d<=30;d++) {
    const cell=document.createElement('div'); cell.className='cal-day'; cell.textContent=d;
    if (d>=startDay&&d<=endDay) cell.classList.add('period');
    else if (d>=fertile1&&d<=fertile2&&d!==ovul) cell.classList.add('fertile');
    if (d===ovul) cell.classList.add('ovulation');
    if (d===today) cell.classList.add('today');
    cell.onclick=()=>{
      const info=d>=startDay&&d<=endDay?'🩸 Hari menstruasi':d===ovul?'🔆 Hari ovulasi':d>=fertile1&&d<=fertile2?'🌿 Masa subur':'';
      showToast('Juni '+d+(info?' — '+info:''));
    };
    cal.appendChild(cell);
  }
}

function openAddCycle() { openModal('modal-add-cycle'); }
function saveNewCycle() {
  const dateVal=document.getElementById('new-cycle-date')?.value;
  const durVal=parseInt(document.getElementById('new-cycle-duration')?.value||5);
  const noteVal=document.getElementById('new-cycle-note')?.value||'';
  const irregEl=document.getElementById('new-cycle-irreg');
  if (!dateVal) { showToast('⚠️ Pilih tanggal dulu ya!'); return; }
  const d=new Date(dateVal);
  const label=d.toLocaleDateString('id-ID',{month:'long',year:'numeric'});
  if (cycleData.cycles.length>0) {
    const prev=new Date(cycleData.cycles[0].start);
    const gap=Math.round((d-prev)/86400000);
    if (gap>0&&gap<60) cycleData.avgCycle=gap;
  }
  cycleData.cycles.unshift({start:dateVal,duration:durVal,label,note:noteVal,irregular:irregEl?.checked});
  renderCycleHistory();
  buildCycleCalendar();
  closeModal('modal-add-cycle');
  showToast('✓ Siklus '+label+' berhasil ditambahkan!');
}

function renderCycleHistory() {
  const list=document.getElementById('cycle-history-list');
  if (!list) return;
  list.innerHTML=cycleData.cycles.map((c,i)=>{
    const d=new Date(c.start);
    const day=d.getDate();
    const mon=d.toLocaleDateString('id-ID',{month:'short'}).toUpperCase();
    return `
      <div class="history-item">
        <div class="history-date"><div class="hd-day">${day}</div><div class="hd-mon">${mon}</div></div>
        <div class="hi-info">
          <div class="hi-doc" ${i===0?'style="color:var(--pink-d)"':''}>${c.label}${c.irregular?' ⚠️ Tidak teratur':''}</div>
          <div class="hi-note">${c.duration} hari · Siklus ${cycleData.avgCycle} hari${c.note?' · '+c.note:''}</div>
        </div>
        <span class="badge-pill ${i===0?'pink':'green'}">${i===0?'Aktif':'Selesai'}</span>
      </div>`;
  }).join('');
}

function toggleSym(chip) { chip.classList.toggle('selected'); showToast(chip.classList.contains('selected')?'✓ Gejala dipilih':'Gejala dihapus'); }
function selectFlow(type) { document.querySelectorAll('.flow-btn').forEach(b=>b.classList.remove('active')); document.getElementById('flow-'+type)?.classList.add('active'); showToast('Intensitas: '+type); }

/* ═══════════════════════════════════════════════════════════
   DIET
   ═══════════════════════════════════════════════════════════ */
const DIET_STATE={targetKcal:1500,consumedKcal:1020,weight:62,height:158,age:28,activityLevel:1.375,goal:'deficit'};

function calcBMR()  { return 10*DIET_STATE.weight+6.25*DIET_STATE.height-5*DIET_STATE.age-161; }
function calcTDEE() { return Math.round(calcBMR()*DIET_STATE.activityLevel); }
function calcBMI()  { const h=DIET_STATE.height/100; return (DIET_STATE.weight/(h*h)).toFixed(1); }
function getBMICat(bmi) {
  if (bmi<18.5) return {cat:'Kurus 😅',color:'var(--blue)'};
  if (bmi<25)   return {cat:'Ideal ✓',color:'var(--green-d)'};
  if (bmi<30)   return {cat:'Berlebih',color:'var(--amber-d)'};
  return             {cat:'Obesitas',color:'var(--red-d)'};
}

function updateDietRing() {
  const pct=Math.min(DIET_STATE.consumedKcal/DIET_STATE.targetKcal,1);
  const circ=2*Math.PI*78;
  const ring=document.getElementById('calorie-ring-fill');
  if (ring){ring.style.strokeDasharray=circ;ring.style.strokeDashoffset=circ*(1-pct);}
  const ce=document.getElementById('diet-kcal-consumed');
  const re=document.getElementById('diet-kcal-remaining');
  const pe=document.getElementById('diet-kcal-pct');
  if (ce) ce.textContent=DIET_STATE.consumedKcal.toLocaleString('id-ID');
  if (re) re.textContent=Math.max(0,DIET_STATE.targetKcal-DIET_STATE.consumedKcal).toLocaleString('id-ID');
  if (pe) pe.textContent=Math.round(pct*100)+'%';
}

function logMeal(slot) {
  slot.classList.toggle('logged');
  const kcal=parseInt(slot.dataset.kcal||0);
  if (slot.classList.contains('logged')) {
    DIET_STATE.consumedKcal=Math.min(DIET_STATE.targetKcal+300,DIET_STATE.consumedKcal+kcal);
    showToast('✓ Makanan dicatat ('+kcal+' kkal)');
  } else {
    DIET_STATE.consumedKcal=Math.max(0,DIET_STATE.consumedKcal-kcal);
    showToast('Dibatalkan');
  }
  updateDietRing();
}

function recalcDiet() {
  DIET_STATE.weight=parseFloat(document.getElementById('diet-weight')?.value||DIET_STATE.weight);
  DIET_STATE.height=parseFloat(document.getElementById('diet-height')?.value||DIET_STATE.height);
  DIET_STATE.age=parseInt(document.getElementById('diet-age')?.value||DIET_STATE.age);
  DIET_STATE.activityLevel=parseFloat(document.getElementById('diet-activity')?.value||DIET_STATE.activityLevel);
  DIET_STATE.goal=document.getElementById('diet-goal')?.value||'deficit';
  const tdee=calcTDEE();
  const deficit=DIET_STATE.goal==='deficit'?-500:DIET_STATE.goal==='bulk'?300:0;
  DIET_STATE.targetKcal=tdee+deficit;
  const bmi=parseFloat(calcBMI());
  const info=getBMICat(bmi);
  const elMap={'bmi-val':bmi,'bmi-cat':info.cat,'tdee-val':tdee.toLocaleString('id-ID')+' kkal','diet-target-val':DIET_STATE.targetKcal.toLocaleString('id-ID')+' kkal'};
  Object.entries(elMap).forEach(([id,val])=>{
    const el=document.getElementById(id);
    if (el){el.textContent=val;if(id==='bmi-val')el.style.color=info.color;if(id==='bmi-cat')el.style.color=info.color;}
  });
  const ptr=document.getElementById('bmi-pointer');
  if (ptr) ptr.style.left=Math.min(100,Math.max(0,((bmi-16)/19)*100))+'%';
  updateDietRing();
  showToast('✓ Kalori dihitung: '+DIET_STATE.targetKcal.toLocaleString('id-ID')+' kkal/hari');
}

function logExercise(card, name) {
  card.style.border='2px solid var(--green)';
  card.style.background='var(--pastel-green)';
  showToast('✓ '+name+' dicatat!');
}

let stepCountVal=4280;
function addSteps() {
  if (stepCountVal>=8000){showToast('🎉 Target 8.000 langkah tercapai!');return;}
  const add=Math.floor(Math.random()*500)+200;
  stepCountVal+=add;
  const el=document.getElementById('step-count');
  if (el) el.textContent=stepCountVal.toLocaleString('id-ID');
  showToast('👣 +'+add+' langkah dicatat!');
}

/* Portion Detail */
const PORTIONS={
  sarapan:{title:'☀️ Sarapan',items:[{food:'Nasi Merah',amount:'100g',kcal:175,note:'Sekitar 6 sendok makan'},{food:'Telur Rebus',amount:'2 butir',kcal:156,note:'Ukuran sedang'},{food:'Tumis Bayam',amount:'100g',kcal:23,note:'Minyak 1 sdt'}]},
  snack:{title:'🍎 Snack',items:[{food:'Apel',amount:'1 buah sedang',kcal:78,note:'Tanpa dikupas juga oke'},{food:'Almond',amount:'10 butir',kcal:82,note:'Pilih yang tanpa garam'}]},
  siang:{title:'🍽️ Makan Siang',items:[{food:'Dada Ayam Panggang',amount:'120g',kcal:198,note:'Tanpa kulit'},{food:'Nasi Merah',amount:'75g',kcal:98,note:'Setengah porsi normal'},{food:'Salad Sayur',amount:'150g',kcal:35,note:'Dressing olive oil sedikit'}]},
  malam:{title:'🌙 Makan Malam',items:[{food:'Ikan Kakap',amount:'100g',kcal:105,note:'Rebus atau kukus lebih sehat'},{food:'Tempe Bacem',amount:'50g',kcal:100,note:'Kecap manis sedikit saja'},{food:'Sayur Bening',amount:'200ml',kcal:40,note:'Bayam atau kangkung'}]},
};

function openPortionDetail(mealType) {
  const data=PORTIONS[mealType];
  if (!data) return;
  const total=data.items.reduce((s,i)=>s+i.kcal,0);
  document.getElementById('portion-modal-title').textContent=data.title;
  document.getElementById('portion-modal-body').innerHTML=`
    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px">
      ${data.items.map(item=>`
        <div style="padding:12px 14px;border:1.5px solid var(--line);border-radius:var(--r-sm);background:var(--bg)">
          <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:4px">
            <div style="font-size:14px;font-weight:700">${item.food}</div>
            <span class="badge-pill green">${item.kcal} kkal</span>
          </div>
          <div style="font-size:13px;font-weight:600;color:var(--blue-d);margin-bottom:2px">⚖️ ${item.amount}</div>
          <div style="font-size:12px;color:var(--muted)">💡 ${item.note}</div>
        </div>`).join('')}
    </div>
    <div style="background:var(--pastel-green);border-radius:var(--r-sm);padding:14px;display:flex;justify-content:space-between;align-items:center">
      <span style="font-size:14px;font-weight:700">Total</span>
      <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:800;color:var(--green-d)">${total} kkal</span>
    </div>`;
  openModal('modal-portion');
}

/* ═══════════════════════════════════════════════════════════
   SLEEP
   ═══════════════════════════════════════════════════════════ */
const SLEEP_TIPS=[
  'Hindari layar HP 30 menit sebelum tidur & atur suhu kamar 18–22°C.',
  'Minum segelas air hangat atau teh chamomile sebelum tidur.',
  'Teknik 4-7-8: tarik napas 4 detik, tahan 7, hembuskan 8 detik.',
  'Jangan tidur siang lebih dari 20 menit setelah jam 15:00.',
  'Rutinitas yang sama setiap hari bantu tubuh tahu waktu tidur.',
  'Matikan notif HP dan redupkan lampu 1 jam sebelum tidur.',
  'Journaling sebelum tidur bantu otak "release" pikiran yang menumpuk.',
];
let sleepTipIdx=0;

function rotateSleepTip() {
  sleepTipIdx=(sleepTipIdx+1)%SLEEP_TIPS.length;
  const el=document.getElementById('sleep-tip-text');
  if (!el) return;
  el.style.opacity='0';
  setTimeout(()=>{el.textContent=SLEEP_TIPS[sleepTipIdx];el.style.opacity='1';},200);
}

function calcSleepPreview() {
  const bed=document.getElementById('sleep-bed')?.value;
  const wake=document.getElementById('sleep-wake')?.value;
  if (!bed||!wake) return;
  const [bh,bm]=bed.split(':').map(Number);
  let [wh,wm]=wake.split(':').map(Number);
  if (wh<=bh) wh+=24;
  const dur=((wh*60+wm)-(bh*60+bm))/60;
  const qual=dur>=7.5?{label:'😊 Prediksi: Tidur Sangat Baik',note:'Tubuh & otak akan recovery maksimal!'}
    :dur>=6.5?{label:'🙂 Prediksi: Tidur Cukup',note:'Lumayan, tapi tambah 30–60 menit lebih optimal.'}
    :dur>=5?{label:'😐 Agak Kurang',note:'Coba tidur lebih awal setidaknya 1 jam!'}
    :{label:'😵 Kurang Banget',note:'Kurang tidur bisa pengaruhi gula darah & mood!'};
  const dp=document.getElementById('sleep-dur-preview');
  const qp=document.getElementById('sleep-qual-preview');
  const np=document.getElementById('sleep-note-preview');
  if (dp) dp.textContent=dur.toFixed(1)+' jam';
  if (qp) qp.textContent=qual.label;
  if (np) np.textContent=qual.note;
}

function logSleep() {
  const bed=document.getElementById('sleep-bed')?.value;
  const wake=document.getElementById('sleep-wake')?.value;
  if (!bed||!wake){showToast('Isi jam tidur & bangun dulu ya!');return;}
  const [bh,bm]=bed.split(':').map(Number);
  let [wh,wm]=wake.split(':').map(Number);
  if (wh<=bh) wh+=24;
  const dur=((wh*60+wm)-(bh*60+bm))/60;
  const qual=dur>=7.5?'Baik 😊':dur>=6?'Cukup 🙂':'Kurang 😴';
  showToast('😴 '+dur.toFixed(1)+' jam dicatat — '+qual);
}

/* ═══════════════════════════════════════════════════════════
   JURNAL
   ═══════════════════════════════════════════════════════════ */
const STRESS_MAP=[
  null,
  {emoji:'😄',lbl:'Luar biasa banget!',color:'#15803d'},
  {emoji:'😊',lbl:'Senang',color:'#16a34a'},
  {emoji:'🙂',lbl:'Lumayan baik',color:'#65a30d'},
  {emoji:'😐',lbl:'Biasa aja',color:'var(--blue)'},
  {emoji:'😕',lbl:'Kurang enak',color:'var(--amber)'},
  {emoji:'😔',lbl:'Sedih/Lelah',color:'var(--amber-d)'},
  {emoji:'😖',lbl:'Nggak enak badan',color:'var(--orange)'},
  {emoji:'😤',lbl:'Frustrasi',color:'var(--red)'},
  {emoji:'😫',lbl:'Sangat lelah',color:'var(--red-d)'},
  {emoji:'😭',lbl:'Hari yang berat',color:'#7f1d1d'},
];

function setMoodLevel(level) {
  const info=STRESS_MAP[Math.min(level,STRESS_MAP.length-1)];
  if (!info) return;
  const ve=document.getElementById('mood-val');
  const ee=document.getElementById('mood-emoji-big');
  const le=document.getElementById('mood-lbl');
  if (ve){ve.textContent=level;ve.style.color=info.color;}
  if (ee){ee.textContent=info.emoji;ee.style.transform='scale(1.2)';setTimeout(()=>ee.style.transform='',200);}
  if (le) le.textContent=info.lbl;
  document.querySelectorAll('.mood-seg').forEach((s,i)=>s.classList.toggle('active',i===level-1));
}

const AFFIRMATIONS=[
  'Kamu udah lakuin yang terbaik hari ini.',
  'Kamu lebih kuat dari yang kamu kira. 💪',
  'Setiap hari adalah kesempatan baru buat bertumbuh. 🌱',
  'Merawat diri sendiri itu bukan egois — itu keharusan. 💙',
  'Semua ini akan berlalu, kamu pasti baik-baik aja. 🌤️',
  'Tarik napas. Saat ini kamu aman dan di sini. 🧘',
  'Perasaanmu valid. Boleh kok ngerasainnya. 🌸',
  'Kamu udah jauh banget dari titik awal. Proud of you! ✨',
];
let affirmIdx=0;

function nextAffirmation() {
  affirmIdx=(affirmIdx+1)%AFFIRMATIONS.length;
  const el=document.getElementById('jurnal-affirmation');
  if (!el) return;
  el.style.opacity='0';
  setTimeout(()=>{el.textContent=AFFIRMATIONS[affirmIdx];el.style.opacity='1';},200);
}

function selectJMood(btn) {
  document.querySelectorAll('.jmood-btn').forEach(b=>b.classList.remove('selected'));
  btn.classList.add('selected');
}

function startBreathing() {
  showToast('🌬️ Tarik napas — 4 detik...');
  setTimeout(()=>showToast('⏸️ Tahan — 7 detik...'),4500);
  setTimeout(()=>showToast('💨 Hembuskan perlahan — 8 detik...'),12000);
  setTimeout(()=>showToast('✓ Satu siklus selesai! (1/4)'),20500);
}

/* ═══════════════════════════════════════════════════════════
   GIZI
   ═══════════════════════════════════════════════════════════ */
let waterCount=5;
function addWater() {
  if (waterCount>=8){showToast('🎉 Target 8 gelas sudah tercapai!');return;}
  waterCount++;
  renderWaterGlasses();
  showToast('💧 Gelas ke-'+waterCount+' dicatat!');
  if (waterCount===8) setTimeout(()=>showToast('🎉 Target hidrasi hari ini selesai!'),400);
}
function renderWaterGlasses() {
  const c=document.getElementById('water-glasses');
  if (!c) return;
  c.innerHTML='';
  for (let i=1;i<=8;i++) {
    const g=document.createElement('div');
    g.className='water-glass-item'+(i<=waterCount?' filled':'');
    g.textContent=i<=waterCount?'💧':'🫙';
    g.onclick=()=>{
      if (i<=waterCount){waterCount=i-1;renderWaterGlasses();showToast('Dikurangi ke '+waterCount+' gelas');}
      else addWater();
    };
    c.appendChild(g);
  }
  const num=document.getElementById('water-num');
  if (num) num.textContent=waterCount;
}

/* ═══════════════════════════════════════════════════════════
   LAB — Upload functionality
   ═══════════════════════════════════════════════════════════ */
function openUploadLab() { openModal('modal-upload-lab'); }

function handleLabUpload(event) {
  const file=event.target.files[0];
  if (!file) return;
  const preview=document.getElementById('lab-upload-preview');
  if (file.type.startsWith('image/')) {
    const reader=new FileReader();
    reader.onload=e=>{
      preview.innerHTML=`<img src="${e.target.result}" class="upload-preview-img" alt="Preview hasil lab">`;
      preview.style.display='block';
    };
    reader.readAsDataURL(file);
  } else {
    preview.innerHTML=`<div style="padding:12px;background:var(--pastel-teal);border-radius:var(--r-sm);font-size:13px;font-weight:600;margin-top:8px">📄 ${file.name}</div>`;
    preview.style.display='block';
  }
  showToast('📎 File berhasil dipilih!');
}

function saveLabUpload() {
  const place=document.getElementById('lab-place')?.value?.trim();
  const date=document.getElementById('lab-date')?.value;
  if (!place||!date){showToast('⚠️ Isi nama lab dan tanggal dulu ya!');return;}
  closeModal('modal-upload-lab');
  showToast('✓ Hasil lab dari '+place+' berhasil disimpan!');
}

/* ═══════════════════════════════════════════════════════════
   GOALS
   ═══════════════════════════════════════════════════════════ */
let totalPoints=1240;
let goalsData=[
  {id:1,icon:'💊',name:'Pahlawan Obat',desc:'Minum semua obat tepat waktu',reward:50,progress:3,total:5,done:false,category:'daily'},
  {id:2,icon:'💧',name:'Hydration Hero',desc:'Minum 8 gelas air hari ini',reward:30,progress:5,total:8,done:false,category:'daily'},
  {id:3,icon:'🔥',name:'Diet On Track',desc:'Tetap dalam batas kalori harianmu',reward:40,progress:1,total:1,done:true,category:'daily'},
  {id:4,icon:'😴',name:'Tidur Tepat Waktu',desc:'Tidur sebelum jam 23:00 malam ini',reward:25,progress:0,total:1,done:false,category:'daily'},
  {id:5,icon:'🏃',name:'Active Week',desc:'Olahraga minimal 30 menit, 5 hari',reward:150,progress:3,total:5,done:false,category:'weekly'},
  {id:6,icon:'📓',name:'Konsisten Nulis',desc:'Tulis jurnal 7 hari berturut-turut',reward:100,progress:3,total:7,done:false,category:'weekly'},
];
let nextGoalId=7;
let editingGoalId=null;

function renderGoals() {
  ['daily','weekly'].forEach(cat=>{
    const c=document.getElementById('goals-list-'+cat);
    if (!c) return;
    c.innerHTML=goalsData.filter(g=>g.category===cat).map(g=>`
      <div class="challenge-card ${g.done?'done-challenge':g.progress>0?'active-challenge':''}" id="gc-${g.id}">
        <div class="challenge-header">
          <div class="challenge-icon">${g.icon}</div>
          <div class="challenge-info">
            <div class="challenge-name">${g.name}</div>
            <div class="challenge-desc">${g.desc}</div>
            <div class="challenge-reward">${g.done?'✓ +'+g.reward+' poin didapat!':'+'+g.reward+' poin'}</div>
          </div>
          ${!g.done?`<button style="margin-left:auto;width:30px;height:30px;border-radius:99px;border:1.5px solid var(--line);display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;background:var(--bg);cursor:pointer" onclick="openEditGoal(${g.id})">✏️</button>`:''}
        </div>
        <div class="challenge-progress-row">
          <div class="prog-track" style="flex:1">
            <div class="prog-fill ${g.done?'green-fill':'orange-fill'}" style="width:${Math.round((g.progress/g.total)*100)}%"></div>
          </div>
          <span class="challenge-pct">${g.done?'Done!':g.progress+'/'+g.total}</span>
          ${g.done
            ? `<button style="padding:6px 14px;border-radius:var(--r-sm);background:var(--pastel-green);color:var(--green-d);font-size:12px;font-weight:700;cursor:default;border:none" disabled>✓ Selesai</button>`
            : `<button class="btn-soft ${g.progress>0?'amber':'blue'} sm" onclick="claimGoal(${g.id})">${g.progress>=g.total?'Klaim 🏆':'Update +1'}</button>`
          }
        </div>
      </div>`).join('');
  });
}

function claimGoal(id) {
  const g=goalsData.find(x=>x.id===id);
  if (!g) return;
  g.progress=Math.min(g.total,g.progress+1);
  if (g.progress>=g.total&&!g.done) {
    g.done=true;
    totalPoints+=g.reward;
    const pe=document.getElementById('goals-points');
    if (pe) pe.textContent=totalPoints.toLocaleString('id-ID');
    showToast('🏆 +'+g.reward+' poin! '+g.name+' selesai!');
  } else {
    showToast('Progress diupdate: '+g.progress+'/'+g.total);
  }
  renderGoals();
}

function openAddGoal() { openModal('modal-add-goal'); }
function saveNewGoal() {
  const icon  =document.getElementById('new-goal-icon')?.value||'⭐';
  const name  =document.getElementById('new-goal-name')?.value?.trim();
  const desc  =document.getElementById('new-goal-desc')?.value?.trim();
  const reward=parseInt(document.getElementById('new-goal-reward')?.value||30);
  const total =parseInt(document.getElementById('new-goal-total')?.value||1);
  const cat   =document.getElementById('new-goal-cat')?.value||'daily';
  if (!name){showToast('⚠️ Isi nama tantangan dulu ya!');return;}
  goalsData.push({id:nextGoalId++,icon,name,desc:desc||name,reward,progress:0,total,done:false,category:cat});
  renderGoals();
  closeModal('modal-add-goal');
  ['new-goal-icon','new-goal-name','new-goal-desc'].forEach(id=>{const el=document.getElementById(id);if(el)el.value='';});
  showToast('✓ Tantangan baru berhasil ditambahkan!');
}

function openEditGoal(id) {
  const g=goalsData.find(x=>x.id===id);
  if (!g) return;
  editingGoalId=id;
  document.getElementById('edit-goal-icon').value    =g.icon;
  document.getElementById('edit-goal-name').value    =g.name;
  document.getElementById('edit-goal-desc').value    =g.desc;
  document.getElementById('edit-goal-reward').value  =g.reward;
  document.getElementById('edit-goal-total').value   =g.total;
  document.getElementById('edit-goal-progress').value=g.progress;
  openModal('modal-edit-goal');
}
function saveEditGoal() {
  const g=goalsData.find(x=>x.id===editingGoalId);
  if (!g) return;
  g.icon    =document.getElementById('edit-goal-icon')?.value    ||g.icon;
  g.name    =document.getElementById('edit-goal-name')?.value    ||g.name;
  g.desc    =document.getElementById('edit-goal-desc')?.value    ||g.desc;
  g.reward  =parseInt(document.getElementById('edit-goal-reward')?.value  ||g.reward);
  g.total   =parseInt(document.getElementById('edit-goal-total')?.value   ||g.total);
  g.progress=parseInt(document.getElementById('edit-goal-progress')?.value||g.progress);
  closeModal('modal-edit-goal');
  renderGoals();
  showToast('✓ Tantangan berhasil diperbarui!');
}
function deleteGoal() {
  if (!editingGoalId) return;
  const g=goalsData.find(x=>x.id===editingGoalId);
  if (!confirm('Hapus tantangan "'+g?.name+'"?')) return;
  goalsData=goalsData.filter(x=>x.id!==editingGoalId);
  closeModal('modal-edit-goal');
  renderGoals();
  showToast('Tantangan dihapus');
}

/* ═══════════════════════════════════════════════════════════
   AI ASSISTANT — Real Claude API + Symptom Check
   ═══════════════════════════════════════════════════════════ */
let aiHistory=[];
let aiTyping=false;

const AI_SYSTEM_PROMPT=`Kamu adalah MediAI, asisten informasi kesehatan dalam aplikasi MediCare untuk pengguna bernama Siti.

Konteks pengguna:
- Wanita, 28 tahun, penderita Diabetes Tipe 2 dan Hipertensi
- Sedang dalam fase menstruasi hari ke-3
- Obat rutin: Metformin 500mg (2x sehari), Amlodipine 5mg (malam), Asam Folat 400mcg (pagi), Vitamin D3 1000 IU
- Program diet defisit kalori 500 kkal
- Kontrol dokter berikutnya: 30 Juni 2026

Panduan penting:
1. Bahasa: casual, hangat, Gen Z-friendly (bisa pakai "kamu", "ya", "dong", sesekali emoji — tapi tetap informatif)
2. SELALU ingatkan bahwa kamu bukan dokter dan anjurkan konsultasi ke dokter untuk keputusan medis
3. Jangan buat diagnosa apapun
4. Fokus pada edukasi, informasi umum, tips gaya hidup, dan penjelasan istilah medis
5. Kalau ada pertanyaan tentang kondisi darurat, langsung anjurkan ke IGD/dokter
6. Jawaban ringkas dan jelas (3-4 paragraf), gunakan poin jika perlu
7. Gunakan bahasa Indonesia`;

async function sendAiMessage() {
  const input=document.getElementById('ai-input');
  const msg=input?.value?.trim();
  if (!msg||aiTyping) return;
  input.value='';
  autoResize(input);
  appendAiMsg('user',msg);
  aiHistory.push({role:'user',content:msg});
  aiTyping=true;
  const sendBtn=document.getElementById('ai-send-btn');
  if (sendBtn) sendBtn.disabled=true;
  const typingId=showAiTyping();
  try {
    const response=await fetch('https://api.anthropic.com/v1/messages',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify({model:'claude-sonnet-4-6',max_tokens:1000,system:AI_SYSTEM_PROMPT,messages:aiHistory}),
    });
    removeAiTyping(typingId);
    if (!response.ok) {
      const err=await response.json().catch(()=>({}));
      throw new Error(err.error?.message||'API error '+response.status);
    }
    const data=await response.json();
    const reply=data.content?.find(b=>b.type==='text')?.text||'Maaf, ada yang error nih. Coba lagi ya!';
    aiHistory.push({role:'assistant',content:reply});
    appendAiMsg('bot',reply);
  } catch (err) {
    removeAiTyping(typingId);
    const isNetwork=err.message?.includes('Failed to fetch')||err.message?.includes('NetworkError');
    appendAiMsg('bot',isNetwork?'😅 Koneksi kurang stabil. Coba lagi sebentar ya!':'😅 Ada sedikit masalah teknis. Coba lagi ya!');
  } finally {
    aiTyping=false;
    if (sendBtn) sendBtn.disabled=false;
  }
}

function sendSymptomQ(question) {
  const input=document.getElementById('ai-input');
  if (input) {input.value=question; sendAiMessage();}
  // scroll ke chat
  document.getElementById('ai-chat-window')?.scrollIntoView({behavior:'smooth'});
}

function appendAiMsg(role,text) {
  const win=document.getElementById('ai-chat-window');
  if (!win) return;
  const msgEl=document.createElement('div');
  msgEl.className='ai-msg '+role;
  const avatar=document.createElement('div');
  avatar.className='ai-avatar';
  if (role==='bot') {
    avatar.textContent='🤖';
    avatar.style.background='linear-gradient(135deg,var(--purple),var(--pink))';
  } else {
    avatar.textContent='SR';
    avatar.style.background='linear-gradient(135deg,var(--purple),var(--pink))';
    avatar.style.fontSize='12px';
    avatar.style.fontWeight='800';
    avatar.style.color='#fff';
  }
  const bubble=document.createElement('div');
  bubble.className='ai-bubble';
  const html=text
    .replace(/\*\*(.*?)\*\*/g,'<b>$1</b>')
    .replace(/\*(.*?)\*/g,'<i>$1</i>')
    .split('\n\n').map(p=>{
      if (p.trim().startsWith('- ')||p.trim().startsWith('• ')) {
        const items=p.split('\n').filter(l=>l.trim()).map(l=>`<li>${l.replace(/^[-•]\s*/,'')}</li>`).join('');
        return `<ul>${items}</ul>`;
      }
      return `<p>${p}</p>`;
    }).join('');
  bubble.innerHTML=html;
  msgEl.appendChild(avatar);
  msgEl.appendChild(bubble);
  win.appendChild(msgEl);
  win.scrollTop=win.scrollHeight;
}

function showAiTyping() {
  const win=document.getElementById('ai-chat-window');
  if (!win) return null;
  const id='typing-'+Date.now();
  const el=document.createElement('div');
  el.className='ai-msg bot'; el.id=id;
  el.innerHTML=`<div class="ai-avatar" style="background:linear-gradient(135deg,var(--purple),var(--pink))">🤖</div><div class="ai-bubble loading"><div class="ai-typing"><div class="ai-typing-dot"></div><div class="ai-typing-dot"></div><div class="ai-typing-dot"></div></div></div>`;
  win.appendChild(el);
  win.scrollTop=win.scrollHeight;
  return id;
}
function removeAiTyping(id) { if(id) document.getElementById(id)?.remove(); }

function handleAiKey(e) { if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();sendAiMessage();} }
function autoResize(el) { el.style.height='auto'; el.style.height=Math.min(el.scrollHeight,120)+'px'; }
function sendSuggestedQ(btn) {
  const q=btn.textContent;
  const input=document.getElementById('ai-input');
  if (input){input.value=q;sendAiMessage();}
}

/* ═══════════════════════════════════════════════════════════
   SETTINGS — with real age calculation + avatar upload
   ═══════════════════════════════════════════════════════════ */
const SETTINGS={
  name:'Siti Rahayu',gender:'female',dob:'1998-03-15',email:'siti.rahayu@email.com',
  notif_obat:true,notif_siklus:true,notif_tidur:true,notif_goals:false,
  reminder_obat:'07:00',diet_target:1500,sleep_target:8,
};

function calcAge(dobStr) {
  if (!dobStr) return null;
  const dob=new Date(dobStr);
  const today=new Date();
  let age=today.getFullYear()-dob.getFullYear();
  const m=today.getMonth()-dob.getMonth();
  if (m<0||(m===0&&today.getDate()<dob.getDate())) age--;
  return age;
}

function liveUpdateProfile() {
  const name  =document.getElementById('set-name')?.value||SETTINGS.name;
  const gender=document.getElementById('set-gender')?.value||'female';
  const dob   =document.getElementById('set-dob')?.value||SETTINGS.dob;
  const email =document.getElementById('set-email')?.value||SETTINGS.email;
  const age   =calcAge(dob);
  const dobDate=dob?new Date(dob):null;
  const dobFormatted=dobDate?dobDate.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'}):'';
  const genderLabel=gender==='female'?'♀ Perempuan':'♂ Laki-laki';

  // Update profile display
  document.getElementById('profile-name-display')?.removeAttribute('id');
  const nameDisp=document.getElementById('profile-name-display');
  if (nameDisp) nameDisp.textContent=name;

  // Update age display box
  const ageText=document.getElementById('age-display-text');
  if (ageText&&age!==null) ageText.innerHTML=`Usia: <b>${age} tahun</b> (${dobFormatted})`;

  // Update sidebar
  document.querySelectorAll('.user-name').forEach(el=>el.textContent=name);

  // Update profile card
  const pname=document.getElementById('profile-name-display');
  if (pname) pname.textContent=name;
  const pgender=document.getElementById('profile-gender-display');
  if (pgender) pgender.innerHTML=`${genderLabel} · <span id="profile-age-display">${age||'?'}</span> tahun`;
  const pemail=document.getElementById('profile-email-display');
  if (pemail) pemail.textContent='📧 '+email;

  // Avatar initials
  const initials=name.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
  document.querySelectorAll('.avatar-glow:not(.sm)').forEach(el=>{
    if (!el.querySelector('img')) el.textContent=initials;
  });
}

function triggerAvatarUpload() {
  document.getElementById('avatar-upload-input')?.click();
}

function handleAvatarUpload(event) {
  const file=event.target.files[0];
  if (!file||!file.type.startsWith('image/')) {showToast('⚠️ Pilih file gambar ya!');return;}
  const reader=new FileReader();
  reader.onload=e=>{
    const src=e.target.result;
    // Update all avatars
    document.querySelectorAll('.avatar-glow,.profile-avatar').forEach(el=>{
      el.innerHTML=`<img src="${src}" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:99px;">`;
    });
    showToast('✓ Foto profil berhasil diperbarui!');
  };
  reader.readAsDataURL(file);
}

function loadSettings() {
  const nm=document.getElementById('set-name');     if(nm) nm.value=SETTINGS.name;
  const gn=document.getElementById('set-gender');   if(gn) gn.value=SETTINGS.gender;
  const db=document.getElementById('set-dob');      if(db) db.value=SETTINGS.dob;
  const em=document.getElementById('set-email');    if(em) em.value=SETTINGS.email;
  const rt=document.getElementById('set-diet-target'); if(rt) rt.value=SETTINGS.diet_target;
  const st=document.getElementById('set-sleep-target'); if(st) st.value=SETTINGS.sleep_target;
  const ro=document.getElementById('set-reminder-obat'); if(ro) ro.value=SETTINGS.reminder_obat;
  ['obat','siklus','tidur','goals'].forEach(k=>{
    const el=document.getElementById('set-notif-'+k);
    if(el) el.checked=SETTINGS['notif_'+k];
  });
  // Initial age calculation
  const age=calcAge(SETTINGS.dob);
  const ageText=document.getElementById('age-display-text');
  const dobDate=new Date(SETTINGS.dob);
  const dobFormatted=dobDate.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});
  if (ageText&&age!==null) ageText.innerHTML=`Usia: <b>${age} tahun</b> (${dobFormatted})`;
}

function saveSettings() {
  const nm=document.getElementById('set-name')?.value?.trim();
  if(nm) SETTINGS.name=nm;
  SETTINGS.gender        =document.getElementById('set-gender')?.value||SETTINGS.gender;
  SETTINGS.dob           =document.getElementById('set-dob')?.value||SETTINGS.dob;
  SETTINGS.email         =document.getElementById('set-email')?.value||SETTINGS.email;
  SETTINGS.diet_target   =parseInt(document.getElementById('set-diet-target')?.value||SETTINGS.diet_target);
  SETTINGS.sleep_target  =parseInt(document.getElementById('set-sleep-target')?.value||SETTINGS.sleep_target);
  SETTINGS.reminder_obat =document.getElementById('set-reminder-obat')?.value||SETTINGS.reminder_obat;
  ['obat','siklus','tidur','goals'].forEach(k=>{
    const el=document.getElementById('set-notif-'+k);
    if(el) SETTINGS['notif_'+k]=el.checked;
  });
  liveUpdateProfile();
  showToast('✓ Pengaturan berhasil disimpan!');
}

function openChangePIN() { openModal('modal-change-pin'); }
function saveNewPIN() {
  const oldPin=document.getElementById('old-pin')?.value;
  const newPin=document.getElementById('new-pin')?.value;
  const confPin=document.getElementById('confirm-pin')?.value;
  if (!oldPin||!newPin||!confPin){showToast('⚠️ Isi semua kolom PIN ya!');return;}
  if (newPin!==confPin){showToast('⚠️ PIN baru tidak cocok!');return;}
  if (newPin.length<4){showToast('⚠️ PIN minimal 4 digit ya!');return;}
  closeModal('modal-change-pin');
  ['old-pin','new-pin','confirm-pin'].forEach(id=>{const el=document.getElementById(id);if(el)el.value='';});
  showToast('✓ PIN berhasil diganti!');
}

function confirmDeleteAccount() {
  if (confirm('Yakin mau hapus akun? Data tidak bisa dikembalikan ya 😢'))
    showToast('Fitur ini butuh konfirmasi via email');
}

function toggleHealthCond(chip) {
  chip.classList.toggle('selected');
  showToast(chip.classList.contains('selected')?'✓ Kondisi dipilih':'Kondisi dihapus');
}

/* ═══════════════════════════════════════════════════════════
   INIT
   ═══════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  // Navigation bindings
  document.querySelectorAll('.nav-item[data-page]').forEach(item=>
    item.addEventListener('click', ()=>navigate(item.dataset.page))
  );
  document.querySelectorAll('.bn-item[data-page]').forEach(item=>
    item.addEventListener('click', ()=>navigate(item.dataset.page))
  );

  // Init all features
  buildCycleCalendar();
  renderCycleHistory();
  buildJadwalCalendar();
  updateDietRing();
  recalcDiet();
  renderGoals();
  renderWaterGlasses();
  loadSettings();
  setMoodLevel(4);
  renderResepList();
  refreshObatList();

  // Init affirmation
  const af=document.getElementById('jurnal-affirmation');
  if (af) af.textContent=AFFIRMATIONS[0];

  // Init sleep tip
  const st=document.getElementById('sleep-tip-text');
  if (st) st.textContent=SLEEP_TIPS[0];

  // Init sleep preview
  calcSleepPreview();

  // Live update on DOB change
  document.getElementById('set-dob')?.addEventListener('input', liveUpdateProfile);
  document.getElementById('set-name')?.addEventListener('input', liveUpdateProfile);
  document.getElementById('set-gender')?.addEventListener('change', liveUpdateProfile);
  document.getElementById('set-email')?.addEventListener('input', liveUpdateProfile);

  console.log('✨ MediCare v3.1 loaded!');
});