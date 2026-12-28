<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users | Wanderlust Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="css/admin.css" rel="stylesheet">
</head>
<body>
<aside id="sidebar" class="sidebar"></aside>
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3>Users</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item active">Users</li></ol></nav>
      </div>
      <button class="btn btn-primary btn-sm px-3" data-create><i class="bi bi-person-plus me-1"></i>Add User</button>
    </div>

    <div class="card">
      <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span class="me-auto">Team Members (<span id="count">0</span>)</span>
        <select class="form-select form-select-sm" style="width:auto" id="roleFilter"><option value="">All roles</option><option>Super Admin</option><option>Administrator</option><option>Editor</option><option>Author</option><option>Subscriber</option></select>
        <input id="search" class="form-control form-control-sm" style="max-width:240px" placeholder="Search users...">
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>User</th><th>Role</th><th>Posts</th><th style="width:170px">Profile complete</th><th>Status</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<div class="modal fade" id="itemModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <form class="modal-content border-0 rounded-4" id="itemForm" novalidate>
      <div class="modal-header"><h5 class="modal-title">Add User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="id">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Full Name <span class="text-danger">*</span></label><input name="name" class="form-control" required><div class="invalid-feedback">Name is required.</div></div>
          <div class="col-md-6"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" required><div class="invalid-feedback">Valid email required.</div></div>
          <div class="col-md-6"><label class="form-label">Role</label><select name="role" class="form-select"><option>Author</option><option>Super Admin</option><option>Editor</option><option>Administrator</option><option>Subscriber</option></select></div>
          <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option>Active</option><option>Pending</option><option>Banned</option></select></div>
          <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" autocomplete="new-password" minlength="6" placeholder="Leave blank to keep"><div class="invalid-feedback">At least 6 characters.</div></div>
          <div class="col-md-6"><label class="form-label">Avatar number (1–70)</label><input type="number" name="avatar" min="1" max="70" class="form-control" value="5"></div>
          <div class="col-md-6"><label class="form-label">Posts</label><input type="number" name="posts" min="0" class="form-control" value="0"></div>
          <div class="col-md-6"><label class="form-label">Profile complete (%)</label><input type="range" name="profile" min="0" max="100" class="form-range" value="40"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary px-4" data-loading-text="Saving...">Save User</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  const roleBadge = { "Super Admin": "bg-warning-subtle text-warning-emphasis", Administrator: 'bg-danger-subtle text-danger', Editor: 'bg-primary-subtle text-primary', Author: 'bg-info-subtle text-info-emphasis', Subscriber: 'bg-secondary-subtle text-secondary' };
  const statusBadge = {
    Active: '<span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Active</span>',
    Pending: '<span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-hourglass-split me-1"></i>Pending</span>',
    Banned: '<span class="badge bg-danger-subtle text-danger"><i class="bi bi-slash-circle me-1"></i>Banned</span>'
  };
  const crud = new Crud({
    key: 'users', label: 'User', tbody: '#tbody', modal: '#itemModal', form: '#itemForm', search: '#search', count: '#count',
    defaults: () => ({ joined: new Date().toISOString().slice(0, 10) }),
    seed: [
      { id: 1, name: 'Imran Hossain', email: 'imran@wanderlust.com', role: 'Administrator', status: 'Active', avatar: 15, posts: 142, profile: 100, joined: '2014-03-02' },
      { id: 2, name: 'Nadia Rahman', email: 'nadia@wanderlust.com', role: 'Editor', status: 'Active', avatar: 45, posts: 98, profile: 90, joined: '2017-06-11' },
      { id: 3, name: 'Rafi Karim', email: 'rafi@wanderlust.com', role: 'Author', status: 'Active', avatar: 53, posts: 71, profile: 75, joined: '2019-01-20' },
      { id: 4, name: 'Emily Chen', email: 'emily@wanderlust.com', role: 'Author', status: 'Pending', avatar: 47, posts: 33, profile: 45, joined: '2026-12-21' },
      { id: 5, name: 'Marco Rossi', email: 'marco@example.com', role: 'Subscriber', status: 'Active', avatar: 68, posts: 0, profile: 30, joined: '2025-09-14' },
      { id: 6, name: 'Spam Bot', email: 'bot@spam.io', role: 'Subscriber', status: 'Banned', avatar: 60, posts: 0, profile: 5, joined: '2026-11-02' },
    ],
    row: u => {
      const p = +u.profile || 0, color = p >= 80 ? 'bg-success' : p >= 40 ? 'bg-warning' : 'bg-danger';
      return `<tr>
        <td><div class="d-flex align-items-center gap-3"><img src="https://i.pravatar.cc/100?img=${+u.avatar || 1}" class="avatar" alt=""><div><div class="fw-semibold">${esc(u.name)}</div><small class="text-muted">${esc(u.email)}</small></div></div></td>
        <td><span class="badge ${roleBadge[u.role] || ''}">${esc(u.role)}</span></td>
        <td>${+u.posts || 0}</td>
        <td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:6px"><div class="progress-bar ${color}" style="width:${p}%"></div></div><small>${p}%</small></div></td>
        <td>${statusBadge[u.status] || esc(u.status)}</td>
        <td class="text-nowrap small text-muted">${esc(u.joined)}</td>
        <td class="text-end text-nowrap">
          <button class="btn btn-sm btn-light action-btn text-primary" data-edit="${u.id}" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-light action-btn text-danger" data-delete="${u.id}" title="Delete"><i class="bi bi-trash"></i></button>
        </td></tr>`;
    }
  });
  const rf = document.getElementById('roleFilter');
  crud.extraFilter = u => !rf.value || u.role === rf.value;
  rf.addEventListener('change', () => crud.render());
</script>
</body>
</html>
