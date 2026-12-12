{{-- resources/views/user/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
  {{-- HEADER --}}
  <section class="page-head">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Ringkasan simpanan, pinjaman, dan SHU anda</p>
  </section>

  {{-- TOP STATS (3 CARD) --}}
  <section class="stats stats--3">
    <div class="stat-card">
      <div class="stat-top">
        <div class="stat-label">Total Simpanan</div>
        <div class="stat-ico stat-teal">
          {!! file_get_contents(public_path('icons/simpanan.svg')) !!}
        </div>
      </div>
      <div class="stat-value">Rp {{ number_format($totalSimpanan,0,',','.') }}</div>
      <div class="stat-foot">Akumulasi semua jenis simpanan</div>
    </div>

    <div class="stat-card">
      <div class="stat-top">
        <div class="stat-label">Total Pinjaman</div>
        <div class="stat-ico stat-red">
          {!! file_get_contents(public_path('icons/pinjaman.svg')) !!}
        </div>
      </div>
      <div class="stat-value">Rp {{ number_format($totalPinjaman,0,',','.') }}</div>
      <div class="stat-foot">Total pinjaman aktif</div>
    </div>

    <div class="stat-card">
      <div class="stat-top">
        <div class="stat-label">Total SHU</div>
        <div class="stat-ico stat-yellow">
          {!! file_get_contents(public_path('icons/SHU.svg')) !!}
        </div>
      </div>
      <div class="stat-value">Rp {{ number_format($totalShu, 0, ',', '.') }}</div>
      <div class="stat-foot">Akumulasi SHU yang diterima</div>
    </div>
  </section>

  {{-- GRID 2: RINCIAN + TRANSAKSI --}}
  <section class="grid-2 grid-2--userdash">
    {{-- RINCIAN SIMPANAN --}}
    <div class="card">
      <div class="card-head">
        <h3 class="card-title">Rincian Simpanan</h3>
        <p class="card-subtitle">Saldo per jenis simpanan</p>
      </div>

    <div class="breakdown">
      {{-- Simpanan Pokok --}}
      <div class="break-item break-item--teal">
        <div class="break-left">
          <span class="break-dot"></span>
          <span class="break-label">Simpanan Pokok</span>
        </div>
        <div class="break-value">Rp {{ number_format($simpananPokok, 0, ',', '.') }}</div>
      </div>

      {{-- Simpanan Wajib --}}
      <div class="break-item break-item--green">
        <div class="break-left">
          <span class="break-dot"></span>
          <span class="break-label">Simpanan Wajib</span>
        </div>
        <div class="break-value">Rp {{ number_format($simpananWajib, 0, ',', '.') }}</div>
      </div>
    </div>
  </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="card">
      <div class="card-head">
        <h3 class="card-title">Daftar Pinjaman</h3>
        <p class="card-subtitle">Status pinjaman aktif anda</p>
      </div>

      @if($loanLists->isEmpty())
        <div class="empty empty--center empty--big">
          <div class="empty-big-ico">
            {!! file_get_contents(public_path('icons/history.svg')) !!}
          </div>
          <div class="empty-text">Belum ada data pinjaman</div>
        </div>
      @else
        <div class="table">
          <div class="t-head" style="grid-template-columns: 100px 100px 1fr 120px 120px;">
            <div>Tanggal</div>
            <div>Jenis</div>
            <div>Keterangan</div>
            <div class="t-right">Plafon</div>
            <div class="t-right">Sisa Hutang</div>
          </div>

          @foreach($loanLists as $loan)
            <div class="t-row" style="grid-template-columns: 100px 100px 1fr 120px 120px;">
              {{-- Tanggal --}}
              <div>{{ \Carbon\Carbon::parse($loan->created_at)->format('d-m-Y') }}</div>
              
              {{-- Jenis --}}
              <div class="t-muted">{{ $loan->loan_type ?? 'Pinjaman' }}</div>
              
              {{-- Keterangan (Status Pinjaman) --}}
              <div>
                <span class="badge {{ $loan->status == 'approved' ? 'badge--success' : 'badge--warn' }}">
                    {{ ucfirst($loan->status) }}
                </span>
              </div>

              {{-- Plafon Awal --}}
              <div class="t-right">Rp {{ number_format($loan->principal_amount, 0, ',', '.') }}</div>

              {{-- Sisa Hutang --}}
              <div class="t-right" style="font-weight: bold; color: #e74c3c;">
                Rp {{ number_format($loan->remaining_balance, 0, ',', '.') }}
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
