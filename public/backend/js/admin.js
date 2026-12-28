/* =========================================================
   Wanderlust Admin – shared layout + reusable CRUD helper
   ========================================================= */

// ---------- Demo data ----------
const SEED_POSTS = [
  { id: 1, title: 'Sunsets in Santorini: A Complete Island Guide', author: 'Imran Hossain', category: 'Europe', status: 'Published', date: '2026-12-18', image: 'santorini', views: 12480, featured: true, excerpt: 'White-washed villages and volcanic beaches.' },
  { id: 2, title: '10 Hidden Waterfalls in Bali You Must Visit', author: 'Nadia Rahman', category: 'Asia', status: 'Published', date: '2026-12-12', image: 'bali', views: 18902, featured: true, excerpt: 'Jungle cascades known only to locals.' },
  { id: 3, title: 'Maldives on a Mid-Range Budget', author: 'Imran Hossain', category: 'Asia', status: 'Draft', date: '2026-12-20', image: 'maldives', views: 0, featured: false, excerpt: 'Overwater villas without breaking the bank.' },
  { id: 4, title: 'Trekking Patagonia: The W Trek on a Budget', author: 'Rafi Karim', category: 'Adventure', status: 'Published', date: '2026-12-05', image: 'patagonia', views: 9311, featured: false, excerpt: 'Glaciers and granite towers for under $600.' },
  { id: 5, title: 'A Street Food Crawl Through Bangkok', author: 'Nadia Rahman', category: 'Food', status: 'Published', date: '2026-11-28', image: 'streetfood', views: 7644, featured: false, excerpt: '25 dishes, 3 nights.' },
  { id: 6, title: 'Chasing Northern Lights in Iceland', author: 'Emily Chen', category: 'Adventure', status: 'Scheduled', date: '2026-12-28', image: 'iceland', views: 0, featured: false, excerpt: 'Aurora forecasts, gear and the best spots.' },
  { id: 7, title: 'Kyoto in Autumn: Temples & Maple Leaves', author: 'Imran Hossain', category: 'Asia', status: 'Published', date: '2026-11-20', image: 'kyoto', views: 11020, featured: false, excerpt: "Japan's ancient capital at its best." },
  { id: 8, title: '15 Packing Hacks for Carry-On Only Travel', author: 'Rafi Karim', category: 'Travel Tips', status: 'Draft', date: '2026-12-22', image: 'luggage', views: 0, featured: false, excerpt: 'Travel light, travel far.' },
];

// ---------- Sidebar menu ----------
const NAV = [
  { h: 'Main' },
  { href: 'index.html', icon: 'speedometer2', label: 'Dashboard' },
  { h: 'Content' },
  { href: 'posts.html', icon: 'file-earmark-text', label: 'All Posts' },
  { href: 'post-create.html', icon: 'plus-square', label: 'Add New Post' },
  { href: 'categories.html', icon: 'tags', label: 'Categories' },
  { href: 'comments.html', icon: 'chat-dots', label: 'Comments', badge: '5', badgeClass: 'bg-danger' },
  { h: 'Management' },
  { href: 'users.html', icon: 'people', label: 'Users' },
  { href: 'ui-elements.html', icon: 'ui-checks-grid', label: 'UI Elements', badge: 'New', badgeClass: 'bg-success' },
  { href: 'settings.html', icon: 'gear', label: 'Settings' },
  { h: 'Super Admin' },
  { href: 'roles.html', icon: 'shield-lock', label: 'Roles & Permissions', badge: 'SA', badgeClass: 'bg-warning text-dark' },
  { h: 'Account' },
  { href: 'login.html', icon: 'box-arrow-right', label: 'Logout' },
];

