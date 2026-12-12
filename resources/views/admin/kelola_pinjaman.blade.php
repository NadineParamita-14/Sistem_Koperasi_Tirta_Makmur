@extends('layouts.app')
@section('title', 'Kelola Pinjaman')

@section('content')
@php
    // Memberikan nilai default agar tidak crash jika controller lupa mengirim data
    $loans = $loans ?? collect(); // Menggunakan collection kosong jika $loans tidak ada
    $pendingCount = $pendingCount ?? 0;
    $activeLoanSum = $activeLoanSum ?? 0;
    $totalDebt = $totalDebt ?? 0;
    $q = $q ?? '';
@endphp

<section class="page-head page-head--column">
    <div>
        <h1 class="page-title">Kelola Pinjaman</h1>
        <p class="page-subtitle">Proses permohonan dan pantau pinjaman anggota</p>
    </div>
</section>

{{-- ==== KOTAK STATISTIK (Menggunakan variabel dari Controller) ==== --}}
<section class="loan-stats">
    <div class="loan-box loan-yellow">
        <div class="loan-icon">{!! file_get_contents(public_path('icons/clock.svg')) !!}</div>
        <div class="loan-meta">
            <div class="loan-label">Menunggu Persetujuan</div>
            <div class="loan-value">{{ $pendingCount }}</div> {{-- --}}
        </div>
    </div>

    <div class="loan-box loan-blue">
        <div class="loan-icon">{!! file_get_contents(public_path('icons/pinjaman.svg')) !!}</div>
        <div class="loan-meta">
            <div class="loan-label">Pinjaman Aktif</div>
            <div class="loan-value">Rp {{ number_format($activeLoanSum, 0, ',', '.') }}</div> {{-- --}}
        </div>
    </div>

    <div class="loan-box loan-red">
        <div class="loan-icon">{!! file_get_contents(public_path('icons/danger.svg')) !!}</div>
        <div class="loan-meta">
            <div class="loan-label">Total Sisa Hutang</div>
            <div class="loan-value">Rp {{ number_format($totalDebt, 0, ',', '.') }}</div> {{-- --}}
        </div>
    </div>
</section>

