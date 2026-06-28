import os

def read(path):
    with open(path, 'r', encoding='utf-8') as f:
        return f.read()

def write(path, content):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print('  [OK] ' + path)

# FIX 1: Favicon - ikon daun hijau (relevan kesehatan, tidak medis banget)
print("=== FIX 1: Favicon ===")
layout = read('resources/views/layouts/app.blade.php')
favicon_new = '<link rel="icon" href="data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\'><text y=\'.9em\' font-size=\'90\'>🌿</text></svg>">'
layout = __import__('re').sub(r'<link rel="icon"[^>]+>', favicon_new, layout)
if 'rel="icon"' not in layout:
    layout = layout.replace('<meta charset="UTF-8">', '<meta charset="UTF-8">\n' + favicon_new)
write('resources/views/layouts/app.blade.php', layout)

# FIX 2: Hapus topbar dari layout (dipindah ke tiap halaman)
print("=== FIX 2: Hapus topbar dari layout ===")
layout = read('resources/views/layouts/app.blade.php')
layout = layout.replace("@include('components.topbar')\n", "")
write('resources/views/layouts/app.blade.php', layout)

# FIX 3: Tiap halaman punya topbar sendiri dengan judul yang benar
print("=== FIX 3: Topbar per halaman ===")
pages = {
    'dashboard':'Home ✨','obat':'Obatku 💊','jadwal':'Jadwal Kontrol 📅',
    'analisa':'Progress-ku 📊','notifikasi':'Notifikasi 🔔','ai':'Tanya MediAI 🤖',
    'siklus':'Siklus-ku 🌸','diet':'Diet & Gerak 🔥','sleep':'Tidurku 😴',
    'jurnal':'Mood Journal 📓','gizi':'Nutrisi & Hidrasi 🥗','lab':'Hasil Lab 🔬',
    'goals':'Goals-ku 🏆','settings':'Pengaturan ⚙️',
}

topbar_template = """<div class="mobile-topbar">
  <button class="hamburger" onclick="toggleSidebar()"><span></span><span></span><span></span></button>
  <div class="mobile-logo"><span class="logo-mark-sm">✦</span><span class="mobile-logo-text">medi<span>care</span></span></div>
  <div style="display:flex;gap:4px;align-items:center">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow sm" onclick="window.location='/settings'">SR</div>
  </div>
</div>
<div class="topbar">
  <span class="topbar-title">PAGE_TITLE</span>
  <div class="topbar-actions">
    <button class="icon-btn" onclick="window.location='/notifikasi'">🔔<span class="notif-dot"></span></button>
    <div class="avatar-glow" style="cursor:pointer" onclick="window.location='/settings'">SR</div>
  </div>
</div>"""

for pid, title in pages.items():
    path = 'resources/views/' + pid + '/index.blade.php'
    if not os.path.exists(path): continue
    content = read(path)
    topbar_html = topbar_template.replace('PAGE_TITLE', title)
    if "@section('content')" in content and 'topbar' not in content[:300]:
        content = content.replace(
            "@section('content')\n",
            "@section('content')\n" + topbar_html + "\n"
        )
        write(path, content)

print("\nSELESAI! Refresh Ctrl+Shift+R")
