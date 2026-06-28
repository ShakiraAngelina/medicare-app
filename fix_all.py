import os, re

def write(path, content):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print('  [OK] ' + path)

def read(path):
    with open(path, 'r', encoding='utf-8') as f:
        return f.read()

print("=== FIX 1: Layout (favicon + topbar dinamis) ===")
layout = read('resources/views/layouts/app.blade.php')

favicon = '<link rel="icon" href="data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\'><text y=\'.9em\' font-size=\'90\'>✦</text></svg>">'
if 'rel="icon"' not in layout:
    layout = layout.replace('<meta charset="UTF-8">', '<meta charset="UTF-8">\n' + favicon)

layout = layout.replace(
    '<span class="topbar-title" id="topbar-title">Home ✨</span>',
    '<span class="topbar-title" id="topbar-title">@yield("page_title", "Home ✨")</span>'
)

layout = layout.replace(
    'onclick="navigate(\'notifikasi\')"', 'onclick="window.location=\'/notifikasi\'"'
).replace(
    'onclick="navigate(\'settings\')"', 'onclick="window.location=\'/settings\'"'
)

write('resources/views/layouts/app.blade.php', layout)

print("=== FIX 2: Page title per halaman ===")
pages = {
    'dashboard':'Home ✨','obat':'Obatku 💊','jadwal':'Jadwal Kontrol 📅',
    'analisa':'Progress-ku 📊','notifikasi':'Notifikasi 🔔','ai':'Tanya MediAI 🤖',
    'siklus':'Siklus-ku 🌸','diet':'Diet & Gerak 🔥','sleep':'Tidurku 😴',
    'jurnal':'Mood Journal 📓','gizi':'Nutrisi & Hidrasi 🥗','lab':'Hasil Lab 🔬',
    'goals':'Goals-ku 🏆','settings':'Pengaturan ⚙️',
}
for pid, title in pages.items():
    path = 'resources/views/' + pid + '/index.blade.php'
    if not os.path.exists(path): continue
    content = read(path)
    if "page_title" not in content:
        content = content.replace(
            "@section('content')",
            "@section('page_title', '" + title + "')\n\n@section('content')"
        )
        write(path, content)

print("=== FIX 3: Hapus toast kalori dari app.js ===")
if os.path.exists('public/js/app.js'):
    js = read('public/js/app.js')
    js = re.sub(r"showToast\(['\"].*?[Kk]alori.*?['\"].*?\);?", "", js)
    js = re.sub(r"showToast\(`.*?[Kk]alori.*?`\);?", "", js)
    write('public/js/app.js', js)

print("=== FIX 4: Topbar - notifikasi & settings link ===")
topbar = read('resources/views/components/topbar.blade.php')
topbar = topbar.replace(
    "onclick=\"navigate('notifikasi')\"", "onclick=\"window.location='/notifikasi'\""
).replace(
    "onclick=\"navigate('settings')\"", "onclick=\"window.location='/settings'\""
)
write('resources/views/components/topbar.blade.php', topbar)

print("=== FIX 5: Sidebar - semua nav link ke route Laravel ===")
sidebar = read('resources/views/components/sidebar.blade.php')
routes = {
    'dashboard':'/', 'obat':'/obat', 'jadwal':'/jadwal', 'analisa':'/analisa',
    'notifikasi':'/notifikasi', 'ai':'/ai', 'siklus':'/siklus', 'diet':'/diet',
    'sleep':'/sleep', 'jurnal':'/jurnal', 'gizi':'/gizi', 'lab':'/lab',
    'goals':'/goals', 'settings':'/settings',
}
for page, url in routes.items():
    active = "{{ request()->is('" + (url.strip('/') if url != '/' else '') + "') ? 'active' : '' }}"
    sidebar = sidebar.replace(
        'class="nav-item active" data-page="' + page + '"',
        'class="nav-item ' + active + '" onclick="window.location=\'' + url + '\'"'
    ).replace(
        'class="nav-item" data-page="' + page + '"',
        'class="nav-item ' + active + '" onclick="window.location=\'' + url + '\'"'
    )
write('resources/views/components/sidebar.blade.php', sidebar)

print("\nSEMUA FIX SELESAI! Refresh browser Ctrl+Shift+R")