{{-- ==== DAFTAR PINJAMAN ==== --}} 
<section class="loan-table card">
    <div class="loan-table-head" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; border-bottom: 2px solid #f1f5f9; margin-bottom: 20px;">
        <div class="loan-title-group">
            <h3 style="margin:0;">Daftar Pinjaman</h3>
            <p style="margin:0; color:#64748b; font-size:13px;">Semua permohonan dan pinjaman aktif</p>
        </div>

        <div style="display: flex; gap: 12px; align-items: center;">
            {{-- Tombol Ajukan (Tambahkan height: 40px dan hapus padding berlebih) --}}
            <button type="button" class="btn-main" onclick="document.getElementById('adminLoanModal').style.display='flex'" style="height: 40px; padding: 0 15px; display: flex; align-items: center; gap: 8px;">
                <span class="btn-main__ico" style="margin:0;">{!! file_get_contents(public_path('icons/add.svg')) !!}</span>
                Ajukan Pinjaman
            </button>

            <div class="loan-search">
                <form action="{{ route('admin.kelola_pinjaman') }}" method="GET">
                    <span class="search-icon">{!! file_get_contents(public_path('icons/search.svg')) !!}</span>
                    {{-- Tambahkan height: 40px di sini juga --}}
                    <input type="text" name="q" class="search-input" placeholder="Cari pinjaman..." value="{{ $q }}" style="height: 40px;">
                </form>
            </div>
        </div>
    </div>  

    {{-- 2. HEADER TABEL DENGAN 8 KOLOM --}}
    <div class="t-head">
        <div>Anggota</div>
        <div class="t-center">Jenis</div>
        <div class="t-left">Pokok Pinjaman</div>
        <div class="t-center">Tenor</div>
        <div class="t-left">Keterangan</div>
        <div class="t-right">Angsuran</div>
        <div class="t-center">Status</div>
        <div class="t-right">Aksi</div>
    </div>

    {{-- 3. LOOP DATA ASLI DARI DATABASE --}}
    @forelse($loans as $loan)
        <div class="t-row">
            {{-- Kolom Anggota --}}
            <div>
                <div class="t-strong">{{ $loan->user->name }}</div>
                <div class="t-muted" style="font-size: 11px;">{{ $loan->user->member_number ?? '-' }}</div>
            </div>

            {{-- Kolom Jenis dengan Warna Dinamis --}}
            <div class="t-center">
                <span class="t-badge 
                    @if($loan->type == 'Panjang') t-badge--blue 
                    @elseif($loan->type == 'Pendek') t-badge--teal 
                    @elseif($loan->type == 'Tempo') t-badge--yellow 
                    @else t-badge--gray @endif">
                    {{ $loan->type ?? 'Reguler' }}
                </span>
            </div>

            <div class="t-left t-strong">Rp {{ number_format($loan->principal_amount, 0, ',', '.') }}</div>
            <div class="t-center">{{ $loan->term_months }} Bln</div>

            {{-- Kolom Keterangan (Pindah Baris) --}}
            <div class="t-desc">{{ $loan->description ?? '-' }}</div>

            <div class="t-right t-strong">Rp {{ number_format($loan->monthly_payment, 0, ',', '.') }}</div>

            {{-- Kolom Status --}}
            <div class="t-center">
                <span class="t-badge 
                    @if($loan->status == 'approved') t-badge--green 
                    @elseif($loan->status == 'pending') t-badge--yellow
                    @elseif($loan->status == 'rejected') t-badge--red 
                    @else t-badge--blue @endif">
                    {{ ucfirst($loan->status) }}
                </span>
            </div>

            {{-- Kolom Aksi --}}
            <div class="t-right">
                @if($loan->status == 'pending')
                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                        <form action="{{ route('admin.kelola_pinjaman.status', $loan->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn-mini" style="color: #16a34a;">Terima</button>
                        </form>
                        <form action="{{ route('admin.kelola_pinjaman.status', $loan->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn-mini" style="color: #dc2626;">Tolak</button>
                        </form>
                    </div>
                @elseif($loan->status == 'approved' && $loan->remaining_amount > 0)
                    @php
                        // Gunakan fungsi dari Model yang baru saja kita ubah
                        $sisaTenor = $loan->remaining_tenor;
                        
                        if($loan->type == 'Tempo') {
                            // Untuk Tempo, nominal pokok yang disetor adalah seluruh plafon
                            $pokokUntukModal = $loan->principal_amount;
                            $jasaUntukModal = $loan->monthly_payment - $loan->principal_amount;
                        } else {
                            // Untuk cicilan biasa (Panjang/Pendek)
                            $pokokUntukModal = round($loan->principal_amount / $loan->term_months);
                            $jasaUntukModal = $loan->monthly_payment - $pokokUntukModal;
                        }
                    @endphp

                    <div style="display: flex; align-items: center; gap: 8px; justify-content: flex-end;">
                        {{-- Sekarang untuk Tempo akan otomatis tertulis 1x --}}
                        <span class="t-muted" style="font-size: 12px; font-weight: 600;">{{ $sisaTenor }}x</span>
                        
                        <button type="button" class="btn-setor" 
                            onclick="openPaymentModal('{{ $loan->id }}', '{{ $pokokUntukModal }}', '{{ $jasaUntukModal }}')">
                            Setor
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-loan">
            <div class="empty-icon">{!! file_get_contents(public_path('icons/history.svg')) !!}</div>
            <div class="empty-text">Data pinjaman tidak ditemukan</div>
        </div>
    @endforelse

</section>

