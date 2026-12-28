<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UI Elements | Wanderlust Admin</title>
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
      <h3>UI Elements</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item active">UI Elements</li></ol></nav>
    </div>

    <div class="row g-4">
      <!-- Buttons -->
      <div class="col-xl-6">
        <div class="card h-100">
          <div class="card-header">Buttons</div>
          <div class="card-body">
            <h6 class="small text-muted text-uppercase">Solid</h6>
            <div class="d-flex flex-wrap gap-2 mb-4">
              <button class="btn btn-primary">Primary</button><button class="btn btn-secondary">Secondary</button><button class="btn btn-success">Success</button><button class="btn btn-danger">Danger</button><button class="btn btn-warning">Warning</button><button class="btn btn-info">Info</button><button class="btn btn-dark">Dark</button>
            </div>
            <h6 class="small text-muted text-uppercase">Outline &amp; pill</h6>
            <div class="d-flex flex-wrap gap-2 mb-4">
              <button class="btn btn-outline-primary rounded-pill">Primary</button><button class="btn btn-outline-success rounded-pill">Success</button><button class="btn btn-outline-danger rounded-pill">Danger</button><button class="btn btn-outline-dark rounded-pill">Dark</button>
            </div>
            <h6 class="small text-muted text-uppercase">With icons</h6>
            <div class="d-flex flex-wrap gap-2 mb-4">
              <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create</button>
              <button class="btn btn-success"><i class="bi bi-check2 me-1"></i>Save</button>
              <button class="btn btn-info text-white"><i class="bi bi-pencil me-1"></i>Edit</button>
              <button class="btn btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
              <button class="btn btn-light"><i class="bi bi-download me-1"></i>Export</button>
            </div>
            <h6 class="small text-muted text-uppercase">Sizes &amp; icon buttons</h6>
            <div class="d-flex flex-wrap gap-2 align-items-center mb-4">
              <button class="btn btn-primary btn-lg">Large</button><button class="btn btn-primary">Default</button><button class="btn btn-primary btn-sm">Small</button>
              <button class="btn btn-light action-btn text-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-light action-btn text-success"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-light action-btn text-danger"><i class="bi bi-trash"></i></button>
            </div>
            <h6 class="small text-muted text-uppercase">Loading state (click)</h6>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-primary demo-load" data-loading-text="Processing...">Process Payment</button>
              <button class="btn btn-success demo-load" data-loading-text="Uploading..."><i class="bi bi-cloud-upload me-1"></i>Upload</button>
              <button class="btn btn-outline-danger demo-load" data-loading-text="Deleting...">Delete All</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Progress bars -->
      <div class="col-xl-6">
        <div class="card h-100">
          <div class="card-header">Progress Bars</div>
          <div class="card-body">
            <div class="mb-3"><div class="progress"><div class="progress-bar" style="width:25%">25%</div></div></div>
            <div class="mb-3"><div class="progress"><div class="progress-bar bg-success" style="width:50%">50%</div></div></div>
            <div class="mb-3"><div class="progress"><div class="progress-bar bg-warning text-dark" style="width:75%">75%</div></div></div>
            <div class="mb-3"><div class="progress"><div class="progress-bar bg-danger" style="width:100%">100%</div></div></div>
            <h6 class="small text-muted text-uppercase mt-4">Striped &amp; animated</h6>
            <div class="mb-3"><div class="progress" style="height:12px"><div class="progress-bar progress-bar-striped bg-info" style="width:60%"></div></div></div>
            <div class="mb-3"><div class="progress" style="height:12px"><div class="progress-bar progress-bar-striped progress-bar-animated" style="width:80%"></div></div></div>
            <h6 class="small text-muted text-uppercase mt-4">Stacked</h6>
            <div class="progress-stacked mb-4" style="height:12px">
              <div class="progress" style="width:40%"><div class="progress-bar bg-primary"></div></div>
              <div class="progress" style="width:25%"><div class="progress-bar bg-success"></div></div>
              <div class="progress" style="width:15%"><div class="progress-bar bg-warning"></div></div>
            </div>
            <h6 class="small text-muted text-uppercase">Process simulator</h6>
            <div class="d-flex justify-content-between small mb-1"><span id="procLabel">Ready</span><strong id="procPct">0%</strong></div>
            <div class="progress mb-3" style="height:14px"><div class="progress-bar progress-bar-striped progress-bar-animated" id="procBar" style="width:0%"></div></div>
            <div class="d-flex gap-2">
              <button class="btn btn-primary btn-sm" id="procStart"><i class="bi bi-play-fill"></i> Start</button>
              <button class="btn btn-warning btn-sm" id="procPause" disabled><i class="bi bi-pause-fill"></i> Pause</button>
              <button class="btn btn-light btn-sm" id="procReset"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Alerts & badges -->
      <div class="col-xl-6">
        <div class="card h-100">
          <div class="card-header">Alerts &amp; Badges</div>
          <div class="card-body">
            <div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i>Post published successfully.</div>
            <div class="alert alert-warning d-flex align-items-center gap-2"><i class="bi bi-exclamation-triangle-fill"></i>Your storage is almost full.</div>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2"><i class="bi bi-x-circle-fill"></i>Failed to upload image.<button class="btn-close" data-bs-dismiss="alert"></button></div>
            <div class="d-flex flex-wrap gap-2 mt-3">
              <span class="badge bg-primary">Primary</span><span class="badge bg-success">Success</span><span class="badge bg-danger">Danger</span><span class="badge bg-warning text-dark">Warning</span>
              <span class="badge rounded-pill bg-primary-subtle text-primary">Soft pill</span><span class="badge rounded-pill bg-success-subtle text-success">Published</span>
            </div>
            <h6 class="small text-muted text-uppercase mt-4">Toasts</h6>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-sm btn-success" onclick="toast('Saved successfully')">Success toast</button>
              <button class="btn btn-sm btn-danger" onclick="toast('Something went wrong','danger')">Error toast</button>
              <button class="btn btn-sm btn-warning" onclick="toast('Check your input','warning')">Warning toast</button>
              <button class="btn btn-sm btn-info text-white" onclick="toast('New comment received','info')">Info toast</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Form controls -->
      <div class="col-xl-6">
        <div class="card h-100">
          <div class="card-header">Form Controls</div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6"><div class="form-floating"><input class="form-control" id="fl1" placeholder="x"><label for="fl1">Floating label</label></div></div>
              <div class="col-md-6"><div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span><input class="form-control" placeholder="Email"></div></div>
              <div class="col-md-6"><select class="form-select"><option>Select option</option><option>One</option></select></div>
              <div class="col-md-6"><input type="date" class="form-control"></div>
              <div class="col-12"><label class="form-label">Range</label><input type="range" class="form-range"></div>
              <div class="col-12 d-flex flex-wrap gap-4">
                <div class="form-check"><input class="form-check-input" type="checkbox" id="c1" checked><label class="form-check-label" for="c1">Checkbox</label></div>
                <div class="form-check"><input class="form-check-input" type="radio" name="r" id="rr1" checked><label class="form-check-label" for="rr1">Radio</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="s1" checked><label class="form-check-label" for="s1">Switch</label></div>
              </div>
              <div class="col-12"><div class="btn-group w-100"><input type="radio" class="btn-check" name="bg" id="b1" checked><label class="btn btn-outline-primary" for="b1">Day</label><input type="radio" class="btn-check" name="bg" id="b2"><label class="btn btn-outline-primary" for="b2">Week</label><input type="radio" class="btn-check" name="bg" id="b3"><label class="btn btn-outline-primary" for="b3">Month</label></div></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Spinners + modal trigger -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">Spinners, Modals &amp; Tooltips</div>
          <div class="card-body d-flex flex-wrap align-items-center gap-4">
            <div class="spinner-border text-primary"></div>
            <div class="spinner-border text-success"></div>
            <div class="spinner-grow text-warning"></div>
            <div class="spinner-grow text-danger"></div>
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#demoModal">Open Modal</button>
            <button class="btn btn-outline-danger" onclick="confirmDelete('This is a demo – nothing will be deleted.', () => toast('Confirmed!', 'danger'))">Delete Confirm</button>
            <button class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="I'm a tooltip!">Hover me</button>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<div class="modal fade" id="demoModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4">
  <div class="modal-header"><h5 class="modal-title">Demo Modal</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">Use modals for quick add/edit forms, confirmations and previews.</div>
  <div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Close</button><button class="btn btn-primary" data-bs-dismiss="modal">OK</button></div>
