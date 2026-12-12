@php
    $profilRoute  = request()->routeIs('admin.*') ? route('admin.profil')  : route('user.profil');
    $aboutusRoute = request()->routeIs('admin.*') ? route('admin.aboutus') : route('user.aboutus');
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar__brand">
        <div class="brand-mark">
            <img src="{{ asset('images/logo blue.svg') }}" alt="Logo" class="brand-logo">
        </div>
        <div class="brand-text">
            <div class="brand-small">Sistem Manajemen Koperasi</div>
            <div class="brand-name">PDAM Tirta Mulia Pemalang</div>
        </div>
    </div>

    <nav class="nav">
        @include('partials.nav-common')
        @include('partials.nav-admin')
    </nav>

    <div class="sidebar__footer">
        <a class="pill" href="{{ $profilRoute }}">
            <span class="pill-ico"></span>
            <div class="pill-text">
                <div class="pill-name">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="pill-role">Administrator</div>
            </div>
        </a>

        <div class="sidebar__footer-actions">
            <a class="btn-ghost" href="{{ $aboutusRoute }}">
                <span class="btn-ico">{!! file_get_contents(public_path('icons/setting.svg')) !!}</span>
                <span class="btn-label">About Us</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-ghost btn-logout" title="Keluar" style="border:none;background:transparent;padding:0;cursor:pointer;">
                    <span class="btn-ico">{!! file_get_contents(public_path('icons/logout.svg')) !!}</span>
                </button>
            </form>
        </div>
    </div>
</aside>
