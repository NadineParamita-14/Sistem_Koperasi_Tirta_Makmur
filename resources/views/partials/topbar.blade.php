<header class="topbar">
  <button class="icon-btn" id="sidebarToggle" aria-label="Toggle sidebar" type="button">
    <span class="burger"></span>
  </button>

  <div class="topbar__title">
    <div class="hello">{{ $title ?? 'Selamat Datang!' }}</div>
    <div class="role">{{ $subtitle ?? '' }}</div>
  </div>

  <div class="topbar__actions">
    {{-- WAJIB: tambahkan onclick toggleNotif() --}}
    <button class="icon-btn" type="button" aria-label="Notifikasi" onclick="toggleNotif()" style="position: relative;">
      <span class="bell">
        {!! file_get_contents(public_path('icons/notif.svg')) !!}
      </span>

      {{-- Indikator Angka Notifikasi --}}
      @if(auth()->check())
        @php
          $unreadCount = auth()->user()->unreadNotifications->count();
        @endphp

        @if($unreadCount > 0)
          <span style="position: absolute; top: -2px; right: -2px; background-color: #ef4444; color: white; font-size: 10px; font-weight: bold; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 10px; display: flex; align-items: center; justify-content: center; border: 2px solid #fff; pointer-events: none;">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
          </span>
        @endif
      @endif
      
    </button>
  </div>
</header>