</div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  document.querySelectorAll('.demo-load').forEach(b => b.addEventListener('click', () => {
    btnLoading(b, true);
    setTimeout(() => { btnLoading(b, false); toast('Done!'); }, 1800);
  }));

  // Process simulator
  let pct = 0, timer = null;
  const bar = document.getElementById('procBar'), lbl = document.getElementById('procLabel'), out = document.getElementById('procPct');
  const start = document.getElementById('procStart'), pause = document.getElementById('procPause');
  function draw() { bar.style.width = pct + '%'; out.textContent = Math.round(pct) + '%'; bar.classList.toggle('bg-success', pct >= 100); }
  start.addEventListener('click', () => {
    if (pct >= 100) pct = 0;
    start.disabled = true; pause.disabled = false; lbl.textContent = 'Processing...';
    timer = setInterval(() => {
      pct = Math.min(100, pct + Math.random() * 6); draw();
      if (pct >= 100) { clearInterval(timer); lbl.textContent = 'Completed'; start.disabled = false; pause.disabled = true; toast('Process completed'); }
    }, 150);
  });
  pause.addEventListener('click', () => { clearInterval(timer); lbl.textContent = 'Paused'; start.disabled = false; pause.disabled = true; });
  document.getElementById('procReset').addEventListener('click', () => { clearInterval(timer); pct = 0; draw(); lbl.textContent = 'Ready'; start.disabled = false; pause.disabled = true; });
</script>
</body>
</html>
