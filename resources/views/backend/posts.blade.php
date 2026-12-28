<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Posts | Wanderlust Admin</title>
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
        <h3>All Posts</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item active">Posts</li></ol></nav>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" id="exportBtn" data-loading-text="Exporting..."><i class="bi bi-download me-1"></i>Export CSV</button>
        <button class="btn btn-primary btn-sm px-3" data-create><i class="bi bi-plus-lg me-1"></i>Quick Add</button>
        <a href="post-create.html" class="btn btn-dark btn-sm px-3"><i class="bi bi-pencil-square me-1"></i>Full Editor</a>
      </div>
    </div>

    <div class="row g-3 mb-4" id="summary">
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3"><small class="text-muted">All</small><h4 class="mb-0" id="cAll">0</h4></div></div></div>
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3"><small class="text-muted"><i class="bi bi-check-circle-fill text-success"></i> Published</small><h4 class="mb-0" id="cPub">0</h4></div></div></div>
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3"><small class="text-muted"><i class="bi bi-pencil-fill text-warning"></i> Draft</small><h4 class="mb-0" id="cDraft">0</h4></div></div></div>
      <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3"><small class="text-muted"><i class="bi bi-clock-fill text-info"></i> Scheduled</small><h4 class="mb-0" id="cSch">0</h4></div></div></div>
    </div>

    <div class="card">
      <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <div class="position-relative me-auto" style="min-width:240px">
          <i class="bi bi-search position-absolute text-muted" style="left:12px;top:50%;transform:translateY(-50%)"></i>
          <input type="text" id="search" class="form-control ps-5" placeholder="Search posts...">
        </div>
        <select class="form-select" style="width:auto" id="statusFilter">
          <option value="">All statuses</option><option>Published</option><option>Draft</option><option>Scheduled</option>
        </select>
        <select class="form-select" style="width:auto" id="catFilter">
          <option value="">All categories</option><option>Asia</option><option>Europe</option><option>Adventure</option><option>Food</option><option>Travel Tips</option>
        </select>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th><input type="checkbox" class="form-check-input" id="checkAll"></th><th>Post</th><th>Author</th><th>Category</th><th>Views</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>
      <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-muted">Showing <strong id="count">0</strong> posts</small>
        <nav><ul class="pagination pagination-sm mb-0"><li class="page-item disabled"><a class="page-link" href="#">Prev</a></li><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">Next</a></li></ul></nav>
      </div>
    </div>
  </main>
</div>

<!-- Add / Edit modal -->
<div class="modal fade" id="itemModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form class="modal-content border-0 rounded-4" id="itemForm" novalidate>
      <div class="modal-header"><h5 class="modal-title">Add New Post</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="id">
        <div class="row g-3">
          <div class="col-12"><label class="form-label">Title <span class="text-danger">*</span></label><input name="title" class="form-control" required minlength="5"><div class="invalid-feedback">Title must be at least 5 characters.</div></div>
          <div class="col-md-6"><label class="form-label">Author</label><select name="author" class="form-select"><option>Imran Hossain</option><option>Nadia Rahman</option><option>Rafi Karim</option><option>Emily Chen</option></select></div>
          <div class="col-md-6"><label class="form-label">Category <span class="text-danger">*</span></label><select name="category" class="form-select" required><option value="">Select...</option><option>Asia</option><option>Europe</option><option>Adventure</option><option>Food</option><option>Travel Tips</option></select><div class="invalid-feedback">Pick a category.</div></div>
          <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option>Published</option><option>Draft</option><option>Scheduled</option></select></div>
          <div class="col-md-6"><label class="form-label">Publish Date</label><input type="date" name="date" class="form-control" required><div class="invalid-feedback">Choose a date.</div></div>
          <div class="col-12"><label class="form-label">Image Seed / URL keyword</label><input name="image" class="form-control" placeholder="e.g. tokyo"></div>
          <div class="col-12"><label class="form-label">Excerpt</label><textarea name="excerpt" rows="3" class="form-control"></textarea></div>
          <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="featured" id="featured"><label class="form-check-label" for="featured">Featured post</label></div></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary px-4" data-loading-text="Saving..."><i class="bi bi-check2 me-1"></i>Save Post</button>
      </div>
    </form>
  </div>
</div>

