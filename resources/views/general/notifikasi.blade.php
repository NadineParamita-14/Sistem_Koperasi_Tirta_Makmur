<div id="notification-overlay" class="notification-overlay" onclick="toggleNotif()"></div>

<div id="notification-sidebar" class="notification-sidebar">
    <div class="notif-header">
        <div class="notif-header-text">
            <h3 class="notif-title">Notifikasi</h3>
            {{-- Menghitung jumlah notifikasi yang belum dibaca --}}
            <span id="notif-status" class="notif-count">
                {{ auth()->user()->unreadNotifications->count() }} Belum dibaca
            </span>
        </div>
        <button class="notif-close-btn" onclick="toggleNotif()">×</button>
    </div>

    <div class="notif-action">
        @if(auth()->user()->unreadNotifications->count() > 0)
            <a href="{{ route('notifications.markAll') }}" class="mark-all-read" id="btn-mark-all">Tandai semua dibaca</a>
        @endif
    </div>

    <div class="notif-list" id="notif-container">
        {{-- UBAH BAGIAN INI: Gunakan unreadNotifications agar yang sudah dibaca tidak ditampilkan lagi --}}
        @forelse(auth()->user()->unreadNotifications as $notification)
            
            {{-- Hapus logika ternary class read/unread karena sekarang semuanya pasti unread --}}
            <div class="notif-item unread">
                <div class="notif-icon-box">
                    @if(isset($notification->data['status']) && $notification->data['status'] == 'approved')
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#10b981"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    @elseif(isset($notification->data['status']) && $notification->data['status'] == 'rejected')
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#ef4444"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                    @else
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#f59e0b"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    @endif
                </div>
                <div class="notif-info">
                    <h4 class="notif-item-title">{{ $notification->data['title'] }}</h4>
                    <p class="notif-item-desc">{{ $notification->data['message'] }}</p>
                    <span class="notif-item-time">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
            </div>
        @empty
            <div class="notif-empty">
                <p>Tidak ada notifikasi</p>
            </div>
        @endforelse
    </div>
</div>

<script>
    function markAllAsRead() {
        // 1. Ubah teks status di bawah judul "Notifikasi"
        const statusText = document.getElementById('notif-status');
        if(statusText) statusText.innerText = "Semua sudah dibaca";

        // 2. Buat semua item menjadi pucat/samar
        const items = document.querySelectorAll('.notif-item');
        items.forEach(item => {
            item.classList.remove('unread');
            item.classList.add('read'); // Kita tambahkan class read
        });

        // 3. Sembunyikan tombol "Tandai semua dibaca"
        document.getElementById('btn-mark-all').style.display = 'none';
    }

    // Fungsi pengecekan saat halaman dimuat (jika dummy kosong)
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('notif-container');
        const statusText = document.getElementById('notif-status');
        
        // Jika tidak ada notif-item di dalam container
        if (!container.querySelector('.notif-item')) {
            statusText.innerText = "Tidak ada notifikasi";
            document.getElementById('btn-mark-all').style.display = 'none';
        }
    });
</script>