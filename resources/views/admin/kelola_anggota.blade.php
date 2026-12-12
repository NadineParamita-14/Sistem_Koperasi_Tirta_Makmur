@extends('layouts.app')

@section('title', 'Manajemen Anggota')

@section('content')
{{-- HEADER --}}
<section class="page-head">
  <h1 class="page-title">Manajemen Anggota</h1>
  <p class="page-subtitle">Kelola data anggota koperasi</p>
</section>

{{-- MINI STATS --}}
<section class="mini-stats">
  <div class="mini-stat" style="background: #E7ECF7;">
    <div class="mini-stat__ico mini-stat__ico--navy">
      {!! file_get_contents(public_path('icons/member.svg')) !!}
    </div>
    <div>
      <div class="mini-stat__label">Total Anggota</div>
      <div class="mini-stat__val">{{ $total }}</div>
    </div>
  </div>

  <div class="mini-stat" style="background: #E7F9EF;">
    <div class="mini-stat__ico mini-stat__ico--green">
      {!! file_get_contents(public_path('icons/check.svg')) !!}
    </div>
    <div>
      <div class="mini-stat__label">Anggota Aktif</div>
      <div class="mini-stat__val">{{ $aktif }}</div>
    </div>
  </div>

  <div class="mini-stat" style="background: #FDECEC;">
    <div class="mini-stat__ico mini-stat__ico--red">
      {!! file_get_contents(public_path('icons/x.svg')) !!}
    </div>
    <div>
      <div class="mini-stat__label">Anggota Nonaktif</div>
      <div class="mini-stat__val">{{ $nonaktif }}</div>
    </div>
  </div>
</section>

{{-- CARD: DAFTAR ANGGOTA --}}
<section class="card member-card">
  <div class="member-card__head">
    <div>
      <h3 class="card-title">Daftar Anggota</h3>
      <p class="card-subtitle">Semua anggota terdaftar di koperasi</p>
    </div>

    {{-- SEARCH --}}
    <form class="search" method="GET" action="{{ route('admin.kelola_anggota') }}">
      <span class="search__ico">
        {!! file_get_contents(public_path('icons/search.svg')) !!}
      </span>
      <input
        type="text"
        name="q"
        value="{{ $q ?? '' }}"
        placeholder="Cari Anggota..."
        autocomplete="off"
      />
    </form>
  </div>

  {{-- TABLE MEMBERS --}}
  <div class="members-table">
    <div class="t-head">
      <div>Anggota</div>
      <div>No. Anggota</div>
      <div>Kontak</div>
      <div>Bergabung</div>
      <div>Status</div>
      <div class="t-right">Aksi</div>
    </div>

    @forelse($members as $m)
      <div class="t-row" style="overflow: visible;">
        <div class="t-strong">{{ $m->name }}</div>
        <div>{{ $m->member_number ?? '-' }}</div>
        <div class="t-muted">{{ $m->email }}</div>

        {{-- joined_at kalau ada, kalau tidak pakai created_at --}}
        <div class="t-muted">
          {{ optional($m->joined_at)->format('d M Y') ?? optional($m->created_at)->format('d M Y') }}
        </div>

        <div>
          <span class="badge {{ $m->is_active ? 'badge--green' : 'badge--red' }}">
            {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
          </span>
        </div>

        <div class="t-right" style="position: relative;">
          <button class="icon-dots" type="button" onclick="event.stopPropagation(); this.nextElementSibling.classList.toggle('show')">
            {!! file_get_contents(public_path('icons/dots.svg')) !!}
          </button>

          {{-- REVISI: Dropdown Menu untuk Toggle Status --}}
          <div class="dropdown-menu" style="position: absolute; right: 0; top: 100%; background: white; border: 1px solid rgba(0,0,0,0.1); border-radius: 10px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 99; display: none; min-width: 160px; text-align: left;">
            @if($m->is_active)
              {{-- Jika Aktif, pilihannya Set Nonaktif (Soft Red) --}}
              <a href="{{ route('admin.anggota.update-status', [$m->id, 0]) }}" style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; text-decoration: none; color: #DC2626; font-weight: 600; font-size: 13px;">
                <span style="width: 8px; height: 8px; background: #DC2626; border-radius: 50%;"></span>
                Set Nonaktif
              </a>
            @else
              {{-- Jika Nonaktif, pilihannya Set Aktif (Soft Green) --}}
              <a href="{{ route('admin.anggota.update-status', [$m->id, 1]) }}" style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; text-decoration: none; color: #16A34A; font-weight: 600; font-size: 13px;">
                <span style="width: 8px; height: 8px; background: #16A34A; border-radius: 50%;"></span>
                Set Aktif
              </a>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="empty empty--center" style="min-height:220px">
        <div class="empty-ico"></div>
        <div class="empty-text">Data anggota tidak ditemukan</div>
      </div>
    @endforelse
  </div>
</section>
<script>
window.onclick = function(event) {
  if (!event.target.matches('.icon-dots') && !event.target.closest('.icon-dots')) {
    var dropdowns = document.getElementsByClassName("dropdown-menu");
    for (var i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.contains('show')) {
        openDropdown.classList.remove('show');
      }
    }
  }
}
</script>
@endsection
