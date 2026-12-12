<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin" id="adminRoot">
  {{-- Sidebar --}}
  @include('partials.sidebar')

  {{-- Overlay sidebar (untuk toggle sidebar) --}}
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <div class="app">
    {{-- Topbar --}}
    @include('partials.topbar')

    <main class="content">
      @yield('content')
    </main>
  </div>

  {{-- Komponen Notifikasi (wajib id-nya: notification-overlay & notification-sidebar) --}}
  @include('general.notifikasi')

  {{-- JS utama --}}
  <script src="{{ asset('js/admin.js') }}"></script>

  {{-- Script dari halaman (kalau pakai @section('scripts')) --}}
  @yield('scripts')

  {{-- Script dari halaman (kalau pakai @push('scripts')) --}}
  @stack('scripts')

  {{-- Fungsi toggle notifikasi (overlay + drawer) --}}
  <script>
    function toggleNotif() {
      const sidebar = document.getElementById('notification-sidebar');
      const overlay = document.getElementById('notification-overlay');

      if (!sidebar || !overlay) return;

      sidebar.classList.toggle('active');
      overlay.classList.toggle('active');

      // kunci scroll saat notif terbuka
      document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'auto';
    }
  </script>
</body>
</html>
