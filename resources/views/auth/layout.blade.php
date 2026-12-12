<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Auth')</title>

    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;800&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="{{ asset('css/auth-login.css') }}">
</head>
<body>
    <main class="auth">
        {{-- LEFT --}}
        <section class="auth-left">
            <div class="auth-left__inner">
                <div class="brand">
                    <div class="brand__logo">
                        <img src="{{ asset('images/logo blue.svg') }}" alt="Logo">
                    </div>
                    <div class="brand__text">
                        <div class="brand__small">Perumda Air Minum</div>
                        <div class="brand__name">Tirta Mulia Pemalang</div>
                    </div>
                </div>

                <h1 class="headline">
                    Sistem Manajemen<br>
                    Koperasi Tirta Makmur
                </h1>

                <p class="subhead">
                    Kelola simpanan, pinjaman, dan SHU anggota
                    dengan mudah dan aman dalam satu platform
                    terintegrasi.
                </p>

                <ul class="features">
                    <li>Manajemen Simpanan</li>
                    <li>Pinjaman dengan Perhitungan Otomatis</li>
                    <li>Pembagian SHU Transparan</li>
                    <li>Laporan Real-time</li>
                </ul>
            </div>
        </section>

        {{-- RIGHT --}}
        <section class="auth-right">
            @yield('content')
        </section>
    </main>

    @stack('scripts')
</body>
</html>
