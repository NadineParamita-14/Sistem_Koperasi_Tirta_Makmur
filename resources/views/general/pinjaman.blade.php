@extends('layouts.app')

@section('title', 'Pinjaman Saya')

@section('content')
@if(session('status'))
    <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
        {{ session('status') }}
    </div>
@endif

@php
    $pinjamanRoute = request()->routeIs('admin.*') ? route('admin.pinjaman') : route('user.pinjaman');
    
    // Nilai default agar tidak error saat diakses Admin
    $loans = $loans ?? collect();
    $pinjamanAktif = $pinjamanAktif ?? 0;
    $menungguPersetujuan = $menungguPersetujuan ?? 0;
    $totalSisaHutang = $totalSisaHutang ?? 0;
@endphp

  <!-- ============ HEADER ============ -->
  <section class="page-head page-head--row">
    <div>
      <h1 class="page-title">Pinjaman Saya</h1>
      <p class="page-subtitle">Kelola dan ajukan pinjaman anda</p>
    </div>

    <!-- PRINT -->
    <button type="button" class="btn-print" id="btnPrint" aria-label="Cetak">
      <span class="btn-print__ico">{!! file_get_contents(public_path('icons/print.svg')) !!}</span>
    </button>

    <!-- BTN MODAL -->
    <button type="button" class="btn-main btn-main--icon" id="openLoanModal">
      <span class="btn-main__ico">{!! file_get_contents(public_path('icons/add.svg')) !!}</span>
      Ajukan Pinjaman
    </button>
  </section>

  <!-- ============ SUMMARY GRID ============ -->
  <section class="saving-grid">
    <div class="saving-card saving-card--neutral">
      <div class="saving-title">Pinjaman Aktif</div>
      <div class="saving-desc">Pinjaman yang sedang berjalan</div>
      <div class="saving-value">Rp {{ number_format($pinjamanAktif, 0, ',', '.') }}</div>
    </div>

    <div class="saving-card saving-card--yellow">
      <div class="saving-title">Menunggu Persetujuan</div>
      <div class="saving-desc">Pinjaman yang masih diproses admin</div>
      <div class="saving-value">Rp {{ number_format($menungguPersetujuan, 0, ',', '.') }}</div>
    </div>

    <div class="saving-card saving-card--red">
      <div class="saving-title">Total Sisa Hutang</div>
      <div class="saving-desc">Jumlah hutang yang belum diselesaikan</div>
      <div class="saving-value">Rp {{ number_format($totalSisaHutang, 0, ',', '.') }}</div>
    </div>
  </section>

  <!-- ============ LIST PINJAMAN ============ -->
  <section class="card trans-card">
    <div class="card-head card-head--row">
      <div class="card-head-left">
        <div class="card-head-ico"></div>
        <div>
          <h3 class="card-title">Daftar Pinjaman</h3>
          <p class="card-subtitle">Semua pinjaman yang pernah anda ajukan</p>
        </div>
      </div>
    </div>

    @if(count($loans) === 0)
      <div class="empty empty--center">
        <div class="empty-ico"></div>
        <div class="empty-text">Belum ada pinjaman</div>
      </div>
    @else
    <div class="table">
        <div class="t-head" style="display: grid; grid-template-columns: 90px 70px 1fr 110px 60px 110px 70px 90px; gap: 8px; align-items: center;">
            <div>Tanggal</div>
            <div>Jenis</div>
            <div>Keterangan</div>
            <div class="t-right">Plafon Awal</div>
            <div class="t-center">Tenor</div>
            <div class="t-right">Sisa Hutang</div>
            <div class="t-center">Sisa Tenor</div>
            <div class="t-center">Status</div>
        </div>

        {{-- Update Row (di dalam @foreach): Gunakan grid yang sama persis --}}
        @foreach($loans as $l)
        <div class="t-row" style="display: grid; grid-template-columns: 90px 70px 1fr 110px 60px 110px 70px 90px; gap: 8px; align-items: center;">
            <div>{{ $l->created_at->format('d-m-Y') }}</div>
            <div><span class="t-strong">{{ $l->type }}</span></div>
            <div class="t-muted" style="font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                {{ $l->description ?? '-' }}
            </div>
            <div class="t-right">Rp {{ number_format($l->principal_amount, 0, ',', '.') }}</div>
            <div class="t-center">{{ $l->term_months }} Bln</div>
            <div class="t-right t-strong" style="color: #ea580c;">Rp {{ number_format($l->remaining_amount, 0, ',', '.') }}</div>
            <div class="t-center">
                <span class="badge {{ $l->remaining_tenor > 0 ? 'badge--orange' : 'badge--green' }}">
                    {{ $l->remaining_tenor }}x
                </span>
            </div>
            <div class="t-center">
                <div class="t-badge 
                    @if($l->status == 'approved') t-badge--green 
                    @elseif($l->status == 'pending') t-badge--yellow
                    @else t-badge--red @endif">
                    {{ ucfirst($l->status) }}
                </div>
            </div>
        </div>
        @endforeach
      </div>
    @endif
  </section>

  <!-- ========== MODAL AJUKAN PINJAMAN ========== -->
  <div class="modal" id="loanModal" aria-hidden="true">
      <div class="modal-overlay" id="closeLoanModal"></div>

      <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="loanModalTitle">
          <button type="button" class="modal-close" id="modalCloseBtn" aria-label="Tutup">×</button>

          <h2 class="modal-title" id="loanModalTitle">Ajukan Pinjaman Baru</h2>
          <p class="modal-subtitle">Lengkapi formulir berikut untuk mengajukan pinjaman</p>

          {{-- 
            NOTE: Di web.php belum ada route POST untuk submit pinjaman.
            Untuk sementara form diarahkan ke halaman pinjaman (GET) agar tidak error 404/405.
            Kalau nanti sudah ada route POST (mis. admin.pinjaman.store / user.pinjaman.store), tinggal ganti action+method.
          --}}
            {{-- Baris 120: Ubah action ke route store dan method ke POST --}}
            <form action="{{ route('user.pinjaman.store') }}" method="POST">
                @csrf {{-- WAJIB: Tambahkan ini tepat di bawah tag form --}}

                <label>Jenis Pinjaman</label>
                <div class="loan-type">
                    <label>
                        <input type="radio" name="jenis_pinjaman" value="Panjang" checked>
                        Panjang <span class="hint">(Jasa 1.2%)</span>
                    </label>

                    <label style="margin-left: 15px;">
                        <input type="radio" name="jenis_pinjaman" value="Pendek">
                        Pendek <span class="hint">(Jasa 2%)</span>
                    </label>

                    {{-- Tambahkan Opsi Tempo --}}
                    <label style="margin-left: 15px;">
                        <input type="radio" name="jenis_pinjaman" value="Tempo">
                        Tempo <span class="hint">(Jasa 2% flat)</span>
                    </label>
                </div>

                <label>Jumlah Pinjaman (Rp)</label>
                <input type="number" id="jumlahPinjaman" name="jumlah" class="form-input" required>
                <div id="terbilangText" class="terbilang">Terbilang: -</div>

                <label>Jangka Waktu (Bulan)</label>
                <div id="jangkaWaktuContainer">
                    <input type="number" name="jangka_waktu" id="jangkaWaktu" class="form-input" placeholder="Contoh: 12" required>
                    
                    <input type="text" id="jangkaTempoText" class="form-input" value="Maksimal 3 bulan" readonly style="display: none; background-color: #f3f4f6; color: #64748b;">
                </div>

                <div class="angsuran-box" style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-top: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span id="labelPokok">Angsuran Pokok</span>
                        <span id="pokokValue" style="font-weight: 500;">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; color: #64748b;">
                        <span>Biaya Jasa</span>
                        <span id="jasaValue">Rp 0</span>
                    </div>
                    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 10px 0;">
                    <div style="display: flex; justify-content: space-between; font-weight: bold; color: #1e293b;">
                        <span id="labelAngsuran">Total Angsuran per Bulan</span>
                        <span id="angsuranValue">Rp 0</span>
                    </div>
                </div>

                <label>Keterangan (Opsional)</label>
                <textarea name="keterangan" class="form-input" placeholder="Jelaskan keperluan pinjaman..."></textarea>

                <label class="checkbox" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" required style="width: auto; margin-bottom: 0;"> 
                    <span>Saya menyetujui ketentuan koperasi</span>
                </label>

                <button type="submit" class="btn-submit">Submit</button>
            </form>

      </div>
  </div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("loanModal");
    const openBtn = document.getElementById("openLoanModal");
    const closeOverlay = document.getElementById("closeLoanModal");
    const closeBtn = document.getElementById("modalCloseBtn");
    const printBtn = document.getElementById("btnPrint");

