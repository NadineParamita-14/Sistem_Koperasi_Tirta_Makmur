{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
  <section class="page-head">
    <h1 class="page-title">Dashboard Admin</h1>
    <p class="page-subtitle">Pantau dan kelola sistem koperasi</p>
  </section>

  {{-- Banner: berubah otomatis sesuai jumlah permohonan --}}
  @if($pendingCount > 0)
    <section class="banner banner--warn">
      <div class="banner__left">
        <div class="banner__badge banner__badge--warn">
          {{-- TODO: ganti icon warning kamu --}}
          ⚠
        </div>
        <div>
          <div class="banner__title">{{ $pendingCount }} Permohonan Pinjaman Menunggu</div>
          <div class="banner__desc">Ada permohonan yang memerlukan persetujuan Anda</div>
        </div>
      </div>

      <a class="banner__cta" href="{{ route('admin.kelola_pinjaman') }}">
        Lihat Semua <span class="cta-arrow">›</span>
      </a>
    </section>
  @else
    <section class="banner banner--ok">
      <div class="banner__left">
        <div class="banner__badge banner__badge--ok">
          {{-- TODO: ganti icon checklist kamu --}}
          ✓
        </div>
        <div>
          <div class="banner__title">Tidak Ada Permohonan Menunggu</div>
          <div class="banner__desc">Semua pengajuan telah diproses</div>
        </div>
      </div>

      <a class="banner__cta" href="{{ route('admin.kelola_pinjaman') }}">
        Lihat Semua <span class="cta-arrow">›</span>
      </a>
    </section>
  @endif

  <section class="stats">
    <div class="stat-card">
      <div class="stat-top">
        <div class="stat-label">Total Anggota</div>
        <div class="stat-ico stat-blue">
          {!! file_get_contents(public_path('icons/member.svg')) !!}
        </div>
      </div>
      <div class="stat-value">{{ $totalAnggota }}</div>
      <div class="stat-foot">{{ $anggotaAktif}} aktif</div>
    </div>

    <div class="stat-card">
  <div class="stat-top">
    <div class="stat-label">Total Simpanan</div>
    <div class="stat-ico stat-teal">
      {!! file_get_contents(public_path('icons/simpanan.svg')) !!}
    </div>
  </div>

  <div class="stat-value">
    Rp {{ number_format($totalSimpanan, 0, ',', ',') }}
  </div>
  <div class="stat-foot">Total simpanan aktif</div>
</div>

    <div class="stat-card">
      <div class="stat-top">
        <div class="stat-label">Total Pinjaman</div>
        <div class="stat-ico stat-red">
          {!! file_get_contents(public_path('icons/pinjaman.svg')) !!}
        </div>
      </div>
      <div class="stat-value">Rp {{ number_format($totalPinjaman, 0, ',', ',') }}</div>
      <div class="stat-foot">Akumulasi pinjaman</div>
    </div>

    <div class="stat-card">
      <div class="stat-top">
        <div class="stat-label">Total SHU</div>
        <div class="stat-ico stat-yellow">
          {!! file_get_contents(public_path('icons/SHU.svg')) !!}
        </div>
      </div>
      <div class="stat-value">Rp 0</div>
      <div class="stat-foot">Akumulasi SHU yang diterima</div>
    </div>
  </section>

  <section class="grid-2">
    <div class="card">
      <div class="card-head">
        <h3 class="card-title">Aksi Cepat</h3>
        <p class="card-subtitle">Akses fitur administrasi</p>
      </div>

      <div class="quick">
        <a href="{{ route('admin.kelola_anggota') }}" class="quick-btn">
          <span class="quick-ico quick-blue">
            {!! file_get_contents(public_path('icons/member.svg')) !!}
          </span>
          Kelola Anggota
        </a>

        <a href="{{ route('admin.kelola_simpanan') }}" class="quick-btn">
          <span class="quick-ico quick-teal">
            {!! file_get_contents(public_path('icons/simpanan.svg')) !!}
          </span>
          Kelola Simpanan
        </a>

        <a href="{{ route('admin.kelola_pinjaman') }}" class="quick-btn">
          <span class="quick-ico quick-red">
            {!! file_get_contents(public_path('icons/pinjaman.svg')) !!}
          </span>
          Kelola Pinjaman
        </a>

        <a href="{{ route('admin.kelola_shu') }}" class="quick-btn">
          <span class="quick-ico quick-yellow">
            {!! file_get_contents(public_path('icons/SHU.svg')) !!}
          </span>
          Kelola SHU
        </a>
      </div>
    </div>

    <div class="card">
      <div class="card-head">
        <h3 class="card-title">Permohonan Pinjaman</h3>
        <p class="card-subtitle">Menunggu persetujuan</p>
      </div>

      {{-- List permohonan (dari databse) --}}
      @forelse($loanRequests as $r)
        <div class="loan-row">
          <div class="loan-left">
            {{-- Ganti $r['nama'] menjadi $r->user->name --}}
            <div class="loan-name">{{ $r->user->name }}</div>
            
            <div class="loan-meta">
              {{-- Ganti $r['nominal'] menjadi $r->principal_amount --}}
              Rp {{ number_format($r->principal_amount, 0, ',', '.') }} • 
              {{-- Ganti $r['tenor'] menjadi $r->term_months --}}
              {{ $r->term_months }} bln
            </div>
          </div>

          <div class="loan-actions">
            {{-- Ganti '#' dengan link ke halaman kelola pinjaman --}}
            <a href="{{ route('admin.kelola_pinjaman') }}" class="loan-btn loan-btn--detail">detail pinjaman</a>
            
            {{-- Untuk butang Tolak (X) dan Setuju (V), pastikan menggunakan form POST --}}
            <form action="{{ route('admin.kelola_pinjaman.status', $r->id) }}" method="POST" style="display:inline;">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="rejected">
                <button type="submit" class="loan-icon loan-icon--danger">✕</button>
            </form>

            <form action="{{ route('admin.kelola_pinjaman.status', $r->id) }}" method="POST" style="display:inline;">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="loan-icon loan-icon--ok">✓</button>
            </form>
          </div>
        </div>
      @empty
        <div style="padding: 20px; text-align: center; color: #64748b;">
          Tidak ada permohonan pinjaman baru.
        </div>
      @endforelse
    </div>
  </section>
@endsection