<div class="modal" id="paymentModal" aria-hidden="true">
    <div class="modal-overlay" onclick="closePaymentModal()"></div>
    <div class="modal-box">
        <button type="button" class="modal-close" onclick="closePaymentModal()">×</button>
        
        <h2 class="modal-title">Setor Angsuran</h2>
        <p class="modal-subtitle">Catat pembayaran angsuran bulanan anggota</p>

        <form action="{{ route('admin.kelola_pinjaman.pay') }}" method="POST">
            @csrf
            <input type="hidden" name="loan_id" id="modal_loan_id">
            
            <div class="form-group">
                <label>Angsuran Pokok (Bulat)</label>
                <input type="number" name="angsuran_pokok" id="modal_pokok" class="form-input" readonly>
                <small style="color: #64748b;">*Nominal ini yang akan mengurangi Sisa Hutang</small>
            </div>

            <div class="form-group" style="margin-top: 15px;">
                <label>Jasa / Bunga</label>
                <input type="number" name="angsuran_jasa" id="modal_jasa" class="form-input" readonly>
                <small style="color: #64748b;">*Jasa tidak mengurangi nominal hutang pokok</small>
            </div>

            <div style="background: #eff6ff; padding: 15px; border-radius: 8px; margin: 20px 0; border: 1px solid #dbeafe;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 500; color: #1e40af;">Total Harus Dibayar:</span>
                    <span id="total_bayar_text" style="font-size: 18px; font-weight: 800; color: #1e40af;">Rp 0</span>
                </div>
            </div>

            <button type="submit" class="btn-submit" style="width: 100%;">Konfirmasi Pembayaran</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openPaymentModal(loanId, pokok, jasa) {
        const modal = document.getElementById('paymentModal');
        
        // Konversi ke angka untuk memastikan sinkronisasi
        const nominalPokok = Math.round(parseFloat(pokok));
        const nominalJasa = Math.round(parseFloat(jasa));
        const totalBayar = nominalPokok + nominalJasa;

        // Isi data ke input modal
        document.getElementById('modal_loan_id').value = loanId;
        document.getElementById('modal_pokok').value = nominalPokok;
        document.getElementById('modal_jasa').value = nominalJasa;
        
        // Tampilkan total yang SAMA dengan yang tertera di tabel (misal: 102.000)
        document.getElementById('total_bayar_text').innerText = "Rp " + totalBayar.toLocaleString('id-ID');

        modal.classList.add('show');
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.remove('show');
    }

    function katakan(n) {
        const a = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
        if (n < 12) return a[n];
        if (n < 20) return katakan(n - 10) + " belas";
        if (n < 100) return katakan(Math.floor(n / 10)) + " puluh " + katakan(n % 10);
        if (n < 200) return "seratus " + katakan(n - 100);
        if (n < 1000) return katakan(Math.floor(n / 100)) + " ratus " + katakan(n % 100);
        if (n < 2000) return "seribu " + katakan(n - 1000);
        if (n < 1000000) return katakan(Math.floor(n / 1000)) + " ribu " + katakan(n % 1000);
        if (n < 1000000000) return katakan(Math.floor(n / 1000000)) + " juta " + katakan(n % 1000000);
        if (n < 1000000000000) return katakan(Math.floor(n / 1000000000)) + " milyar " + katakan(n % 1000000000);
        return katakan(Math.floor(n / 1000000000000)) + " triliun " + katakan(n % 1000000000000);
    }

// --- 2. SCRIPT HITUNG OTOMATIS MODAL ADMIN (Taruh di Sini) ---
    document.addEventListener("DOMContentLoaded", function() {
        const amountInp = document.getElementById('admin_loan_amount');
        const typeInp = document.getElementById('admin_loan_type');
        const termInp = document.getElementById('admin_loan_term');

        const pokokTxt = document.getElementById('admin_pokok_text');
        const jasaTxt = document.getElementById('admin_jasa_text');
        const totalTxt = document.getElementById('admin_total_text');
        const labelTotal = document.getElementById('admin_label_total');

        const calculateAdminLoan = () => {
            const amountInp = document.getElementById('admin_loan_amount');
            const typeInp = document.getElementById('admin_loan_type');
            const termInp = document.getElementById('admin_loan_term');
            const tempoInfo = document.getElementById('admin_tempo_info'); // ID baru kita

            const amount = parseInt(amountInp.value) || 0;
            const type = typeInp.value;
            const hasil = amount > 0 ? katakan(amount) + " rupiah" : "-";
            document.getElementById('admin_terbilang_display').innerText = "Terbilang: " + hasil;

            let rate = (type === 'Panjang') ? 1.2 : 2.0;
            let pokok = 0, jasa = 0, total = 0;

            if (type === 'Tempo') {
                // --- JIKA PILIH TEMPO ---
                termInp.style.display = 'none';    // Sembunyikan kotak input angka
                termInp.required = false;          // Tidak wajib diisi manual
                tempoInfo.style.display = 'block'; // Munculkan tulisan "Maksimal 3 bulan"
                
                termInp.value = 1;                 // Paksa nilai 1 (bayar lunas 1x)
                
                pokok = amount;
                jasa = amount * 0.02;              // Jasa tetap 2%
                total = pokok + jasa;

                labelTotal.innerText = "Total Pelunasan (Tempo)";
            } else {
                // --- JIKA PILIH PANJANG/PENDEK ---
                termInp.style.display = 'block';   // Munculkan kembali kotak input
                termInp.required = true;
                tempoInfo.style.display = 'none';
                
                const term = parseInt(termInp.value) || 1;
                pokok = amount / term;
                jasa = amount * (rate / 100);
                total = pokok + jasa;

                labelTotal.innerText = "Total Angsuran per Bulan";
            }

            // Tampilkan ke layar
            pokokTxt.innerText = "Rp " + Math.round(pokok).toLocaleString('id-ID');
            jasaTxt.innerText = "Rp " + Math.round(jasa).toLocaleString('id-ID');
            totalTxt.innerText = "Rp " + Math.round(total).toLocaleString('id-ID');
        };

        // Pasang listener agar angka berubah tiap kali admin mengetik
        [amountInp, typeInp, termInp].forEach(el => {
            if(el) {
                el.addEventListener('input', calculateAdminLoan);
                el.addEventListener('change', calculateAdminLoan);
            }
        });
    });
