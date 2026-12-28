<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roles &amp; Permissions | Wanderlust Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="css/admin.css" rel="stylesheet">
  <style>
    .role-card { border-top: 4px solid var(--rc, var(--primary)); transition: transform .2s, box-shadow .2s; }
    .role-card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(15,23,42,.08); }
    .role-icon { width: 46px; height: 46px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; color: #fff; background: var(--rc, var(--primary)); }
    .avatar-stack img { width: 32px; height: 32px; border-radius: 50%; border: 2px solid #fff; margin-left: -8px; object-fit: cover; }
    .avatar-stack img:first-child { margin-left: 0; }
    .matrix th, .matrix td { text-align: center; white-space: nowrap; }
    .matrix th:first-child, .matrix td:first-child { text-align: left; }
    .matrix .module-row td { background: #f8fafc; font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: var(--muted); }
    .matrix .form-check-input { width: 1.2em; height: 1.2em; cursor: pointer; }
    .perm-group { border: 1px solid #eef0f5; border-radius: 12px; padding: 14px; height: 100%; }
    .lock-note { font-size: .75rem; }
  </style>
</head>
<body>
<aside id="sidebar" class="sidebar"></aside>
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3><i class="bi bi-shield-lock text-primary me-2"></i>Roles &amp; Permissions</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item">Super Admin</li><li class="breadcrumb-item active">Roles &amp; Permissions</li></ol></nav>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" id="resetDefaults"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset to defaults</button>
        <button class="btn btn-primary btn-sm px-3" id="addRole"><i class="bi bi-plus-lg me-1"></i>Add Role</button>
      </div>
    </div>

    <div class="alert alert-warning d-flex align-items-center gap-2 small">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <div>Only <strong>Super Admin</strong> can access this section. The Super Admin role always keeps every permission and cannot be edited or deleted.</div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3 d-flex align-items-center gap-3"><span class="icon-btn bg-primary-subtle text-primary"><i class="bi bi-person-badge"></i></span><div><small class="text-muted">Roles</small><h4 class="mb-0" id="stRoles">0</h4></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3 d-flex align-items-center gap-3"><span class="icon-btn bg-success-subtle text-success"><i class="bi bi-key"></i></span><div><small class="text-muted">Permissions</small><h4 class="mb-0" id="stPerms">0</h4></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3 d-flex align-items-center gap-3"><span class="icon-btn bg-info-subtle text-info"><i class="bi bi-people"></i></span><div><small class="text-muted">Users assigned</small><h4 class="mb-0" id="stUsers">0</h4></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3 d-flex align-items-center gap-3"><span class="icon-btn bg-warning-subtle text-warning"><i class="bi bi-grid-3x3-gap"></i></span><div><small class="text-muted">Modules</small><h4 class="mb-0" id="stModules">0</h4></div></div></div></div>
    </div>

    <ul class="nav nav-pills mb-4 gap-2">
      <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabRoles"><i class="bi bi-person-badge me-1"></i>Roles</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabMatrix"><i class="bi bi-grid-3x3-gap me-1"></i>Permission Matrix</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabAssign"><i class="bi bi-person-gear me-1"></i>Assign Roles to Users</button></li>
    </ul>

    <div class="tab-content">
      <!-- Roles cards -->
      <div class="tab-pane fade show active" id="tabRoles">
        <div class="row g-4" id="roleCards"></div>
      </div>

      <!-- Matrix -->
      <div class="tab-pane fade" id="tabMatrix">
        <div class="card">
          <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Permission Matrix <small class="text-muted fw-normal">— tick a box to grant a permission to a role</small></span>
            <div class="d-flex gap-2 align-items-center">
              <span class="badge bg-warning-subtle text-warning-emphasis d-none" id="unsaved"><i class="bi bi-exclamation-circle me-1"></i>Unsaved changes</span>
              <button class="btn btn-light btn-sm" id="discardMatrix">Discard</button>
              <button class="btn btn-primary btn-sm px-3" id="saveMatrix" data-loading-text="Saving..."><i class="bi bi-check2 me-1"></i>Save Changes</button>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-hover matrix mb-0">
              <thead id="matrixHead"></thead>
              <tbody id="matrixBody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Assign -->
      <div class="tab-pane fade" id="tabAssign">
        <div class="card">
          <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>User Role Assignment</span>
            <input class="form-control form-control-sm" style="max-width:240px" id="userSearch" placeholder="Search users...">
          </div>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>User</th><th>Current Role</th><th style="width:220px">Change Role</th><th>Access level</th></tr></thead>
              <tbody id="assignBody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<!-- Role modal -->
<div class="modal fade" id="roleModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <form class="modal-content border-0 rounded-4" id="roleForm" novalidate>
      <div class="modal-header"><h5 class="modal-title" id="roleModalTitle">Add Role</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" id="roleId">
        <div class="row g-3 mb-4">
          <div class="col-md-4"><label class="form-label">Role Name <span class="text-danger">*</span></label><input id="roleName" class="form-control" required maxlength="30"><div class="invalid-feedback">Enter a unique role name.</div></div>
          <div class="col-md-5"><label class="form-label">Description</label><input id="roleDesc" class="form-control" maxlength="80"></div>
          <div class="col-md-2"><label class="form-label">Icon</label><select id="roleIcon" class="form-select"><option value="person">person</option><option value="pencil-square">pencil</option><option value="journal-text">journal</option><option value="shield-check">shield</option><option value="star">star</option><option value="eye">eye</option></select></div>
          <div class="col-md-1"><label class="form-label">Color</label><input type="color" id="roleColor" class="form-control form-control-color w-100" value="#4f46e5"></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Permissions</h6>
          <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" id="checkAllPerms"><label class="form-check-label small" for="checkAllPerms">Select all</label></div>
        </div>
        <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Access granted</span><strong id="permPct">0%</strong></div>
        <div class="progress mb-3" style="height:8px"><div class="progress-bar" id="permBar" style="width:0%"></div></div>
        <div class="row g-3" id="permGroups"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary px-4" id="saveRoleBtn" data-loading-text="Saving..."><i class="bi bi-check2 me-1"></i>Save Role</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  // ---------- Permission catalogue ----------
  const MODULES = {
    Dashboard:  { icon: 'speedometer2', actions: ['view'] },
    Posts:      { icon: 'file-earmark-text', actions: ['view', 'create', 'edit', 'delete', 'publish'] },
    Categories: { icon: 'tags', actions: ['view', 'create', 'edit', 'delete'] },
    Comments:   { icon: 'chat-dots', actions: ['view', 'approve', 'edit', 'delete'] },
    Media:      { icon: 'images', actions: ['view', 'upload', 'delete'] },
    Users:      { icon: 'people', actions: ['view', 'create', 'edit', 'delete'] },
    Roles:      { icon: 'shield-lock', actions: ['view', 'create', 'edit', 'delete'] },
    Settings:   { icon: 'gear', actions: ['view', 'edit'] },
  };
  const ALL_PERMS = Object.entries(MODULES).flatMap(([m, d]) => d.actions.map(a => `${m.toLowerCase()}.${a}`));
  const pick = (...mods) => ALL_PERMS.filter(p => mods.some(m => p === m || p.startsWith(m + '.')));

  const DEFAULT_ROLES = [
    { id: 1, name: 'Super Admin', desc: 'Full, unrestricted access to everything', icon: 'shield-fill-check', color: '#dc2626', locked: true, perms: [...ALL_PERMS] },
    { id: 2, name: 'Administrator', desc: 'Manages content, users and settings', icon: 'shield-check', color: '#4f46e5', perms: ALL_PERMS.filter(p => !p.startsWith('roles.')) },
    { id: 3, name: 'Editor', desc: 'Edits and publishes everyone\'s content', icon: 'pencil-square', color: '#0ea5e9', perms: [...pick('dashboard', 'posts', 'categories', 'comments', 'media'), 'users.view'] },
    { id: 4, name: 'Author', desc: 'Writes and manages own posts', icon: 'journal-text', color: '#10b981', perms: ['dashboard.view', 'posts.view', 'posts.create', 'posts.edit', 'categories.view', 'comments.view', 'media.view', 'media.upload'] },
    { id: 5, name: 'Subscriber', desc: 'Can read and comment only', icon: 'person', color: '#64748b', perms: ['dashboard.view'] },
  ];
  const DEFAULT_ASSIGN = [
    { id: 1, name: 'Imran Hossain', email: 'imran@wanderlust.com', avatar: 15, role: 1 },
    { id: 2, name: 'Nadia Rahman', email: 'nadia@wanderlust.com', avatar: 45, role: 3 },
    { id: 3, name: 'Rafi Karim', email: 'rafi@wanderlust.com', avatar: 53, role: 4 },
    { id: 4, name: 'Emily Chen', email: 'emily@wanderlust.com', avatar: 47, role: 4 },
    { id: 5, name: 'Tanvir Alam', email: 'tanvir@wanderlust.com', avatar: 59, role: 2 },
    { id: 6, name: 'Marco Rossi', email: 'marco@example.com', avatar: 68, role: 5 },
    { id: 7, name: 'Ayesha Khan', email: 'ayesha@example.com', avatar: 23, role: 5 },
  ];

  const load = (k, d) => JSON.parse(localStorage.getItem('wl_' + k) || 'null') || structuredClone(d);
  let roles = load('roles', DEFAULT_ROLES);
  let assign = load('role_users', DEFAULT_ASSIGN);
  let draft = null; // matrix working copy
  const persist = () => { localStorage.setItem('wl_roles', JSON.stringify(roles)); localStorage.setItem('wl_role_users', JSON.stringify(assign)); };
  const $ = id => document.getElementById(id);
  const roleById = id => roles.find(r => r.id === +id);
  const label = p => p.split('.')[1].replace(/^\w/, c => c.toUpperCase());

  // ---------- Stats ----------
  function renderStats() {
    $('stRoles').textContent = roles.length;
    $('stPerms').textContent = ALL_PERMS.length;
    $('stUsers').textContent = assign.length;
    $('stModules').textContent = Object.keys(MODULES).length;
  }

  // ---------- Role cards ----------
  function renderCards() {
    $('roleCards').innerHTML = roles.map(r => {
      const users = assign.filter(u => u.role === r.id);
      const pct = Math.round(r.perms.length / ALL_PERMS.length * 100);
      const mods = Object.keys(MODULES).filter(m => r.perms.some(p => p.startsWith(m.toLowerCase() + '.')));
      return `<div class="col-md-6 col-xl-4">
        <div class="card role-card h-100" style="--rc:${esc(r.color)}">
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div class="d-flex gap-3 align-items-center">
                <span class="role-icon"><i class="bi bi-${esc(r.icon)}"></i></span>
                <div><h5 class="mb-0">${esc(r.name)} ${r.locked ? '<i class="bi bi-lock-fill text-warning small" title="System role"></i>' : ''}</h5><small class="text-muted">${esc(r.desc)}</small></div>
              </div>
              <div class="dropdown">
                <button class="btn btn-sm btn-light action-btn" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                  <li><button class="dropdown-item" data-edit-role="${r.id}" ${r.locked ? 'disabled' : ''}><i class="bi bi-pencil me-2"></i>Edit</button></li>
                  <li><button class="dropdown-item" data-clone-role="${r.id}"><i class="bi bi-copy me-2"></i>Duplicate</button></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><button class="dropdown-item text-danger" data-del-role="${r.id}" ${r.locked ? 'disabled' : ''}><i class="bi bi-trash me-2"></i>Delete</button></li>
                </ul>
              </div>
            </div>
            <div class="d-flex justify-content-between small mb-1"><span>${r.perms.length} of ${ALL_PERMS.length} permissions</span><strong>${pct}%</strong></div>
            <div class="progress mb-3" style="height:6px"><div class="progress-bar" style="width:${pct}%;background:${esc(r.color)}"></div></div>
            <div class="mb-3 d-flex flex-wrap gap-1">${mods.length ? mods.map(m => `<span class="badge bg-light text-dark border"><i class="bi bi-${MODULES[m].icon} me-1"></i>${m}</span>`).join('') : '<small class="text-muted">No access</small>'}</div>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <div class="avatar-stack d-flex align-items-center">${users.slice(0, 4).map(u => `<img src="https://i.pravatar.cc/80?img=${u.avatar}" title="${esc(u.name)}" alt="">`).join('')}
                <small class="text-muted ms-2">${users.length} user${users.length === 1 ? '' : 's'}</small></div>
              ${r.locked ? '<span class="lock-note text-muted"><i class="bi bi-lock me-1"></i>Protected</span>'
                : `<button class="btn btn-sm btn-outline-primary" data-edit-role="${r.id}"><i class="bi bi-sliders me-1"></i>Permissions</button>`}
            </div>
          </div>
        </div>
      </div>`;
    }).join('') + `<div class="col-md-6 col-xl-4">
        <button class="card h-100 w-100 border-2 bg-transparent text-muted d-flex align-items-center justify-content-center p-5" style="border:2px dashed #c7d2fe!important;min-height:230px" id="addRoleCard">
          <i class="bi bi-plus-circle fs-1 text-primary"></i><span class="mt-2 fw-semibold">Create New Role</span>
        </button></div>`;
    $('addRoleCard').addEventListener('click', () => openRole());
  }

  // ---------- Matrix ----------
  function renderMatrix() {
    if (!draft) draft = structuredClone(roles);
    $('matrixHead').innerHTML = `<tr><th>Permission</th>${draft.map(r => `<th><span class="d-inline-block rounded-circle me-1" style="width:8px;height:8px;background:${esc(r.color)}"></span>${esc(r.name)}</th>`).join('')}</tr>`;
    $('matrixBody').innerHTML = Object.entries(MODULES).map(([m, d]) => {
      const key = m.toLowerCase();
      const head = `<tr class="module-row"><td><i class="bi bi-${d.icon} me-2"></i>${m}</td>${draft.map(r => {
        const all = d.actions.every(a => r.perms.includes(`${key}.${a}`));
        return `<td><input type="checkbox" class="form-check-input" title="Toggle all ${m} permissions" data-mod="${key}" data-role="${r.id}" ${all ? 'checked' : ''} ${r.locked ? 'disabled' : ''}></td>`;
      }).join('')}</tr>`;
      const rows = d.actions.map(a => `<tr><td class="ps-4">${label(key + '.' + a)} <code class="small text-muted ms-1">${key}.${a}</code></td>${draft.map(r =>
        `<td><input type="checkbox" class="form-check-input" data-perm="${key}.${a}" data-role="${r.id}" ${r.perms.includes(`${key}.${a}`) ? 'checked' : ''} ${r.locked ? 'disabled' : ''}></td>`).join('')}</tr>`).join('');
      return head + rows;
    }).join('');
  }
  $('matrixBody').addEventListener('change', e => {
    const cb = e.target; const r = draft.find(x => x.id === +cb.dataset.role);
    if (cb.dataset.perm) {
      r.perms = cb.checked ? [...new Set([...r.perms, cb.dataset.perm])] : r.perms.filter(p => p !== cb.dataset.perm);
    } else if (cb.dataset.mod) {
      const modPerms = MODULES[Object.keys(MODULES).find(m => m.toLowerCase() === cb.dataset.mod)].actions.map(a => `${cb.dataset.mod}.${a}`);
      r.perms = cb.checked ? [...new Set([...r.perms, ...modPerms])] : r.perms.filter(p => !modPerms.includes(p));
    }
    $('unsaved').classList.remove('d-none');
    renderMatrix();
  });
  $('saveMatrix').addEventListener('click', function () {
    btnLoading(this, true);
    setTimeout(() => {
      roles = structuredClone(draft); persist();
      btnLoading(this, false); $('unsaved').classList.add('d-none');
      renderAll(); toast('Permissions updated');
    }, 700);
  });
  $('discardMatrix').addEventListener('click', () => { draft = null; $('unsaved').classList.add('d-none'); renderMatrix(); toast('Changes discarded', 'info'); });

  // ---------- Assign roles ----------
  function renderAssign() {
    const q = $('userSearch').value.toLowerCase();
    $('assignBody').innerHTML = assign.filter(u => (u.name + u.email).toLowerCase().includes(q)).map(u => {
      const r = roleById(u.role) || { name: 'None', color: '#94a3b8', perms: [] };
      const pct = Math.round(r.perms.length / ALL_PERMS.length * 100);
      return `<tr>
        <td><div class="d-flex align-items-center gap-3"><img src="https://i.pravatar.cc/100?img=${u.avatar}" class="avatar" alt=""><div><div class="fw-semibold">${esc(u.name)}</div><small class="text-muted">${esc(u.email)}</small></div></div></td>
        <td><span class="badge" style="background:${esc(r.color)}">${esc(r.name)}</span></td>
        <td><select class="form-select form-select-sm" data-user="${u.id}">${roles.map(x => `<option value="${x.id}" ${x.id === u.role ? 'selected' : ''}>${esc(x.name)}</option>`).join('')}</select></td>
        <td style="min-width:160px"><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:6px"><div class="progress-bar" style="width:${pct}%;background:${esc(r.color)}"></div></div><small>${pct}%</small></div></td>
      </tr>`;
    }).join('') || '<tr><td colspan="4" class="text-center text-muted py-4">No users found</td></tr>';
  }
  $('userSearch').addEventListener('input', renderAssign);
  $('assignBody').addEventListener('change', e => {
    const sel = e.target.closest('[data-user]'); if (!sel) return;
    const u = assign.find(x => x.id === +sel.dataset.user);
    const superId = roles.find(r => r.locked)?.id;
    if (u.role === superId && +sel.value !== superId && assign.filter(x => x.role === superId).length === 1) {
      sel.value = superId; toast('At least one Super Admin is required', 'warning'); return;
    }
    u.role = +sel.value; persist(); renderAll();
    toast(`${u.name} is now ${roleById(u.role).name}`);
  });

  // ---------- Role modal (create / edit) ----------
  const roleModal = new bootstrap.Modal('#roleModal');
  const form = $('roleForm');
  function renderPermGroups(selected) {
    $('permGroups').innerHTML = Object.entries(MODULES).map(([m, d]) => {
      const key = m.toLowerCase();
      return `<div class="col-md-6 col-lg-3"><div class="perm-group">
        <div class="form-check mb-2"><input class="form-check-input mod-all" type="checkbox" id="ma-${key}" data-mod="${key}"><label class="form-check-label fw-semibold" for="ma-${key}"><i class="bi bi-${d.icon} me-1 text-primary"></i>${m}</label></div>
        ${d.actions.map(a => `<div class="form-check ms-3"><input class="form-check-input perm" type="checkbox" id="p-${key}-${a}" value="${key}.${a}" ${selected.includes(`${key}.${a}`) ? 'checked' : ''}><label class="form-check-label small" for="p-${key}-${a}">${label(key + '.' + a)}</label></div>`).join('')}
      </div></div>`;
    }).join('');
    syncModal();
  }
  function syncModal() {
    const perms = [...form.querySelectorAll('.perm')];
    form.querySelectorAll('.mod-all').forEach(ma => {
      const group = perms.filter(p => p.value.startsWith(ma.dataset.mod + '.'));
      const n = group.filter(p => p.checked).length;
      ma.checked = n === group.length; ma.indeterminate = n > 0 && n < group.length;
    });
    const n = perms.filter(p => p.checked).length, pct = Math.round(n / perms.length * 100);
    $('checkAllPerms').checked = n === perms.length;
    $('permPct').textContent = `${pct}% (${n}/${perms.length})`;
    $('permBar').style.width = pct + '%';
    $('permBar').className = 'progress-bar ' + (pct > 75 ? 'bg-danger' : pct > 40 ? 'bg-warning' : 'bg-success');
  }
  $('permGroups').addEventListener('change', e => {
    if (e.target.classList.contains('mod-all')) form.querySelectorAll(`.perm[value^="${e.target.dataset.mod}."]`).forEach(p => p.checked = e.target.checked);
    syncModal();
  });
  $('checkAllPerms').addEventListener('change', e => { form.querySelectorAll('.perm').forEach(p => p.checked = e.target.checked); syncModal(); });

  function openRole(r, clone = false) {
    form.classList.remove('was-validated');
    $('roleId').value = r && !clone ? r.id : '';
    $('roleName').value = r ? (clone ? r.name + ' Copy' : r.name) : '';
    $('roleDesc').value = r ? r.desc : '';
    $('roleIcon').value = r && [...$('roleIcon').options].some(o => o.value === r.icon) ? r.icon : 'person';
    $('roleColor').value = r ? r.color : '#4f46e5';
    $('roleModalTitle').textContent = r && !clone ? `Edit Role: ${r.name}` : 'Add New Role';
    renderPermGroups(r ? r.perms : ['dashboard.view']);
    roleModal.show();
  }
  $('addRole').addEventListener('click', () => openRole());

  form.addEventListener('submit', e => {
    e.preventDefault();
    const name = $('roleName').value.trim(), id = +$('roleId').value;
    const dup = roles.some(r => r.name.toLowerCase() === name.toLowerCase() && r.id !== id);
    $('roleName').setCustomValidity(name && !dup ? '' : 'invalid');
    if (!form.checkValidity()) { form.classList.add('was-validated'); return; }
    const btn = $('saveRoleBtn'); btnLoading(btn, true);
    setTimeout(() => {
      const data = { name, desc: $('roleDesc').value.trim(), icon: $('roleIcon').value, color: $('roleColor').value, perms: [...form.querySelectorAll('.perm:checked')].map(p => p.value) };
      if (id) Object.assign(roleById(id), data); else roles.push({ id: Date.now(), ...data });
      persist(); draft = null; renderAll();
      btnLoading(btn, false); roleModal.hide();
      toast(`Role "${name}" ${id ? 'updated' : 'created'}`);
    }, 700);
  });

  // Card actions
  $('roleCards').addEventListener('click', e => {
    const ed = e.target.closest('[data-edit-role]'), cl = e.target.closest('[data-clone-role]'), del = e.target.closest('[data-del-role]');
    if (ed) openRole(roleById(ed.dataset.editRole));
    if (cl) openRole(roleById(cl.dataset.cloneRole), true);
    if (del) {
      const r = roleById(del.dataset.delRole);
      const count = assign.filter(u => u.role === r.id).length;
      const fallback = roles.find(x => x.name === 'Subscriber' && x.id !== r.id) || roles.find(x => !x.locked && x.id !== r.id) || roles[0];
      confirmDelete(`Delete role "${r.name}"?${count ? ` ${count} user(s) will be moved to ${fallback.name}.` : ''}`, () => {
        assign.forEach(u => { if (u.role === r.id) u.role = fallback.id; });
        roles = roles.filter(x => x.id !== r.id);
        persist(); draft = null; renderAll();
        toast(`Role "${r.name}" deleted`, 'danger');
      });
    }
  });

  $('resetDefaults').addEventListener('click', () => confirmDelete('Reset all roles, permissions and assignments to the defaults?', () => {
    roles = structuredClone(DEFAULT_ROLES); assign = structuredClone(DEFAULT_ASSIGN);
    persist(); draft = null; renderAll(); toast('Restored default roles', 'info');
  }));

  function renderAll() { renderStats(); renderCards(); renderMatrix(); renderAssign(); }
  renderAll();
</script>
</body>
</html>
