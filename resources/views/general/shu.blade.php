@extends('layouts.app')
@section('title', 'Sisa Hasil Usaha (SHU)')

@section('content')
<section class="page-head page-head--row">
    <div>
        <h1 class="page-title">Sisa Hasil Usaha (SHU)</h1>
        <p class="page-subtitle">Riwayat pembagian SHU tahunan Anda</p>
    </div>

   <div class="total-shu-box">
    <div class="shu-icon">
        {!! file_get_contents(public_path('icons/chart.svg')) !!}
    </div>
    <div class="shu-info">
        <div class="shu-label">Total SHU diterima</div>
        <div class="shu-value">Rp {{ number_format($totalSHU, 0, ',', '.') }}</div>
    </div>
</div>
</section>


{{-- === Riwayat SHU Box === --}}
<section class="card">
    <div class="card-head card-head--row">
        <div class="card-head-left">
            <div class="card-head-ico">
            </div>
            <div>
                <h3 class="card-title">Riwayat SHU</h3>
                <p class="card-subtitle">SHU dihitung berdasarkan kontribusi simpanan dan pinjaman Anda</p>
            </div>
        </div>
    </div>

    @if(count($riwayatSHU) === 0)
        <div class="empty empty--center">
            <div class="empty-ico">
                {!! file_get_contents(public_path('icons/piechart.svg')) !!}
            </div>
            <div class="empty-text">
                Belum ada SHU yang dibagikan<br>
                SHU akan dibagikan pada akhir tahun buku
            </div>
        </div>
    @else
        <div class="table-responsive">
            <div class="table">
                <div class="t-head" style="grid-template-columns: 80px 1fr 1fr 1fr 1fr 1fr;">
                    <div>Tahun</div>
                    <div>Jasa Simpanan</div>
                    <div>Jasa Pinjaman</div>
                    <div>SHU Simpanan</div>
                    <div>SHU Pinjaman</div>
                    <div class="t-right">Total Terima</div>
                </div>

                @foreach($riwayatSHU as $r)
                    @php
                        // Hitung nominal SHU berdasarkan desimal dari admin
                        $hasilSimpanan = $r->user_jasa_simpanan * $r->koefisien_simpanan;
                        $hasilPinjaman = $r->user_jasa_pinjaman * $r->koefisien_pinjaman;
                        $totalTerima = $hasilSimpanan + $hasilPinjaman;
                    @endphp
                    <div class="t-row" style="grid-template-columns: 80px 1fr 1fr 1fr 1fr 1fr; align-items: center;">
                        <div style="font-weight: 600;">{{ $r->tahun }}</div>
                        
                        {{-- Nominal Jasa User (Contoh: 800.000) --}}
                        <div style="font-size: 13px;">Rp {{ number_format($r->user_jasa_simpanan, 0, ',', '.') }}</div>
                        <div style="font-size: 13px;">Rp {{ number_format($r->user_jasa_pinjaman, 0, ',', '.') }}</div>
                        
                        {{-- Hasil SHU (Jasa x Desimal) --}}
                        <div style="color: #16a34a; font-size: 13px; font-weight: 600;">
                            + Rp {{ number_format($hasilSimpanan, 0, ',', '.') }}
                        </div>
                        <div style="color: #16a34a; font-size: 13px; font-weight: 600;">
                            + Rp {{ number_format($hasilPinjaman, 0, ',', '.') }}
                        </div>
                        
                        {{-- Total Keseluruhan --}}
                        <div class="t-right" style="font-weight: 800; color: #1b294b;">
                            Rp {{ number_format($totalTerima, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>


{{-- === Tentang SHU === --}}
<section class="card" style="
    background:#E9FCE9;
    border-left:6px solid #4ade80;
    margin-top:20px;
    padding:12px 16px;
    min-height:auto !important;
    height:auto !important;
">
    <h3 style="font-weight:700;font-size:17px;margin-bottom:8px;">Tentang SHU</h3>
    <p style="font-size:14px;color:#4b5563;line-height:1.5">
        Sisa Hasil Usaha (SHU) adalah keuntungan koperasi yang dibagikan kepada anggota berdasarkan partisipasi masing-masing.
        Tahun ini, SHU dibagikan sebesar <b>20% dari total keuntungan koperasi</b> yang dialokasikan untuk jasa anggota, kemudian dibagi secara proporsional berdasarkan total jasa simpanan dan jasa pinjaman Anda selama satu tahun buku.
    </p>
</section>


@endsection
