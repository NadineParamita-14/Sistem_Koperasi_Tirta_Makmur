@extends('layouts.app')

@php

    $profilRouteName = request()->routeIs('admin.*') ? 'admin.profil' : 'user.profil';
    $tab = request('tab') ?? 'profil';
    $user = $user ?? auth()->user();
    $initial = strtoupper(substr($user->name ?? 'U', 0, 1));

    $roleLabel = ($user->role ?? '') === 'admin' ? 'Administrator' : 'Member';
    $statusLabel = ($user->is_active ?? 0) ? 'Aktif' : 'Nonaktif';

    $joined = $user->joined_at ?? $user->created_at;
    $joinedLabel = $joined ? \Illuminate\Support\Carbon::parse($joined)->translatedFormat('d F Y') : '-';
@endphp

@section('content')

<link rel="stylesheet" href="{{ asset('css/user.css') }}">

<div class="profile-header">
    <div class="profile-avatar">{{ $initial }}</div>

    <div class="profile-info">
        <h2>{{ $user->name }}</h2>
        <p>{{ $user->email }}</p>

        <span class="role-badge">{{ $roleLabel }}</span>
        <span class="status-badge">{{ $statusLabel }}</span>
    </div>
</div>

{{-- TAB --}}
<div class="profile-tabs">
    <a href="{{ route($profilRouteName, ['tab' => 'profil']) }}"
       class="tab {{ $tab === 'profil' ? 'active' : '' }}">
        Profil
    </a>

    <a href="{{ route($profilRouteName, ['tab' => 'akun']) }}"
       class="tab {{ $tab === 'akun' ? 'active' : '' }}">
        Akun
    </a>
</div>

@if ($tab === 'profil')
<div class="card-section">
    <h3 class="section-title">Informasi Pribadi</h3>

    {{-- Tampilkan Pesan Sukses --}}
    @if(session('status'))
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px;">
            <strong>Ups! Ada kesalahan:</strong>
            <ul style="margin-top: 5px; margin-bottom: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route($profilRouteName . '.update') }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            {{-- Tambahkan name="email" agar data terkirim saat disubmit --}}
            <input type="email" name="email" value="{{ $user->email }}" readonly style="background: #f1f5f9; cursor: not-allowed;">
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Masukkan No. Telepon">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}" placeholder="Masukkan Alamat">
        </div>

        <button type="submit" class="btn-primary" style="width: auto; padding: 10px 25px;">Simpan Perubahan</button>
    </form>
</div>
@endif

@if ($tab === 'akun')
<div class="card-section">
    <h3 class="section-title">Informasi Keanggotaan</h3>

    <div class="info-grid">

        <div class="info-box">
            <label><span class="icon">#</span> No. Anggota</label>
            <div class="value">{{ $user->member_number ?? '-' }}</div>
        </div>

        <div class="info-box">
            <label><span class="icon">⭘</span> Role</label>
            <div class="value">{{ $roleLabel }}</div>
        </div>

        <div class="info-box">
            <label><span class="icon">📅</span> Tanggal Bergabung</label>
            <div class="value">{{ $joinedLabel }}</div>
        </div>

        <div class="info-box">
            <label><span class="icon">👤</span> Status</label>
            <div class="value">
                <span class="status-badge2">{{ $statusLabel }}</span>
            </div>
        </div>

    </div>
</div>
@endif

@endsection
