/* =========================================================
   Wanderlust Admin – shared layout + UI helpers
   ========================================================= */

// ---------- Sidebar menu ----------
const NAV = [
    { h: 'Main' },
    { href: '/admin', icon: 'speedometer2', label: 'Dashboard' },
    { h: 'Content' },
    { href: '/admin/posts', icon: 'file-earmark-text', label: 'All Posts' },
    { href: '/admin/posts/create', icon: 'plus-square', label: 'Add New Post' },
    { href: '/admin/categories', icon: 'tags', label: 'Categories' },
    { href: '/admin/comments', icon: 'chat-dots', label: 'Comments', badge: '5', badgeClass: 'bg-danger' },
    { h: 'Management' },
    { href: '/admin/users', icon: 'people', label: 'Users' },
    { href: '/admin/ui-elements', icon: 'ui-checks-grid', label: 'UI Elements', badge: 'New', badgeClass: 'bg-success' },
    { href: '/admin/settings', icon: 'gear', label: 'Settings' },
    { h: 'Super Admin' },
    { href: '/admin/roles', icon: 'shield-lock', label: 'Roles & Permissions', badge: 'SA', badgeClass: 'bg-warning text-dark' },
    { h: 'Account' },
    { href: '#logout', icon: 'box-arrow-right', label: 'Logout' },
];

function buildLayout() {
    const page = location.pathname.replace(/\/$/, '') || '/';
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.innerHTML = `
      <a href="/admin" class="brand"><span class="logo"><i class="bi bi-globe-americas"></i></span><span class="label">Wanderlust</span></a>
      <nav>${NAV.map(n => n.h
            ? `<div class="menu-heading">${n.h}</div>`
            : `<a class="nav-link ${page === n.href ? 'active' : ''}" href="${n.href}" title="${n.label}">
             <i class="bi bi-${n.icon}"></i><span class="label">${n.label}</span>
             ${n.badge ? `<span class="badge rounded-pill ${n.badgeClass}">${n.badge}</span>` : ''}
           </a>`).join('')}
      </nav>
      <div class="upgrade">
        <i class="bi bi-rocket-takeoff fs-3 text-warning"></i>
        <p class="small mt-2 mb-2">Storage used</p>
        <div class="progress mb-2" style="height:6px"><div class="progress-bar bg-warning" style="width:68%"></div></div>
        <small>6.8 GB of 10 GB</small>
      </div>`;
        document.body.insertAdjacentHTML('beforeend', '<div class="sidebar-backdrop"></div>');
        document.querySelector('.sidebar-backdrop').addEventListener('click', () => document.body.classList.remove('sidebar-open'));
    }

    const topbar = document.getElementById('topbar');
    if (topbar) {
        topbar.className = 'topbar';
        topbar.innerHTML = `
      <button class="icon-btn" id="toggleSidebar" title="Toggle menu"><i class="bi bi-list fs-5"></i></button>
      <div class="search position-relative flex-grow-1 d-none d-md-block">
        <i class="bi bi-search"></i><input class="form-control" placeholder="Search anything...">
      </div>
      <div class="ms-auto d-flex align-items-center gap-2">
        <a href="/" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-1"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
        <div class="dropdown">
          <button class="icon-btn" data-bs-toggle="dropdown"><i class="bi bi-bell"></i><span class="dot"></span></button>
          <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width:300px">
            <div class="p-3 border-bottom fw-semibold">Notifications</div>
            <a class="dropdown-item py-2 small" href="/admin/comments"><i class="bi bi-chat-dots text-primary me-2"></i>5 new comments awaiting approval</a>
            <a class="dropdown-item py-2 small" href="/admin/users"><i class="bi bi-person-plus text-success me-2"></i>New author registered: Emily</a>
            <a class="dropdown-item py-2 small" href="/admin/posts"><i class="bi bi-graph-up-arrow text-warning me-2"></i>"Bali Waterfalls" is trending</a>
            <a class="dropdown-item text-center small py-2 border-top" href="#">View all</a>
          </div>
        </div>
        <div class="dropdown">
          <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark" data-bs-toggle="dropdown">
            <img src="https://i.pravatar.cc/100?img=15" class="avatar" alt="">
            <div class="d-none d-lg-block lh-sm"><div class="fw-semibold small">Imran Hossain</div><small class="text-muted">Administrator</small></div>
            <i class="bi bi-chevron-down small d-none d-lg-block"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><a class="dropdown-item" href="/admin/settings"><i class="bi bi-person me-2"></i>My Profile</a></li>
            <li><a class="dropdown-item" href="/admin/settings"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li><hr class="dropdown-divider"></li>
           <li><a class="dropdown-item text-danger" href="#logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </div>
      </div>`;
        document.getElementById('toggleSidebar').addEventListener('click', () => {
            if (window.innerWidth < 992) document.body.classList.toggle('sidebar-open');
            else document.body.classList.toggle('sidebar-collapsed');
        });
    }

    // Shared delete-confirm modal + toast container
    document.body.insertAdjacentHTML('beforeend', `
    <div class="modal fade" id="confirmModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 rounded-4 text-center p-3">
          <div class="modal-body">
            <div class="text-danger mb-3" style="font-size:3rem"><i class="bi bi-exclamation-octagon"></i></div>
            <h5>Are you sure?</h5>
            <p class="text-muted small mb-0" id="confirmText">This item will be permanently deleted.</p>
          </div>
          <div class="d-flex gap-2 justify-content-center pb-2">
            <button class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-danger px-4" id="confirmYes">Yes, Delete</button>
          </div>
        </div>
      </div>
    </div>
    <div class="toast-container position-fixed top-0 end-0 p-3" id="toastBox"></div>`);
}

document.addEventListener('click', e => {
    if (!e.target.closest('a[href="#logout"]')) return;
    e.preventDefault();
    document.getElementById('logoutForm')?.submit();
});

// ---------- Helpers ----------
function toast(msg, type = 'success') {
    const icons = { success: 'check-circle-fill', danger: 'x-circle-fill', warning: 'exclamation-triangle-fill', info: 'info-circle-fill' };
    const el = document.createElement('div');
    el.className = `toast align-items-center text-bg-${type} border-0`;
    el.innerHTML = `<div class="d-flex"><div class="toast-body"><i class="bi bi-${icons[type]} me-2"></i>${msg}</div><button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
    document.getElementById('toastBox').appendChild(el);
    new bootstrap.Toast(el, { delay: 2500 }).show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
}

function confirmDelete(text, onYes) {
    const modalEl = document.getElementById('confirmModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    document.getElementById('confirmText').textContent = text;
    const yes = document.getElementById('confirmYes');
    const handler = () => { modal.hide(); onYes(); yes.removeEventListener('click', handler); };
    yes.addEventListener('click', handler);
    modalEl.addEventListener('hidden.bs.modal', () => yes.removeEventListener('click', handler), { once: true });
    modal.show();
}

// Button loading state: <button data-loading-text="Saving...">
function btnLoading(btn, on) {
    if (on) {
        btn.dataset.html = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>${btn.dataset.loadingText || 'Please wait...'}`;
    } else {
        btn.disabled = false;
        btn.innerHTML = btn.dataset.html;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    buildLayout();
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
});