function buildLayout() {
  const page = location.pathname.split('/').pop() || 'index.html';
  const sidebar = document.getElementById('sidebar');
  if (sidebar) {
    sidebar.innerHTML = `
      <a href="index.html" class="brand"><span class="logo"><i class="bi bi-globe-americas"></i></span><span class="label">Wanderlust</span></a>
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
        <a href="../travel-blog-frontend/index.html" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-1"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
        <div class="dropdown">
          <button class="icon-btn" data-bs-toggle="dropdown"><i class="bi bi-bell"></i><span class="dot"></span></button>
          <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width:300px">
            <div class="p-3 border-bottom fw-semibold">Notifications</div>
            <a class="dropdown-item py-2 small" href="comments.html"><i class="bi bi-chat-dots text-primary me-2"></i>5 new comments awaiting approval</a>
            <a class="dropdown-item py-2 small" href="users.html"><i class="bi bi-person-plus text-success me-2"></i>New author registered: Emily</a>
            <a class="dropdown-item py-2 small" href="posts.html"><i class="bi bi-graph-up-arrow text-warning me-2"></i>"Bali Waterfalls" is trending</a>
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
            <li><a class="dropdown-item" href="settings.html"><i class="bi bi-person me-2"></i>My Profile</a></li>
            <li><a class="dropdown-item" href="settings.html"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="login.html"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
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

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

/* ---------- Reusable CRUD (stores data in localStorage) ----------
   new Crud({
     key: 'posts', seed: [...], tbody: '#tbody', row: item => '<tr>..</tr>',
     modal: '#itemModal', form: '#itemForm', search: '#search',
     filter: (item, q) => bool, count: '#count', label: 'Post'
   })
   Row buttons: data-edit="id" / data-delete="id"
   Open-create button: data-create
*/
class Crud {
  constructor(o) {
    this.o = o;
    this.items = JSON.parse(localStorage.getItem('wl_' + o.key) || 'null') || o.seed;
    this.tbody = document.querySelector(o.tbody);
    this.form = o.form && document.querySelector(o.form);
    this.modalEl = o.modal && document.querySelector(o.modal);
    this.modal = this.modalEl && new bootstrap.Modal(this.modalEl);
    this.q = '';
    this.extraFilter = () => true;

    document.querySelectorAll('[data-create]').forEach(b => b.addEventListener('click', () => this.openForm()));
    if (o.search) document.querySelector(o.search).addEventListener('input', e => { this.q = e.target.value.toLowerCase(); this.render(); });

    this.tbody.addEventListener('click', e => {
      const ed = e.target.closest('[data-edit]');
      const del = e.target.closest('[data-delete]');
      if (ed) this.openForm(this.find(ed.dataset.edit));
      if (del) {
        const item = this.find(del.dataset.delete);
        confirmDelete(`"${item.title || item.name}" will be permanently deleted.`, () => this.remove(item.id));
      }
    });

    if (this.form) this.form.addEventListener('submit', e => this.submit(e));
    this.render();
  }
  find(id) { return this.items.find(i => String(i.id) === String(id)); }
  save() { localStorage.setItem('wl_' + this.o.key, JSON.stringify(this.items)); }
  visible() {
    return this.items.filter(i => this.extraFilter(i) &&
      (!this.q || Object.values(i).join(' ').toLowerCase().includes(this.q)));
  }
  render() {
    const list = this.visible();
    this.tbody.innerHTML = list.length ? list.map(this.o.row).join('')
      : `<tr><td colspan="20" class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 d-block mb-2"></i>No records found</td></tr>`;
    if (this.o.count) document.querySelector(this.o.count).textContent = list.length;
    if (this.o.afterRender) this.o.afterRender(this.items);
  }
  openForm(item) {
    this.form.reset();
    this.form.classList.remove('was-validated');
    this.form.elements.id.value = item ? item.id : '';
    if (item) Object.keys(item).forEach(k => {
      const f = this.form.elements[k];
      if (!f) return;
      if (f.type === 'checkbox') f.checked = !!item[k]; else f.value = item[k];
    });
    const title = this.modalEl.querySelector('.modal-title');
    if (title) title.textContent = (item ? 'Edit ' : 'Add New ') + this.o.label;
    this.modal.show();
  }
  submit(e) {
    e.preventDefault();
    if (!this.form.checkValidity()) { this.form.classList.add('was-validated'); return; }
    const btn = this.form.querySelector('[type=submit]') || this.modalEl.querySelector('[type=submit]');
    btnLoading(btn, true);
    setTimeout(() => {
      const data = {};
      [...this.form.elements].forEach(f => {
        if (!f.name) return;
        data[f.name] = f.type === 'checkbox' ? f.checked : f.value;
      });
      const isEdit = !!data.id;
      if (isEdit) Object.assign(this.find(data.id), data);
      else {
        data.id = Date.now();
        this.items.unshift(this.o.defaults ? { ...this.o.defaults(), ...data } : data);
      }
      this.save(); this.render();
      btnLoading(btn, false);
      this.modal.hide();
      toast(`${this.o.label} ${isEdit ? 'updated' : 'created'} successfully`);
    }, 700);
  }
  remove(id) {
    this.items = this.items.filter(i => String(i.id) !== String(id));
    this.save(); this.render();
    toast(`${this.o.label} deleted`, 'danger');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  buildLayout();
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
});
