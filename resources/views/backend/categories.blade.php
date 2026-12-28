<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Categories | Wanderlust Admin</title>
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
        <h3>Categories</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item active">Categories</li></ol></nav>
      </div>
      <button class="btn btn-primary btn-sm px-3" data-create><i class="bi bi-plus-lg me-1"></i>Add Category</button>
    </div>

    <div class="card">
      <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span class="me-auto">All Categories (<span id="count">0</span>)</span>
        <input id="search" class="form-control form-control-sm" style="max-width:240px" placeholder="Search categories...">
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Name</th><th>Slug</th><th>Description</th><th style="width:200px">Share of posts</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<div class="modal fade" id="itemModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content border-0 rounded-4" id="itemForm" novalidate>
      <div class="modal-header"><h5 class="modal-title">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="id">
        <div class="mb-3"><label class="form-label">Name <span class="text-danger">*</span></label><input name="name" class="form-control" required><div class="invalid-feedback">Name is required.</div></div>
        <div class="mb-3"><label class="form-label">Slug <span class="text-danger">*</span></label><input name="slug" class="form-control" required pattern="[a-z0-9\-]+"><div class="invalid-feedback">Lowercase letters, numbers and dashes only.</div></div>
        <div class="mb-3"><label class="form-label">Icon (Bootstrap Icons name)</label><input name="icon" class="form-control" placeholder="e.g. airplane"></div>
        <div class="mb-3"><label class="form-label">Number of posts</label><input type="number" min="0" name="posts" class="form-control" value="0"></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="active" id="active" checked><label class="form-check-label" for="active">Active</label></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary px-4" data-loading-text="Saving...">Save</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  let total = 1;
  const crud = new Crud({
    key: 'categories', label: 'Category', tbody: '#tbody', modal: '#itemModal', form: '#itemForm', search: '#search', count: '#count',
    seed: [
      { id: 1, name: 'Asia', slug: 'asia', icon: 'globe-asia-australia', posts: 142, description: 'Temples, beaches and street food.', active: true },
      { id: 2, name: 'Europe', slug: 'europe', icon: 'globe-europe-africa', posts: 118, description: 'Old towns, rail trips and islands.', active: true },
      { id: 3, name: 'Adventure', slug: 'adventure', icon: 'compass', posts: 96, description: 'Treks, climbs and wild places.', active: true },
      { id: 4, name: 'Travel Tips', slug: 'travel-tips', icon: 'lightbulb', posts: 74, description: 'Packing, budgeting and planning.', active: true },
      { id: 5, name: 'Food', slug: 'food', icon: 'cup-hot', posts: 56, description: 'Eat your way around the world.', active: false },
    ],
    row: c => {
      const pct = Math.round((+c.posts || 0) / total * 100);
      return `<tr>
        <td><div class="d-flex align-items-center gap-2"><span class="icon-btn bg-primary-subtle text-primary"><i class="bi bi-${esc(c.icon || 'tag')}"></i></span><strong>${esc(c.name)}</strong></div></td>
        <td><code>${esc(c.slug)}</code></td>
        <td class="text-muted small">${esc(c.description)}</td>
        <td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:6px"><div class="progress-bar bg-primary" style="width:${pct}%"></div></div><small class="text-muted text-nowrap">${c.posts} · ${pct}%</small></div></td>
        <td>${c.active ? '<span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Active</span>' : '<span class="badge bg-secondary-subtle text-secondary"><i class="bi bi-pause-circle me-1"></i>Hidden</span>'}</td>
        <td class="text-end text-nowrap">
          <button class="btn btn-sm btn-light action-btn text-primary" data-edit="${c.id}" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-light action-btn text-danger" data-delete="${c.id}" title="Delete"><i class="bi bi-trash"></i></button>
        </td></tr>`;
    }
  });
  // compute totals before each render so the share bars stay correct
  const origRender = crud.render.bind(crud);
  crud.render = () => { total = crud.items.reduce((s, c) => s + (+c.posts || 0), 0) || 1; origRender(); };
  crud.render();

  // auto slug
  const f = document.getElementById('itemForm');
  f.elements.name.addEventListener('input', () => { if (!f.elements.id.value) f.elements.slug.value = f.elements.name.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); });
</script>
</body>
</html>
