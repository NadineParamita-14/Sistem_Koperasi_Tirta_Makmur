<div class="nav-group">
  <div class="nav-title">ADMINISTRASI</div>

  <a class="nav-item {{ request()->routeIs('admin.kelola_anggota') ? 'is-active' : '' }}"
     href="{{ route('admin.kelola_anggota') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/member.svg')) !!}</span>
    <span class="nav-label">Anggota</span>
    <span class="nav-chevron">›</span>
  </a>

  <a class="nav-item {{ request()->routeIs('admin.kelola_simpanan') ? 'is-active' : '' }}"
     href="{{ route('admin.kelola_simpanan') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/simpanan.svg')) !!}</span>
    <span class="nav-label">Kelola Simpanan</span>
    <span class="nav-chevron">›</span>
  </a>

  <a class="nav-item {{ request()->routeIs('admin.kelola_pinjaman') ? 'is-active' : '' }}"
     href="{{ route('admin.kelola_pinjaman') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/pinjaman.svg')) !!}</span>
    <span class="nav-label">Kelola Pinjaman</span>
    <span class="nav-chevron">›</span>
  </a>

  <a class="nav-item {{ request()->routeIs('admin.kelola_shu') ? 'is-active' : '' }}"
     href="{{ route('admin.kelola_shu') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/SHU.svg')) !!}</span>
    <span class="nav-label">Kelola SHU</span>
    <span class="nav-chevron">›</span>
  </a>

  <a class="nav-item {{ request()->routeIs('admin.laporan') ? 'is-active' : '' }}"
     href="{{ route('admin.laporan') }}">
    <span class="nav-ico">{!! file_get_contents(public_path('icons/laporan.svg')) !!}</span>
    <span class="nav-label">Laporan</span>
    <span class="nav-chevron">›</span>
  </a>
</div>
