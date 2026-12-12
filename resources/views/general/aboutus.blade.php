@extends('layouts.app')
@section('title', 'About Us')

@section('content')

<section class="about-header">
    <div class="about-icon">
        <i class="bi bi-building"></i>
    </div>
    <h1 class="about-title">Koperasi Sejahtera Bersama</h1>
    <p class="about-subtitle">
        Membangun kesejahteraan anggota melalui layanan simpan pinjam yang amanah,
        transparan, dan profesional sejak tahun 2010.
    </p>
</section>

<section class="about-stats">
    <div class="stat-card">
        <div class="stat-value">500+</div>
        <div class="stat-label">Anggota Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">14</div>
        <div class="stat-label">Tahun Berdiri</div>
    </div>
</section>

<section class="about-box">
    <div class="about-box-icon">
        <i class="bi bi-people"></i>
    </div>

    <h3 class="about-box-title">Tentang Kami</h3>

    <p class="about-box-text">
        Koperasi Sejahtera Bersama didirikan pada tahun 2010 dengan tujuan membantu anggota
        dalam mengelola keuangan secara lebih baik. Kami menyediakan layanan simpanan pokok,
        simpanan wajib, simpanan sukarela, serta fasilitas pinjaman dengan bunga kompetitif.
        Setiap tahun, Sisa Hasil Usaha (SHU) dibagikan secara adil kepada seluruh anggota
        berdasarkan kontribusi simpanan dan pinjaman masing-masing.
    </p>

    <p class="about-box-text">
        Dengan prinsip keterbukaan dan gotong royong, kami berkomitmen untuk terus berkembang
        dan memberikan manfaat nyata bagi seluruh anggota koperasi.
    </p>
</section>

<section class="about-box">
    <h3 class="about-box-title">Hubungi Kami</h3>

    <div class="contact-item">
        <i class="bi bi-envelope"></i>
        info@koperasisejahtera.co.id
    </div>

    <div class="contact-item">
        <i class="bi bi-telephone"></i>
        (021) 1234-5678
    </div>

    <div class="contact-item">
        <i class="bi bi-geo-alt"></i>
        Jl. Koperasi No. 123, Jakarta Selatan, DKI Jakarta 12345
    </div>
</section>

@endsection
