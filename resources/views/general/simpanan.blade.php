@extends('layouts.app')

@section('title', 'Simpanan Saya')

@section('content')
@php
  $routePrefix = request()->routeIs('admin.*') ? 'admin.' : 'user.';

  // ✅ GUARD: kalau controller tidak ngirim $accounts, jangan error
  $accounts = $accounts ?? collect();

  $totalSimpanan = (float) $accounts->sum('balance');

  $simpananPokok = (float) (optional($accounts->firstWhere('savings_type','pokok'))->balance ?? 0);
  $simpananWajib = (float) (optional($accounts->firstWhere('savings_type','wajib'))->balance ?? 0);

  $activeTab = request('tab', 'all'); // all | setoran | penarikan

  // ✅ gabungkan transaksi dari semua akun (aman walau relasi belum ada)
  $allTx = collect();
  foreach ($accounts as $acc) {
    if (method_exists($acc, 'transactions')) {
      if ($acc->relationLoaded('transactions')) {
        $allTx = $allTx->merge($acc->transactions);
      } else {
        $allTx = $allTx->merge($acc->transactions()->get());
      }
    }
  }
  $allTx = $allTx->sortByDesc('transaction_date')->values();

  // mapping tab -> transaction_type di DB
  $filteredTx = $allTx->filter(function($t) use ($activeTab){
    if ($activeTab === 'all') return true;
    if ($activeTab === 'setoran') return $t->transaction_type === 'deposit';
    if ($activeTab === 'penarikan') return $t->transaction_type === 'withdrawal';
    return true;
  })->values();
@endphp

{{-- HEADER --}}
<section class="page-head page-head--row">
  <div>
    <h1 class="page-title">Simpanan Saya</h1>
    <p class="page-subtitle">Pantau saldo dan riwayat transaksi simpanan</p>
  </div>

  <div class="total-card">
    <div class="total-card__icon">
      {!! file_get_contents(public_path('icons/simpanan.svg')) !!}
    </div>
    <div class="total-card__meta">
      <div class="total-card__label">Total Simpanan</div>
      <div class="total-card__value">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</div>
    </div>
  </div>
</section>

{{-- RINGKASAN --}}
<section class="saving-grid">
  <div class="saving-card saving-card--neutral">
    <div class="saving-title">Simpanan Pokok</div>
    <div class="saving-desc">Saldo simpanan pokok</div>
    <div class="saving-value">Rp {{ number_format($simpananPokok, 0, ',', '.') }}</div>
  </div>

  <div class="saving-card saving-card--green">
    <div class="saving-title">Simpanan Wajib</div>
    <div class="saving-desc">Saldo simpanan wajib</div>
    <div class="saving-value">Rp {{ number_format($simpananWajib, 0, ',', '.') }}</div>
  </div>
</section>

{{-- RIWAYAT TRANSAKSI --}}
<section class="card trans-card">
  <div class="card-head card-head--row">
    <div class="card-head-left">
      <div class="card-head-ico">
        {!! file_get_contents(public_path('icons/history.svg')) !!}
      </div>
      <div>
        <h3 class="card-title">Riwayat Transaksi</h3>
        <p class="card-subtitle">Semua transaksi simpanan anda</p>
      </div>
    </div>
  </div>

  {{-- TABS FILTER --}}
  <div class="tabs">
    <a class="tab {{ $activeTab==='all' ? 'is-active' : '' }}"
       href="{{ route($routePrefix.'simpanan', ['tab' => 'all']) }}">
      Semua
    </a>

    <a class="tab {{ $activeTab==='setoran' ? 'is-active' : '' }}"
       href="{{ route($routePrefix.'simpanan', ['tab' => 'setoran']) }}">
      Setoran
    </a>

    <a class="tab {{ $activeTab==='penarikan' ? 'is-active' : '' }}"
       href="{{ route($routePrefix.'simpanan', ['tab' => 'penarikan']) }}">
      Penarikan
    </a>
  </div>

  @if($filteredTx->count() === 0)
    <div class="empty empty--center">
      <div class="empty-ico"></div>
      <div class="empty-text">Belum ada transaksi</div>
    </div>
  @else
    <div class="table">
      <div class="t-head">
        <div>Tanggal</div>
        <div>Jenis</div>
        <div>Keterangan</div>
        <div class="t-right">Nominal</div>
      </div>

      @foreach($filteredTx as $t)
        @php
          $jenis = $t->transaction_type === 'deposit' ? 'Setoran' : 'Penarikan';
          $badge = $t->transaction_type === 'deposit' ? 'setoran' : 'penarikan';
        @endphp

        <div class="t-row">
          <div>{{ \Carbon\Carbon::parse($t->transaction_date)->format('Y-m-d') }}</div>
          <div class="t-badge t-badge--{{ $badge }}">{{ $jenis }}</div>
          <div>{{ $t->notes ?? '-' }}</div>
          <div class="t-right">Rp {{ number_format($t->amount, 0, ',', '.') }}</div>
        </div>
      @endforeach
    </div>
  @endif
</section>
@endsection
