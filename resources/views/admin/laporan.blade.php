@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

    <section class="page-head">
    <h1 class="page-title">Laporan</h1>
    <p class="page-subtitle">Unduh laporan koperasi dalam format PDF atau Excel</p>
    </section>

    <section class="report-grid">

    {{-- Laporan Anggota --}}
    <div class="report-card">
        <div class="report-head">
        <div class="report-icon report-icon--navy">
            {!! file_get_contents(public_path('icons/member.svg')) !!}
        </div>
        <div>
            <h3>Laporan Anggota</h3>
            <p>Data lengkap semua anggota koperasi</p>
        </div>
        </div>

        <div class="report-actions">
        <button class="report-btn">PDF</button>
        <button class="report-btn">Excel</button>
        </div>
    </div>

    {{-- Laporan Simpanan --}}
    <div class="report-card">
        <div class="report-head">
        <div class="report-icon report-icon--teal">
            {!! file_get_contents(public_path('icons/simpanan.svg')) !!}
        </div>
        <div>
            <h3>Laporan Simpanan</h3>
            <p>Data lengkap seluruh simpanan anggota</p>
        </div>
        </div>

        <div class="report-actions">
        <button class="report-btn">PDF</button>
        <button class="report-btn">Excel</button>
        </div>
    </div>

    {{-- Laporan Pinjaman --}}
    <div class="report-card">
        <div class="report-head">
        <div class="report-icon report-icon--red">
            {!! file_get_contents(public_path('icons/pinjaman.svg')) !!}
        </div>
        <div>
            <h3>Laporan Pinjaman</h3>
            <p>Data lengkap seluruh pinjaman anggota</p>
        </div>
        </div>

        <div class="report-actions">
        <button class="report-btn">PDF</button>
        <button class="report-btn">Excel</button>
        </div>
    </div>

    {{-- Laporan SHU --}}
    <div class="report-card">
        <div class="report-head">
        <div class="report-icon report-icon--yellow">
            {!! file_get_contents(public_path('icons/SHU.svg')) !!}
        </div>
        <div>
            <h3>Laporan SHU</h3>
            <p>Data lengkap distribusi SHU anggota</p>
        </div>
        </div>

        <div class="report-actions">
        <button class="report-btn">PDF</button>
        <button class="report-btn">Excel</button>
        </div>
    </div>

    </section>

    <section class="card report-info">
    <h3 class="card-title">Tentang Laporan</h3>
    <p class="card-subtitle">
        Fitur ekspor laporan ke format PDF dan Excel sedang dalam pengembangan.
        Nantinya laporan dapat digunakan untuk audit dan dokumentasi koperasi.
    </p>
    </section>

@endsection
