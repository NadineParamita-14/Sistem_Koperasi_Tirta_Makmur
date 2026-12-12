@extends('layouts.app')

@section('title', 'Kelola Simpanan')

@section('content')
  @if(session('status'))
    <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 10px;">
        <span style="font-size: 18px;">✓</span>
        <span>{{ session('status') }}</span>
    </div>
  @endif

  <section class="page-head">
    <h1 class="page-title">Kelola Simpanan</h1>
    <p class="page-subtitle">Catat transaksi simpanan anggota</p>
  </section>

  <section class="mini-simpanan">
    <div class="mini-simpanan__ico">
      {!! file_get_contents(public_path('icons/member.svg')) !!}
    </div>
    <div>
      <div class="mini-simpanan__label">Total Anggota</div>
      <div class="mini-simpanan__val">{{ $totalAnggota }}</div>
    </div>
  </section>

  <section class="card member-card">
    <div class="member-card__head">
      <div>
        <h3 class="card-title">Data Simpanan Anggota</h3>
        <p class="card-subtitle">Semua anggota terdaftar di koperasi</p>
      </div>

      <form class="search" method="GET" action="{{ route('admin.kelola_simpanan') }}">
        <span class="search__ico">{!! file_get_contents(public_path('icons/search.svg')) !!}</span>
        <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari Anggota..." />
      </form>
    </div>

    <div class="table-wrap">
      <div class="table members-table">
        <div class="t-head t-head--simpanan">
          <div>Anggota</div>
          <div>No. Anggota</div>
          <div>Kontak</div>
          <div class="t-right">Simpanan Pokok</div>
          <div class="t-right">Simpanan Wajib</div>
          <div class="t-right">Total</div>
          <div>Status</div>
          <div class="t-right">Aksi</div>
        </div>

        @forelse($rows as $m)
          <div class="t-row t-row--simpanan" data-row-user="{{ $m->id }}">
            <div class="t-strong">{{ $m->name }}</div>
            <div>{{ $m->member_number ?? '-' }}</div>
            <div class="t-muted">{{ $m->email }}</div>

            <div class="t-right" data-col="pokok">Rp {{ number_format($m->pokok, 0, ',', '.') }}</div>
            <div class="t-right" data-col="wajib">Rp {{ number_format($m->wajib, 0, ',', '.') }}</div>
            <div class="t-right" data-col="total">Rp {{ number_format($m->total_simpanan, 0, ',', '.') }}</div>

            <div>
              <span class="badge {{ $m->is_active ? 'badge--green' : 'badge--gray' }}">
                {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </div>

            <div class="t-right">
              <button
                  class="btn-mini btn-open-deposit"
                  type="button"
                  data-id="{{ $m->id }}"
                  data-name="{{ $m->name }}"
                  {{ $m->is_active ? '' : 'disabled' }}
              >
                  Setor
              </button>
            </div>
          </div>
        @empty
          <div class="empty empty--center" style="min-height:220px">
            <div class="empty-ico"></div>
            <div class="empty-text">Data tidak ditemukan</div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- MODAL SETOR --}}
  <div class="modal" id="depositModal" style="display:none;">
    <div class="modal__backdrop" onclick="closeDepositModal()"></div>

    <div class="modal__card">
      <div class="modal__head">
        <div>
          <div class="modal__title">Input Setoran</div>
          <div class="modal__subtitle" id="depositMemberName">-</div>
        </div>
        <button class="modal__close" type="button" onclick="closeDepositModal()">×</button>
      </div>

      <form id="depositForm">
        @csrf
        <input type="hidden" name="user_id" id="depositUserId">

        <div class="field">
          <label>Jenis Simpanan</label>
          <select name="savings_type" required>
            <option value="pokok">Pokok</option>
            <option value="wajib">Wajib</option>
          </select>
        </div>

        <div class="field">
          <label>Nominal</label>
          <input type="number" name="amount" min="1" required placeholder="contoh: 100000">
        </div>

        <div class="field">
          <label>Catatan (opsional)</label>
          <input type="text" name="notes" placeholder="keterangan transaksi">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">
          <button type="button" onclick="closeDepositModal()" 
            style="flex: 1; padding: 12px; background: #f1f5f9; border: none; border-radius: 8px; color: #475569; font-weight: 600; cursor: pointer;">
            Batal
          </button>
          <button type="submit" 
            style="flex: 1; padding: 12px; background: #1e293b; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
            Simpan
          </button>
        </div>

        <div id="depositError" style="display:none; margin-top: 15px; padding: 10px; background: #fef2f2; color: #dc2626; border-radius: 6px; font-size: 13px; border: 1px solid #fee2e2;"></div>

      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // --- TAMBAHKAN INI: Agar tombol Setor bisa diklik kembali ---
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-open-deposit');
        if (btn) {
            const userId = btn.getAttribute('data-id');
            const userName = btn.getAttribute('data-name');
            openDepositModal(userId, userName);
        }
    });
});

function openDepositModal(userId, name){
  document.getElementById('depositUserId').value = userId;
  document.getElementById('depositMemberName').textContent = name;
  const box = document.getElementById('depositError');
  box.style.display = 'none';
  box.textContent = '';
  document.getElementById('depositModal').style.display = 'block';
}

function closeDepositModal(){
  document.getElementById('depositModal').style.display = 'none';
  const form = document.getElementById('depositForm');
  if(form) form.reset();
}

function rupiah(n){
  n = Math.round(Number(n || 0));
  return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

document.getElementById('depositForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const form = e.target;
  const fd = new FormData(form);
  const csrf = form.querySelector('input[name="_token"]').value;

  try{
    const res = await fetch('{{ route("admin.kelola_simpanan.deposit") }}', {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
      },
      body: fd
    });

    const json = await res.json();

    if(!res.ok || !json.ok){
      throw new Error(json?.message || 'Gagal menyimpan setoran.');
    }

    const userId = document.getElementById('depositUserId').value;
    const row = document.querySelector(`[data-row-user="${userId}"]`);
    if(row){
      row.querySelector('[data-col="pokok"]').textContent = rupiah(json.data.pokok);
      row.querySelector('[data-col="wajib"]').textContent = rupiah(json.data.wajib);
      row.querySelector('[data-col="total"]').textContent = rupiah(json.data.total);
    }
    closeDepositModal();
    window.location.reload();
  }catch(err){
    const box = document.getElementById('depositError');
    box.textContent = err.message;
    box.style.display = 'block';
  }
});
</script>
@endpush