<!-- View modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4 overflow-hidden" id="viewBody"></div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  const statusBadge = s => ({
    Published: '<span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Published</span>',
    Draft: '<span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-pencil me-1"></i>Draft</span>',
    Scheduled: '<span class="badge bg-info-subtle text-info-emphasis"><i class="bi bi-clock me-1"></i>Scheduled</span>'
  }[s] || s);


  const fmtDate = d => d ? new Date(d).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }) : '—';

  const crud = new Crud({
    key: 'posts', seed: SEED_POSTS, label: 'Post',
    tbody: '#tbody', modal: '#itemModal', form: '#itemForm', search: '#search', count: '#count',
    defaults: () => ({ views: 0, image: 'travel' + Math.floor(Math.random() * 100) }),
    row: p => `
      <tr>
        <td><input type="checkbox" class="form-check-input row-check"></td>
        <td><div class="d-flex align-items-center gap-3">
          <img src="https://picsum.photos/seed/${encodeURIComponent(p.image || 'travel')}/120/90" class="thumb" alt="">
          <div><div class="fw-semibold">${esc(p.title)} ${p.featured ? '<i class="bi bi-star-fill text-warning small" title="Featured"></i>' : ''}</div>
          <small class="text-muted">${esc((p.excerpt || '').slice(0, 45))}</small></div></div></td>
        <td>${esc(p.author)}</td>
        <td><span class="badge bg-primary-subtle text-primary">${esc(p.category)}</span></td>
        <td>${(+p.views || 0).toLocaleString()}</td>
        <td>${statusBadge(p.status)}</td>
        <td class="text-nowrap">${fmtDate(p.date)}</td>
        <td class="text-end text-nowrap">
          <button class="btn btn-sm btn-light action-btn text-info" data-view="${p.id}" title="View"><i class="bi bi-eye"></i></button>
          <button class="btn btn-sm btn-light action-btn text-primary" data-edit="${p.id}" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-light action-btn text-danger" data-delete="${p.id}" title="Delete"><i class="bi bi-trash"></i></button>
        </td>
      </tr>`,
    afterRender: items => {
      document.getElementById('cAll').textContent = items.length;
      document.getElementById('cPub').textContent = items.filter(i => i.status === 'Published').length;
      document.getElementById('cDraft').textContent = items.filter(i => i.status === 'Draft').length;
      document.getElementById('cSch').textContent = items.filter(i => i.status === 'Scheduled').length;
    }
  });

  // Extra filters
  const sf = document.getElementById('statusFilter'), cf = document.getElementById('catFilter');
  crud.extraFilter = i => (!sf.value || i.status === sf.value) && (!cf.value || i.category === cf.value);
  [sf, cf].forEach(s => s.addEventListener('change', () => crud.render()));

  // View (Read)
  const viewModal = new bootstrap.Modal('#viewModal');
  document.getElementById('tbody').addEventListener('click', e => {
    const b = e.target.closest('[data-view]'); if (!b) return;
    const p = crud.find(b.dataset.view);
    document.getElementById('viewBody').innerHTML = `
      <img src="https://picsum.photos/seed/${encodeURIComponent(p.image || 'travel')}/800/400" class="w-100" style="height:220px;object-fit:cover" alt="">
      <div class="p-4">
        <span class="badge bg-primary-subtle text-primary mb-2">${esc(p.category)}</span> ${statusBadge(p.status)}
        <h5 class="mt-2">${esc(p.title)}</h5>
        <p class="text-muted small mb-2"><i class="bi bi-person"></i> ${esc(p.author)} · <i class="bi bi-calendar3"></i> ${fmtDate(p.date)} · <i class="bi bi-eye"></i> ${(+p.views || 0).toLocaleString()}</p>
        <p>${esc(p.excerpt)}</p>
        <div class="text-end"><button class="btn btn-light" data-bs-dismiss="modal">Close</button></div>
      </div>`;
    viewModal.show();
  });

  // Select all
  document.getElementById('checkAll').addEventListener('change', e => document.querySelectorAll('.row-check').forEach(c => c.checked = e.target.checked));

  // Export with loading button
  document.getElementById('exportBtn').addEventListener('click', function () {
    btnLoading(this, true);
    setTimeout(() => {
      const rows = [['Title', 'Author', 'Category', 'Status', 'Date', 'Views'], ...crud.items.map(p => [p.title, p.author, p.category, p.status, p.date, p.views])];
      const csv = rows.map(r => r.map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(',')).join('\n');
      const a = document.createElement('a');
      a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' }));
      a.download = 'posts.csv'; a.click();
      btnLoading(this, false);
      toast('Posts exported', 'info');
    }, 900);
  });
</script>
</body>
</html>