// 1. Ambil elemen yang dibutuhkan
    const jumlahPinjaman = document.getElementById("jumlahPinjaman");
    const angsuranValue = document.getElementById("angsuranValue");
    const labelAngsuran = document.getElementById("labelAngsuran"); // Pastikan ID ini ada di HTML

    // 2. Fungsi Logika Hitung Otomatis
    const calculateLoan = () => {
        const jumlahPinjamanInput = document.getElementById("jumlahPinjaman");
        const jangkaWaktuInput = document.getElementById('jangkaWaktu');
        const jangkaTempoText = document.getElementById('jangkaTempoText');
        
        const pokokValue = document.getElementById("pokokValue");
        const jasaValue = document.getElementById("jasaValue");
        const angsuranValue = document.getElementById("angsuranValue");

        const jumlah = parseInt(jumlahPinjamanInput.value) || 0;
        const jenis = document.querySelector('input[name="jenis_pinjaman"]:checked').value;
        
        let rate = (jenis === 'Panjang') ? 1.2 : 2.0;
        let pokok = 0, jasa = 0, total = 0;

        if (jenis === 'Tempo') {
            // Jika Tempo: Sembunyikan kotak input, munculkan tulisan "Maksimal 3 bulan"
            jangkaWaktuInput.style.display = 'none';
            jangkaTempoText.style.display = 'block';
            
            jangkaWaktuInput.value = 1; // Paksa 1 agar hitungan lunas
            
            pokok = jumlah;
            jasa = jumlah * 0.02; 
            total = pokok + jasa;

            if(labelPokok) labelPokok.innerText = "Jumlah Pinjaman Pokok";
            if(labelAngsuran) labelAngsuran.innerText = "Total Pelunasan (Tempo)";
        } else {
            jangkaWaktuInput.style.display = 'block';
            jangkaTempoText.style.display = 'none';

            const jangka = parseInt(jangkaWaktuInput.value); 

            if (jumlah > 0 && jangka > 0) {
                pokok = jumlah / jangka;
                jasa = jumlah * (rate / 100);
                total = pokok + jasa;
            } else {
                pokok = 0;
                jasa = 0;
                total = 0;
            }

            if(labelPokok) labelPokok.innerText = "Angsuran Pokok (Tanpa Jasa)";
            if(labelAngsuran) labelAngsuran.innerText = "Total Angsuran per Bulan";
        }

        // Update angka ke layar
        pokokValue.innerText = "Rp " + Math.round(pokok).toLocaleString('id-ID');
        jasaValue.innerText = "Rp " + Math.round(jasa).toLocaleString('id-ID');
        angsuranValue.innerText = "Rp " + Math.round(total).toLocaleString('id-ID');
    };

    // 3. Pasang Event Listener
    if (jumlahPinjaman) {
        jumlahPinjaman.addEventListener("input", calculateLoan);
    }
    const jangkaWaktuInput = document.getElementById('jangkaWaktu');
    if (jangkaWaktuInput) {
        jangkaWaktuInput.addEventListener("input", calculateLoan);
    }
    
    document.querySelectorAll('input[name="jenis_pinjaman"]').forEach(r => {
        r.addEventListener('change', calculateLoan);
    });

    // Pastikan custom select juga memicu hitungan saat opsi diklik
    document.querySelectorAll("#jangkaSelect .options li").forEach(opt => {
        opt.addEventListener("click", () => {
            // Beri sedikit delay agar nilai hidden input 'jangkaWaktu' terupdate dulu
            setTimeout(calculateLoan, 50);
        });
    });

    // PRINT
    if (printBtn) {
        printBtn.addEventListener("click", function (e) {
            e.preventDefault();
            window.print();
        });
    }

    // MODAL
    const openModal = () => {
        if (!modal) return;
        modal.classList.add("show");
        modal.setAttribute("aria-hidden", "false");
    };

    const closeModal = () => {
        if (!modal) return;
        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");
    };

    if (openBtn) openBtn.addEventListener("click", openModal);
    if (closeOverlay) closeOverlay.addEventListener("click", closeModal);
    if (closeBtn) closeBtn.addEventListener("click", closeModal);

    // Close with ESC
    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape") closeModal();
    });

    // ==== KONVERSI ANGKA KE TERBILANG ====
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

    // ==== HANDLE INPUT JUMLAH PINJAMAN ====
    const terbilangText = document.getElementById("terbilangText");

    if (jumlahPinjaman && terbilangText) {
        jumlahPinjaman.addEventListener("input", function () {
            const val = parseInt(this.value) || 0;
            terbilangText.innerText = "Terbilang: " + terbilang(val).trim() + " rupiah";
        });
    }

    // CUSTOM SELECT JANGKA WAKTU
    const selectBox = document.getElementById('jangkaSelect');
    if (selectBox) {
        const selected = selectBox.querySelector('.selected');
        const options = selectBox.querySelector('.options');
        const items = options ? options.querySelectorAll('li') : [];
        const hidden = document.getElementById('jangkaWaktu');

        if (selected && options) {
            selected.addEventListener('click', (e) => {
                e.stopPropagation();
                options.style.display = options.style.display === 'block' ? 'none' : 'block';
            });

        items.forEach(item => {
            item.addEventListener('click', () => {
                selected.innerText = item.innerText;
                if (hidden) hidden.value = item.dataset.value;
                options.style.display = 'none';
                
                // TAMBAHKAN INI: Agar hitungan langsung berubah saat jangka waktu dipilih
                calculateLoan(); 
            });
        });

            // close options on outside click
            document.addEventListener('click', () => {
                options.style.display = 'none';
            });
        }
    }
});
</script>
@endsection