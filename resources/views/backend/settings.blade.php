<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings | Wanderlust Admin</title>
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
      <h3>Settings</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item active">Settings</li></ol></nav>
    </div>

    <div class="row g-4">
      <div class="col-lg-3">
        <div class="card">
          <div class="card-body text-center">
            <img src="https://i.pravatar.cc/200?img=15" class="rounded-circle mb-3" width="100" height="100" alt="">
            <h6 class="mb-0">Imran Hossain</h6><small class="text-muted">Administrator</small>
            <div class="mt-3 text-start small"><div class="d-flex justify-content-between mb-1"><span>Profile</span><strong>85%</strong></div><div class="progress" style="height:6px"><div class="progress-bar bg-primary" style="width:85%"></div></div></div>
          </div>
          <div class="list-group list-group-flush nav" role="tablist">
            <button class="list-group-item list-group-item-action active" data-bs-toggle="list" data-bs-target="#general"><i class="bi bi-sliders me-2"></i>General</button>
            <button class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#profile"><i class="bi bi-person me-2"></i>Profile</button>
            <button class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#security"><i class="bi bi-shield-lock me-2"></i>Security</button>
            <button class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#notify"><i class="bi bi-bell me-2"></i>Notifications</button>
          </div>
        </div>
      </div>

      <div class="col-lg-9">
        <div class="tab-content">
          <div class="tab-pane fade show active" id="general">
            <form class="card settings-form" novalidate>
              <div class="card-header">General Settings</div>
              <div class="card-body row g-3">
                <div class="col-md-6"><label class="form-label">Site Title</label><input class="form-control" value="Wanderlust" required></div>
                <div class="col-md-6"><label class="form-label">Tagline</label><input class="form-control" value="Every journey begins with a single step"></div>
                <div class="col-md-6"><label class="form-label">Admin Email</label><input type="email" class="form-control" value="admin@wanderlust.com" required></div>
                <div class="col-md-6"><label class="form-label">Timezone</label><select class="form-select"><option>Asia/Dhaka (GMT+6)</option><option>UTC</option><option>Europe/London</option></select></div>
                <div class="col-md-6"><label class="form-label">Posts per page</label><input type="number" class="form-control" value="9" min="1"></div>
                <div class="col-md-6"><label class="form-label">Default category</label><select class="form-select"><option>Asia</option><option>Europe</option><option>Adventure</option></select></div>
                <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="m1"><label class="form-check-label" for="m1">Maintenance mode</label></div></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button class="btn btn-primary px-4" data-loading-text="Saving...">Save Changes</button></div>
            </form>
          </div>
          <div class="tab-pane fade" id="profile">
            <form class="card settings-form" novalidate>
              <div class="card-header">Profile</div>
              <div class="card-body row g-3">
                <div class="col-md-6"><label class="form-label">Full Name</label><input class="form-control" value="Imran Hossain" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="imran@wanderlust.com" required></div>
                <div class="col-12"><label class="form-label">Bio</label><textarea class="form-control" rows="3">Full-time traveller, part-time photographer.</textarea></div>
                <div class="col-md-6"><label class="form-label">Instagram</label><div class="input-group"><span class="input-group-text"><i class="bi bi-instagram"></i></span><input class="form-control" value="@wanderlust"></div></div>
                <div class="col-md-6"><label class="form-label">Website</label><div class="input-group"><span class="input-group-text"><i class="bi bi-link-45deg"></i></span><input class="form-control" value="wanderlust.com"></div></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button class="btn btn-primary px-4" data-loading-text="Saving...">Update Profile</button></div>
            </form>
          </div>
          <div class="tab-pane fade" id="security">
            <form class="card settings-form" novalidate id="pwForm">
              <div class="card-header">Change Password</div>
              <div class="card-body row g-3">
                <div class="col-12"><label class="form-label">Current Password</label><input type="password" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">New Password</label><input type="password" class="form-control" id="newPw" minlength="8" required>
                  <div class="progress mt-2" style="height:6px"><div class="progress-bar" id="pwBar" style="width:0%"></div></div><small class="text-muted" id="pwText">Password strength</small></div>
                <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" class="form-control" id="confirmPw" required><div class="invalid-feedback">Passwords must match.</div></div>
                <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="tfa" checked><label class="form-check-label" for="tfa">Two-factor authentication</label></div></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button class="btn btn-primary px-4" data-loading-text="Updating...">Update Password</button></div>
            </form>
          </div>
          <div class="tab-pane fade" id="notify">
            <form class="card settings-form" novalidate>
              <div class="card-header">Notifications</div>
              <div class="card-body">
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="n1" checked><label class="form-check-label" for="n1">Email me when a new comment is posted</label></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="n2" checked><label class="form-check-label" for="n2">Email me when a user registers</label></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="n3"><label class="form-check-label" for="n3">Weekly analytics report</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="n4" checked><label class="form-check-label" for="n4">Security alerts</label></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button class="btn btn-primary px-4" data-loading-text="Saving...">Save Preferences</button></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  const newPw = document.getElementById('newPw'), confirmPw = document.getElementById('confirmPw');
  newPw.addEventListener('input', () => {
    const v = newPw.value; let s = 0;
    if (v.length >= 8) s++; if (/[A-Z]/.test(v)) s++; if (/[0-9]/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
    const map = [['0%', 'bg-danger', 'Too short'], ['25%', 'bg-danger', 'Weak'], ['50%', 'bg-warning', 'Fair'], ['75%', 'bg-info', 'Good'], ['100%', 'bg-success', 'Strong']][s];
    const bar = document.getElementById('pwBar'); bar.style.width = map[0]; bar.className = 'progress-bar ' + map[1];
    document.getElementById('pwText').textContent = map[2];
  });
  document.querySelectorAll('.settings-form').forEach(f => f.addEventListener('submit', e => {
    e.preventDefault();
    if (f.id === 'pwForm') confirmPw.setCustomValidity(confirmPw.value === newPw.value ? '' : 'mismatch');
    if (!f.checkValidity()) { f.classList.add('was-validated'); return; }
    const btn = f.querySelector('button[data-loading-text]');
    btnLoading(btn, true);
    setTimeout(() => { btnLoading(btn, false); f.classList.remove('was-validated'); toast('Settings saved'); }, 900);
  }));
</script>
</body>
</html>
