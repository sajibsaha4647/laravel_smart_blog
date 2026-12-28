<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comments | Wanderlust Admin</title>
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
    <div class="page-title mb-4">
      <h3>Comments</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item active">Comments</li></ol></nav>
    </div>

    <div class="card">
      <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <ul class="nav nav-pills nav-sm me-auto" id="tabs">
          <li class="nav-item"><button class="nav-link active py-1" data-s="">All</button></li>
          <li class="nav-item"><button class="nav-link py-1" data-s="Pending">Pending</button></li>
          <li class="nav-item"><button class="nav-link py-1" data-s="Approved">Approved</button></li>
          <li class="nav-item"><button class="nav-link py-1" data-s="Spam">Spam</button></li>
        </ul>
        <input id="search" class="form-control form-control-sm" style="max-width:240px" placeholder="Search comments...">
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Author</th><th style="min-width:280px">Comment</th><th>On Post</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>
      <div class="card-body small text-muted">Showing <strong id="count">0</strong> comments</div>
    </div>
  </main>
</div>

<!-- Reply / edit modal -->
<div class="modal fade" id="itemModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content border-0 rounded-4" id="itemForm" novalidate>
      <div class="modal-header"><h5 class="modal-title">Edit Comment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="id">
        <div class="mb-3"><label class="form-label">Author</label><input name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Comment</label><textarea name="text" class="form-control" rows="4" required></textarea></div>
        <div class="mb-3"><label class="form-label">Post</label><input name="post" class="form-control"></div>
        <div><label class="form-label">Status</label><select name="status" class="form-select"><option>Pending</option><option>Approved</option><option>Spam</option></select></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary px-4" data-loading-text="Saving...">Save</button></div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  const badge = {
    Pending: '<span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-hourglass-split me-1"></i>Pending</span>',
    Approved: '<span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Approved</span>',
    Spam: '<span class="badge bg-danger-subtle text-danger"><i class="bi bi-shield-exclamation me-1"></i>Spam</span>'
  };
  const crud = new Crud({
    key: 'comments', label: 'Comment', tbody: '#tbody', modal: '#itemModal', form: '#itemForm', search: '#search', count: '#count',
    seed: [
      { id: 1, name: 'Sarah Johnson', avatar: 32, text: 'Skaros Rock was the highlight of our trip, thanks for the tip!', post: 'Sunsets in Santorini', status: 'Approved' },
      { id: 2, name: 'Rahim Ahmed', avatar: 12, text: 'Is October still warm enough for swimming?', post: 'Sunsets in Santorini', status: 'Pending' },
      { id: 3, name: 'Emily Chen', avatar: 47, text: 'Which waterfall needs the longest hike? Planning for March.', post: '10 Hidden Waterfalls in Bali', status: 'Pending' },
      { id: 4, name: 'Marco Rossi', avatar: 68, text: 'Did the W Trek last year — your budget tips were spot on.', post: 'Trekking Patagonia', status: 'Approved' },
      { id: 5, name: 'CheapPills', avatar: 60, text: 'Buy cheap followers now!!! click here', post: 'A Street Food Crawl', status: 'Spam' },
      { id: 6, name: 'Ayesha Khan', avatar: 23, text: 'Would love a Sajek Valley monsoon guide!', post: 'Above the Clouds in Sajek', status: 'Pending' },
    ],
    row: c => `<tr>
      <td><div class="d-flex align-items-center gap-2"><img src="https://i.pravatar.cc/100?img=${+c.avatar || 5}" class="avatar" alt=""><strong class="small">${esc(c.name)}</strong></div></td>
      <td class="small">${esc(c.text)}</td>
      <td class="small text-primary">${esc(c.post)}</td>
      <td>${badge[c.status] || esc(c.status)}</td>
      <td class="text-end text-nowrap">
        ${c.status !== 'Approved' ? `<button class="btn btn-sm btn-success action-btn" data-approve="${c.id}" title="Approve"><i class="bi bi-check-lg"></i></button>` : ''}
        ${c.status !== 'Spam' ? `<button class="btn btn-sm btn-warning action-btn" data-spam="${c.id}" title="Mark as spam"><i class="bi bi-shield-exclamation"></i></button>` : ''}
        <button class="btn btn-sm btn-light action-btn text-primary" data-edit="${c.id}" title="Edit"><i class="bi bi-pencil"></i></button>
        <button class="btn btn-sm btn-light action-btn text-danger" data-delete="${c.id}" title="Delete"><i class="bi bi-trash"></i></button>
      </td></tr>`
  });
  let tab = '';
  crud.extraFilter = c => !tab || c.status === tab;
  document.querySelectorAll('#tabs .nav-link').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('#tabs .nav-link').forEach(x => x.classList.toggle('active', x === b));
    tab = b.dataset.s; crud.render();
  }));
  document.getElementById('tbody').addEventListener('click', e => {
    const a = e.target.closest('[data-approve]'), s = e.target.closest('[data-spam]');
    if (a) { crud.find(a.dataset.approve).status = 'Approved'; crud.save(); crud.render(); toast('Comment approved'); }
    if (s) { crud.find(s.dataset.spam).status = 'Spam'; crud.save(); crud.render(); toast('Marked as spam', 'warning'); }
  });
</script>
</body>
</html>
