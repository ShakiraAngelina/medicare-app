<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>"><text y='.9em' font-size='90'>?</text></svg>">
<title>@yield('title', 'MediCare')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@stack('styles')
</head>
<body>
<div class="app-shell">
@include('components.sidebar')
<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>
<div class="main-area">
@yield('content')
</div>
</div>
@include('components.bottom-nav')
@include('components.toast')
@include('modals.add-med')
@include('modals.med-detail')
@include('modals.edit-med')
@include('modals.upload-resep')
@include('modals.upload-lab')
@include('modals.add-jadwal')
@include('modals.add-siklus')
@include('modals.add-goal')
@include('modals.edit-goal')
@include('modals.portion')
@include('modals.change-pin')
@include('modals.resep-detail')
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
