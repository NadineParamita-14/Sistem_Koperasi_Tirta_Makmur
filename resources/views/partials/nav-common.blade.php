@php
  // Paling aman: deteksi dari route name yang sedang aktif
  // Kalau sedang di route admin.* => prefix admin.
  // Selain itu => user.
  $routePrefix = request()->routeIs('admin.*') ? 'admin.' : 'user.';
@endphp

<div class="nav-group">
  <div class="nav-title">MENU UTAMA</div>

  <a class="nav-item {{ request()->routeIs($routePrefix.'dashboard') ? 'is-active' : '' }}"
     href="{{ route($routePrefix.'dashboard') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/dashboard.svg')) !!}</span>
    <span class="nav-label">Dashboard</span>
    <span class="nav-chevron">›</span>
  </a>
</div>

<div class="nav-group">
  <div class="nav-title">KEANGGOTAAN</div>

  <a class="nav-item {{ request()->routeIs($routePrefix.'simpanan') ? 'is-active' : '' }}"
     href="{{ route($routePrefix.'simpanan') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/simpanan.svg')) !!}</span>
    <span class="nav-label">Simpanan</span>
    <span class="nav-chevron">›</span>
  </a>

  <a class="nav-item {{ request()->routeIs($routePrefix.'pinjaman') ? 'is-active' : '' }}"
     href="{{ route($routePrefix.'pinjaman') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/pinjaman.svg')) !!}</span>
    <span class="nav-label">Pinjaman</span>
    <span class="nav-chevron">›</span>
  </a>

  <a class="nav-item {{ request()->routeIs($routePrefix.'shu') ? 'is-active' : '' }}"
     href="{{ route($routePrefix.'shu') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/SHU.svg')) !!}</span>
    <span class="nav-label">SHU</span>
    <span class="nav-chevron">›</span>
  </a>
</div>