</script>

<div id="adminLoanModal" class="modal-admin" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div class="modal-admin-box" style="background:#fff; padding:25px; border-radius:16px; width:500px; max-height: 90vh; overflow-y: auto;">
        <h2 style="margin-bottom:5px;">Ajukan Pinjaman (Admin)</h2>
        <p style="color:#64748b; margin-bottom:15px; font-size: 13px;">Input data sesuai nama akun anggota</p>

        <form action="{{ route('admin.kelola_pinjaman.store_for_member') }}" method="POST">
            @csrf
            {{-- Input Nama Anggota --}}
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:14px; font-weight:600; margin-bottom:5px;">Nama Lengkap Anggota</label>
                <input type="text" name="name" id="admin_member_name" placeholder="Wajib menggunakan nama lengkap" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
            </div>

            {{-- Jenis & Jangka Waktu --}}
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:12px;">
                <div>
                    <label style="display:block; font-size:14px; font-weight:600; margin-bottom:5px;">Jenis Pinjaman</label>
                    <select name="type" id="admin_loan_type" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                        <option value="Panjang">Panjang (Jasa 1.2%)</option>
                        <option value="Pendek">Pendek (Jasa 2%)</option>
                        <option value="Tempo">Tempo (Jasa 2% flat)</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:14px; font-weight:600; margin-bottom:5px;">Jangka Waktu (Bulan)</label>
                    
                    <input type="number" name="term_months" id="admin_loan_term" placeholder="Misal: 12" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                    
                    <div id="admin_tempo_info" style="display:none; width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; background:#f3f4f6; color:#64748b; font-size:14px;">
                        Maksimal 3 bulan
                    </div>
                </div>
            </div>

            {{-- Jumlah Pinjaman --}}
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:14px; font-weight:600; margin-bottom:5px;">Jumlah Pinjaman (Rp)</label>
                <input type="number" name="principal_amount" id="admin_loan_amount" placeholder="Misal: 5000000" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                <div id="admin_terbilang_display" style="font-style: italic; color: #64748b; font-size: 12px; margin-top: 5px; text-transform: capitalize;">
                    Terbilang: -
                </div>
            </div>

            {{-- BOX RINCIAN (Sama seperti punya User) --}}
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #e2e8f0;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size:13px;">
                    <span>Angsuran Pokok</span>
                    <span id="admin_pokok_text" style="font-weight: 600;">Rp 0</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size:13px; color: #64748b;">
                    <span>Biaya Jasa</span>
                    <span id="admin_jasa_text">Rp 0</span>
                </div>
                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 10px 0;">
                <div style="display: flex; justify-content: space-between; font-weight: bold; color: #1e293b;">
                    <span id="admin_label_total">Total Angsuran/Bulan</span>
                    <span id="admin_total_text">Rp 0</span>
                </div>
            </div>

            {{-- Keterangan --}}
            <div style="margin-bottom:15px;">
                <label style="display:block; font-size:14px; font-weight:600; margin-bottom:5px;">Keterangan (Opsional)</label>
                <textarea name="description" placeholder="Jelaskan keperluan pinjaman..." style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; height:60px; font-family:inherit;"></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" style="flex:1; padding:12px; background: linear-gradient(150deg, #1B294B, rgba(32,115,126,.95)); color:#fff; border:none; border-radius:8px; font-weight:600; cursor:pointer;">
                    Simpan Pinjaman
                </button>
                <button type="button" onclick="document.getElementById('adminLoanModal').style.display='none'" style="flex:1; padding:12px; background:#f1f5f9; border:none; border-radius:8px; font-weight:600; cursor:pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection