@extends('layouts.app')
@section('title', 'Kelola SHU')

@section('content')

<section class="shu-head" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1 class="shu-title">Kelola SHU</h1>
        <p class="shu-subtitle">Atur dan distribusikan SHU tahunan</p>
    </div>

    <button type="button" class="btn-main btn-main--icon" id="openShuModal">
        <span class="btn-main__ico">{!! file_get_contents(public_path('icons/add.svg')) !!}</span>
        Tambah Periode SHU
    </button>
</section>

<section class="card trans-card">
    <div class="card-head card-head--row">
        <div>
            <h3 class="card-title">Daftar Periode SHU</h3>
            <p class="card-subtitle">Riwayat SHU tahunan</p>
        </div>
    </div>

    {{-- Cek apakah variabel $shuPeriods ada dan tidak kosong --}}
    @if(isset($shuPeriods) && $shuPeriods->count() > 0)
        <div class="table-responsive" style="margin-top: 20px;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px;">Tahun</th>
                        <th style="padding: 12px;">Total SHU</th>
                        <th style="padding: 12px;">% Simpanan</th>
                        <th style="padding: 12px;">% Pinjaman</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shuPeriods as $shu)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px; font-weight: bold;">{{ $shu->tahun }}</td>
                            <td style="padding: 12px;">Rp {{ number_format($shu->total_shu, 0, ',', '.') }}</td>
                            <td style="padding: 12px;">{{ $shu->persen_simpanan }}%</td>
                            <td style="padding: 12px;">{{ $shu->persen_pinjaman }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        {{-- Tampilan jika kosong --}}
        <div class="empty empty--center" style="margin-top: 40px;">
            <div class="empty-ico" style="opacity: 0.5;">
                {!! file_get_contents(public_path('icons/history.svg')) !!}
            </div>
            <div class="empty-text" style="font-weight: bold; margin-top: 10px;">Belum ada periode SHU</div>
            <div class="empty-desc" style="color: #64748b; font-size: 14px;">Buat periode SHU baru untuk memulai</div>
        </div>
    @endif
</section>

<div class="modal" id="shuModal" aria-hidden="true">
    <div class="modal-overlay" id="closeShuModal"></div>

    <div class="modal-box" role="dialog" aria-modal="true">
        <button type="button" class="modal-close" id="modalCloseBtn" aria-label="Tutup">×</button>

        <h2 class="modal-title">Periode SHU Baru</h2>
        <p class="modal-subtitle">Buat periode SHU baru untuk didistribusikan</p>

        <form action="{{ route('admin.kelola_shu.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Tahun Periode</label>
                <input type="number" name="tahun" class="form-input" value="{{ date('Y') }}" required>
            </div>

            {{-- TARUH KODE BARU KAMU DI SINI --}}
            <div class="form-group">
                <label>Total SHU Setahun (Rp)</label>
                <input type="number" name="total_shu_setahun" class="form-input" id="in_total_shu" placeholder="Contoh: 45900000" required>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <div class="form-group">
                    <label>Total Jasa Simpanan (All)</label>
                    <input type="number" name="total_jasa_simpanan_all" class="form-input" id="in_jasa_simpanan" placeholder="Contoh: 1923890000" required>
                </div>
                <div class="form-group">
                    <label>Total Jasa Pinjaman (All)</label>
                    <input type="number" name="total_jasa_pinjaman_all" class="form-input" id="in_jasa_pinjaman" placeholder="Contoh: 348080000" required>
                </div>
            </div>

            <div style="background:#f1f5f9; padding:10px; border-radius:8px; margin-top:10px; font-size:12px; border: 1px solid #cbd5e1;">
                <strong>Preview Koefisien (20% Bagian):</strong>
                <div id="preview_hasil" style="font-family: monospace; margin-top: 5px; color: #0f172a;">
                    Simpanan: 0 | Pinjaman: 0
                </div>
            </div>

            <div class="modal-actions" style="margin-top: 20px;">
                <button type="button" class="btn-mini" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-main">Simpan Periode SHU</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // === LOGIKA MODAL ===
    const modal = document.getElementById("shuModal");
    const openBtn = document.getElementById("openShuModal");
    const closeOverlay = document.getElementById("closeShuModal");
    const closeBtn = document.getElementById("modalCloseBtn");

    const openModal = () => {
        modal.classList.add("show");
        modal.setAttribute("aria-hidden", "false");
    };

    const closeModal = () => {
        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");
    };

    if (openBtn) openBtn.addEventListener("click", openModal);
    if (closeOverlay) closeOverlay.addEventListener("click", closeModal);
    if (closeBtn) closeBtn.addEventListener("click", closeModal);


    // ==== FUNGSI KONVERSI ANGKA KE TERBILANG ====
    function terbilang(n) {
        n = Math.floor(n);
        if (n === 0) return "nol";

        const angka = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan"];
        const tingkat = ["", "ribu", "juta", "milyar", "triliun", "quadriliun", "quintiliun"];

        let hasil = "";
        let tingkatIndex = 0;

        while (n > 0) {
            let grup = n % 1000;
            if (grup !== 0) {
                let grupTerbilang = "";

                let ratus = Math.floor(grup / 100);
                let puluh = Math.floor((grup % 100) / 10);
                let satuan = grup % 10;

                if (ratus > 0) {
                    grupTerbilang += (ratus === 1 ? "seratus" : angka[ratus] + " ratus") + " ";
                }

                if (puluh > 0) {
                    if (puluh === 1) {
                        if (satuan === 0) {
                            grupTerbilang += "sepuluh ";
                        } else if (satuan === 1) {
                            grupTerbilang += "sebelas ";
                        } else {
                            grupTerbilang += angka[satuan] + " belas ";
                        }
                        satuan = 0;
                    } else {
                        grupTerbilang += angka[puluh] + " puluh ";
                    }
                }

                if (satuan > 0) {
                    if (tingkatIndex === 1 && grup === 1) {
                        grupTerbilang = "seribu ";
                    } else {
                        grupTerbilang += angka[satuan] + " ";
                    }
                }

                if (tingkat[tingkatIndex] !== "") {
                    grupTerbilang += tingkat[tingkatIndex] + " ";
                }

                hasil = grupTerbilang + hasil;
            }

            n = Math.floor(n / 1000);
            tingkatIndex++;
        }

        return hasil.trim();
    }


    // === LOGIKA BARU: KALKULASI KOEFISIEN DESIMAL (ALUR NADINE) ===
    const inTotalShu = document.getElementById("in_total_shu");
    const inSimpananAll = document.getElementById("in_jasa_simpanan");
    const inPinjamanAll = document.getElementById("in_jasa_pinjaman");
    
    const terbilangText = document.getElementById("terbilangTotalShu"); // Jika elemen ID ini masih ada di HTML
    const previewHasil = document.getElementById("preview_hasil");

    const calculateKoefisien = () => {
        const total = parseFloat(inTotalShu.value) || 0;
        const sAll = parseFloat(inSimpananAll.value) || 0;
        const pAll = parseFloat(inPinjamanAll.value) || 0;

        // 1. Update Terbilang untuk Total SHU Setahun
        if (terbilangText) {
            terbilangText.innerText = "Terbilang: " + terbilang(total) + " rupiah";
        }

        // 2. Hitung Jatah SHU Anggota (20% dari Total SHU)
        const jatahAnggota = total * 0.20;

        // 3. Hitung Koefisien Desimal (Jatah / Total Jasa Seluruh Anggota)
        // Kita gunakan toFixed(10) agar muncul 10 angka di belakang koma seperti permintaanmu
        const koefS = sAll > 0 ? (jatahAnggota / sAll).toFixed(10) : "0.0000000000";
        const koefP = pAll > 0 ? (jatahAnggota / pAll).toFixed(10) : "0.0000000000";

        // 4. Update Tampilan Preview di Modal
        if (previewHasil) {
            previewHasil.innerHTML = `
                Simpanan: <b style="color:#16a34a">${koefS}</b> | 
                Pinjaman: <b style="color:#16a34a">${koefP}</b>
            `;
        }
    };

    // Pasang Event Listener agar perhitungan berjalan otomatis saat mengetik
    [inTotalShu, inSimpananAll, inPinjamanAll].forEach(input => {
        if(input) input.addEventListener("input", calculateKoefisien);
    });
});
</script>
@endsection