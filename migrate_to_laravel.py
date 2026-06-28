import os

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

def write(path, content):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print('  [OK] ' + path)

def extract_page(page_id):
    start = 'id="page-' + page_id + '">'
    s = html.find(start)
    if s == -1: return ''
    s += len(start)
    depth, i = 1, s
    while i < len(html) and depth > 0:
        o = html.find('<div', i)
        c = html.find('</div>', i)
        if o == -1: o = len(html)
        if c == -1: break
        if o < c:
            depth += 1
            i = o + 4
        else:
            depth -= 1
            i = c + 6
    return html[s:i-6].strip()

def extract_modal(modal_id):
    start = 'id="' + modal_id + '">'
    s = html.find(start)
    if s == -1: return ''
    s2 = html.rfind('<div class="modal-overlay"', 0, s)
    depth, i = 1, s + len(start)
    while i < len(html) and depth > 0:
        o = html.find('<div', i)
        c = html.find('</div>', i)
        if o == -1: o = len(html)
        if c == -1: break
        if o < c:
            depth += 1
            i = o + 4
        else:
            depth -= 1
            i = c + 6
    return html[s2:i].strip()

layout = '<!DOCTYPE html>\n<html lang="id">\n<head>\n<meta charset="UTF-8">\n<title>@yield(\'title\', \'MediCare\')</title>\n<link rel="preconnect" href="https://fonts.googleapis.com">\n<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">\n<link rel="stylesheet" href="{{ asset(\'css/style.css\') }}">\n@stack(\'styles\')\n</head>\n<body>\n<div class="app-shell">\n@include(\'components.sidebar\')\n<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>\n<div class="main-area">\n@include(\'components.topbar\')\n@yield(\'content\')\n</div>\n</div>\n@include(\'components.bottom-nav\')\n@include(\'components.toast\')\n@include(\'modals.add-med\')\n@include(\'modals.med-detail\')\n@include(\'modals.edit-med\')\n@include(\'modals.upload-resep\')\n@include(\'modals.upload-lab\')\n@include(\'modals.add-jadwal\')\n@include(\'modals.add-siklus\')\n@include(\'modals.add-goal\')\n@include(\'modals.edit-goal\')\n@include(\'modals.portion\')\n@include(\'modals.change-pin\')\n@include(\'modals.resep-detail\')\n<script src="{{ asset(\'js/app.js\') }}"></script>\n@stack(\'scripts\')\n</body>\n</html>'
write('resources/views/layouts/app.blade.php', layout)

s1 = html.find('<aside class="sidebar"')
s2 = html.find('<div class="sidebar-overlay"')
write('resources/views/components/sidebar.blade.php', html[s1:s2] + '</aside>')

t1 = html.find('<div class="mobile-topbar">')
t2 = html.find('<!-- \u2550\u2550\u2550\u2550\u2550\u2550 PAGE: DASHBOARD')
write('resources/views/components/topbar.blade.php', html[t1:t2])

n1 = html.find('<nav class="bottom-nav">')
n2 = html.find('</nav>', n1) + 6
write('resources/views/components/bottom-nav.blade.php', html[n1:n2])
write('resources/views/components/toast.blade.php', '<div class="toast" id="toast"></div>')

pages = [
    ('dashboard','Home'),('obat','Obatku'),('jadwal','Jadwal'),
    ('analisa','Analisa'),('notifikasi','Notifikasi'),('siklus','Siklus'),
    ('diet','Diet'),('sleep','Sleep'),('jurnal','Jurnal'),
    ('gizi','Gizi'),('goals','Goals'),('lab','Lab'),
    ('ai','AI'),('settings','Settings'),
]
for pid, title in pages:
    c = extract_page(pid)
    if not c:
        print('SKIP ' + pid)
        continue
    blade = "@extends('layouts.app')\n@section('title','" + title + "')\n@section('content')\n" + c + "\n@endsection\n"
    write('resources/views/' + pid + '/index.blade.php', blade)

modals = [
    ('modal-add-med','add-med'),('modal-med-detail','med-detail'),
    ('modal-edit-med','edit-med'),('modal-upload-resep','upload-resep'),
    ('modal-upload-lab','upload-lab'),('modal-add-jadwal','add-jadwal'),
    ('modal-add-cycle','add-siklus'),('modal-add-goal','add-goal'),
    ('modal-edit-goal','edit-goal'),('modal-portion','portion'),
    ('modal-change-pin','change-pin'),('modal-resep-detail','resep-detail'),
]
for mid, bn in modals:
    c = extract_modal(mid)
    if not c:
        print('SKIP ' + mid)
        continue
    write('resources/views/modals/' + bn + '.blade.php', c)

route_list = [
    ('/', 'dashboard'),
    ('/obat', 'obat'),
    ('/jadwal', 'jadwal'),
    ('/analisa', 'analisa'),
    ('/notifikasi', 'notifikasi'),
    ('/siklus', 'siklus'),
    ('/diet', 'diet'),
    ('/sleep', 'sleep'),
    ('/jurnal', 'jurnal'),
    ('/gizi', 'gizi'),
    ('/goals', 'goals'),
    ('/lab', 'lab'),
    ('/ai', 'ai'),
    ('/settings', 'settings'),
]
route_lines = ["<?php", "use Illuminate\\Support\\Facades\\Route;", ""]
for url, name in route_list:
    route_lines.append("Route::get('" + url + "', fn() => view('" + name + ".index'))->name('" + name + "');")
write('routes/web.php', '\n'.join(route_lines))

print('SELESAI! Jalankan: php artisan serve')
