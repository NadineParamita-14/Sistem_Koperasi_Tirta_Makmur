(function () {
  const root = document.getElementById('adminRoot');
  const toggle = document.getElementById('sidebarToggle');
  const overlay = document.getElementById('sidebarOverlay');

  if (!root || !toggle) return;

  const MOBILE_BREAKPOINT = 720;

  /* =========================
     LOAD COLLAPSE STATE (DESKTOP)
  ========================== */
  const saved = localStorage.getItem('admin.sidebarCollapsed');
  if (saved === '1') {
    root.classList.add('is-collapsed');
  }

  /* =========================
     TOGGLE SIDEBAR
  ========================== */
  toggle.addEventListener('click', () => {

    // MOBILE MODE
    if (window.innerWidth <= MOBILE_BREAKPOINT) {
      root.classList.toggle('is-sidebar-open');
      return;
    }

    // DESKTOP MODE (collapse)
    root.classList.toggle('is-collapsed');

    localStorage.setItem(
      'admin.sidebarCollapsed',
      root.classList.contains('is-collapsed') ? '1' : '0'
    );
  });

  /* =========================
     OVERLAY CLICK (MOBILE)
  ========================== */
  if (overlay) {
    overlay.addEventListener('click', () => {
      root.classList.remove('is-sidebar-open');
    });
  }

  /* =========================
     RESET STATE ON RESIZE
  ========================== */
  window.addEventListener('resize', () => {
    if (window.innerWidth > MOBILE_BREAKPOINT) {
      root.classList.remove('is-sidebar-open');
    }
  });

})();
