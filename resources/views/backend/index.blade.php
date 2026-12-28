<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Wanderlust Admin</title>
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
        <h3>Welcome back, Imran 👋</h3>
        <p class="text-muted mb-0">Here's what's happening with your travel blog today.</p>
      </div>
      <div class="d-flex gap-2">
        <select class="form-select form-select-sm" style="width:auto"><option>Last 12 months</option><option>Last 30 days</option><option>Last 7 days</option></select>
        <a href="post-create.html" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>New Post</a>
      </div>
    </div>

    <!-- Stat cards -->
    <div class="row g-4 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card grad-1"><div class="card-body d-flex justify-content-between">
          <div><p class="mb-1 opacity-75">Total Posts</p><div class="value">486</div><small class="opacity-75"><i class="bi bi-arrow-up"></i> 12% this month</small></div>
          <div class="stat-icon"><i class="bi bi-file-earmark-text"></i></div>
        </div></div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card grad-2"><div class="card-body d-flex justify-content-between">
          <div><p class="mb-1 opacity-75">Page Views</p><div class="value">1.28M</div><small class="opacity-75"><i class="bi bi-arrow-up"></i> 8.4% this month</small></div>
          <div class="stat-icon"><i class="bi bi-eye"></i></div>
        </div></div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card grad-3"><div class="card-body d-flex justify-content-between">
          <div><p class="mb-1 opacity-75">Subscribers</p><div class="value">20,412</div><small class="opacity-75"><i class="bi bi-arrow-up"></i> 3.1% this month</small></div>
          <div class="stat-icon"><i class="bi bi-people"></i></div>
        </div></div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card grad-4"><div class="card-body d-flex justify-content-between">
          <div><p class="mb-1 opacity-75">Comments</p><div class="value">3,906</div><small class="opacity-75"><i class="bi bi-arrow-down"></i> 1.2% this month</small></div>
          <div class="stat-icon"><i class="bi bi-chat-dots"></i></div>
        </div></div>
      </div>
    </div>

    <!-- Charts row 1 -->
    <div class="row g-4 mb-4">
      <div class="col-xl-8">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between align-items-center">
            <span>Monthly Page Views · 2026</span>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-outline-secondary active" data-view="chart">Chart</button>
              <button class="btn btn-outline-secondary" data-view="table">Table</button>
            </div>
          </div>
          <div class="card-body">
            <div class="chart-box" id="viewsChartBox"><canvas id="viewsChart" aria-label="Monthly page views line chart" role="img"></canvas></div>
            <div class="table-responsive d-none" id="viewsTableBox" style="max-height:300px">
              <table class="table table-sm mb-0"><thead><tr><th>Month</th><th class="text-end">Page views</th></tr></thead><tbody id="viewsTable"></tbody></table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-4">
        <div class="card h-100">
          <div class="card-header">Traffic Sources</div>
          <div class="card-body">
            <div class="chart-box sm"><canvas id="trafficChart" aria-label="Traffic sources doughnut chart" role="img"></canvas></div>
            <ul class="list-unstyled mt-3 mb-0 small" id="trafficLegend"></ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts row 2 -->
    <div class="row g-4 mb-4">
      <div class="col-xl-5">
        <div class="card h-100">
          <div class="card-header">Posts by Category</div>
          <div class="card-body"><div class="chart-box"><canvas id="categoryChart" aria-label="Posts by category bar chart" role="img"></canvas></div></div>
        </div>
      </div>
      <div class="col-xl-4">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between"><span>Monthly Goals</span><span class="badge bg-primary-subtle text-primary">December</span></div>
          <div class="card-body">
            <div class="mb-4"><div class="d-flex justify-content-between small mb-1"><span>Posts published</span><strong>18 / 20</strong></div><div class="progress" style="height:8px"><div class="progress-bar bg-primary" style="width:90%"></div></div></div>
            <div class="mb-4"><div class="d-flex justify-content-between small mb-1"><span>New subscribers</span><strong>620 / 1,000</strong></div><div class="progress" style="height:8px"><div class="progress-bar bg-info" style="width:62%"></div></div></div>
            <div class="mb-4"><div class="d-flex justify-content-between small mb-1"><span>Page views</span><strong>98K / 120K</strong></div><div class="progress" style="height:8px"><div class="progress-bar bg-success" style="width:82%"></div></div></div>
            <div class="mb-4"><div class="d-flex justify-content-between small mb-1"><span>Comments replied</span><strong>45%</strong></div><div class="progress" style="height:8px"><div class="progress-bar bg-warning progress-bar-striped progress-bar-animated" style="width:45%"></div></div></div>
            <div><div class="d-flex justify-content-between small mb-1"><span>SEO score</span><strong>76 / 100</strong></div><div class="progress" style="height:8px"><div class="progress-bar bg-danger" style="width:76%"></div></div></div>
          </div>
        </div>
      </div>
      <div class="col-xl-3">
        <div class="card h-100">
          <div class="card-header">Recent Activity</div>
          <div class="card-body">
            <div class="activity small">
              <div class="item"><strong>Imran</strong> published "Sunsets in Santorini"<div class="text-muted">10 min ago</div></div>
              <div class="item" style="--c:#0aac23"><strong>Emily</strong> joined as Author<div class="text-muted">1 hour ago</div></div>
              <div class="item" style="--c:#f2a600"><strong>Sarah</strong> commented on "Bali Waterfalls"<div class="text-muted">3 hours ago</div></div>
              <div class="item" style="--c:#dc3c3d"><strong>Spam</strong> comment blocked<div class="text-muted">5 hours ago</div></div>
              <div class="item mb-0" style="--c:#0ea5e9"><strong>Nadia</strong> updated "Tuscany Food"<div class="text-muted">Yesterday</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent posts + top authors -->
    <div class="row g-4">
      <div class="col-xl-8">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center"><span>Recent Posts</span><a href="posts.html" class="btn btn-sm btn-light">View All</a></div>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>Post</th><th>Category</th><th>Views</th><th>Status</th><th class="text-end">Action</th></tr></thead>
              <tbody>
                <tr><td><div class="d-flex align-items-center gap-3"><img src="https://picsum.photos/seed/santorini/120/90" class="thumb" alt=""><div><div class="fw-semibold">Sunsets in Santorini</div><small class="text-muted">Dec 18, 2026</small></div></div></td><td>Europe</td><td>12,480</td><td><span class="badge bg-success-subtle text-success">Published</span></td><td class="text-end"><a href="posts.html" class="btn btn-sm btn-light action-btn"><i class="bi bi-pencil"></i></a></td></tr>
                <tr><td><div class="d-flex align-items-center gap-3"><img src="https://picsum.photos/seed/bali/120/90" class="thumb" alt=""><div><div class="fw-semibold">10 Hidden Waterfalls in Bali</div><small class="text-muted">Dec 12, 2026</small></div></div></td><td>Asia</td><td>18,902</td><td><span class="badge bg-success-subtle text-success">Published</span></td><td class="text-end"><a href="posts.html" class="btn btn-sm btn-light action-btn"><i class="bi bi-pencil"></i></a></td></tr>
                <tr><td><div class="d-flex align-items-center gap-3"><img src="https://picsum.photos/seed/maldives/120/90" class="thumb" alt=""><div><div class="fw-semibold">Maldives on a Budget</div><small class="text-muted">Dec 20, 2026</small></div></div></td><td>Asia</td><td>—</td><td><span class="badge bg-warning-subtle text-warning-emphasis">Draft</span></td><td class="text-end"><a href="posts.html" class="btn btn-sm btn-light action-btn"><i class="bi bi-pencil"></i></a></td></tr>
                <tr><td><div class="d-flex align-items-center gap-3"><img src="https://picsum.photos/seed/patagonia/120/90" class="thumb" alt=""><div><div class="fw-semibold">Trekking Patagonia</div><small class="text-muted">Dec 05, 2026</small></div></div></td><td>Adventure</td><td>9,311</td><td><span class="badge bg-success-subtle text-success">Published</span></td><td class="text-end"><a href="posts.html" class="btn btn-sm btn-light action-btn"><i class="bi bi-pencil"></i></a></td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-xl-4">
        <div class="card h-100">
          <div class="card-header">Top Authors</div>
          <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-4"><img src="https://i.pravatar.cc/100?img=15" class="avatar" alt=""><div class="flex-grow-1"><div class="fw-semibold">Imran Hossain</div><div class="progress mt-1" style="height:6px"><div class="progress-bar bg-primary" style="width:85%"></div></div></div><small class="text-muted">142 posts</small></div>
            <div class="d-flex align-items-center gap-3 mb-4"><img src="https://i.pravatar.cc/100?img=45" class="avatar" alt=""><div class="flex-grow-1"><div class="fw-semibold">Nadia Rahman</div><div class="progress mt-1" style="height:6px"><div class="progress-bar bg-info" style="width:64%"></div></div></div><small class="text-muted">98 posts</small></div>
            <div class="d-flex align-items-center gap-3 mb-4"><img src="https://i.pravatar.cc/100?img=53" class="avatar" alt=""><div class="flex-grow-1"><div class="fw-semibold">Rafi Karim</div><div class="progress mt-1" style="height:6px"><div class="progress-bar bg-success" style="width:48%"></div></div></div><small class="text-muted">71 posts</small></div>
            <div class="d-flex align-items-center gap-3"><img src="https://i.pravatar.cc/100?img=47" class="avatar" alt=""><div class="flex-grow-1"><div class="fw-semibold">Emily Chen</div><div class="progress mt-1" style="height:6px"><div class="progress-bar bg-warning" style="width:22%"></div></div></div><small class="text-muted">33 posts</small></div>
          </div>
        </div>
      </div>
    </div>

    <footer class="text-center text-muted small mt-5">&copy; 2026 Wanderlust Admin · Built with Bootstrap 5</footer>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="js/admin.js"></script>
<script>
  // Palette (validated categorical slots 1–3) + chart chrome
  const C = { s1: '#257de0', s2: '#f47230', s3: '#00b894', grid: '#e7e7e7', axis: '#c2c2c2', ink: '#191919', ink2: '#666666' };
  Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
  Chart.defaults.color = C.ink2;
  const tooltip = { backgroundColor: '#fff', titleColor: C.ink, bodyColor: C.ink, borderColor: 'rgba(11,11,11,.1)', borderWidth: 1, padding: 10, boxPadding: 4, cornerRadius: 8 };

  // 1) Monthly page views – single series line (no legend)
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  const views = [62000, 68500, 81200, 90300, 104800, 121500, 138900, 132400, 112700, 101900, 94300, 98100];
  new Chart(document.getElementById('viewsChart'), {
    type: 'line',
    data: { labels: months, datasets: [{
      label: 'Page views', data: views, borderColor: C.s1, borderWidth: 2, tension: .35, fill: true,
      backgroundColor: ctx => { const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300); g.addColorStop(0, 'rgba(37,125,224,.22)'); g.addColorStop(1, 'rgba(37,125,224,0)'); return g; },
      pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: C.s1, pointHoverBorderColor: '#fff', pointHoverBorderWidth: 2
    }]},
    options: {
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: { legend: { display: false }, tooltip: { ...tooltip, callbacks: { label: c => ' ' + c.parsed.y.toLocaleString() + ' views' } } },
      scales: {
        x: { grid: { display: false }, border: { color: C.axis } },
        y: { beginAtZero: true, grid: { color: C.grid }, border: { display: false }, ticks: { callback: v => (v / 1000) + 'K' } }
      }
    }
  });
  document.getElementById('viewsTable').innerHTML = months.map((m, i) => `<tr><td>${m}</td><td class="text-end">${views[i].toLocaleString()}</td></tr>`).join('');
  document.querySelectorAll('[data-view]').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('[data-view]').forEach(x => x.classList.toggle('active', x === b));
    document.getElementById('viewsChartBox').classList.toggle('d-none', b.dataset.view !== 'chart');
    document.getElementById('viewsTableBox').classList.toggle('d-none', b.dataset.view !== 'table');
  }));

  // 2) Traffic sources – 3 slices, with labelled legend (name + %)
  const sources = [['Organic search', 58, C.s1], ['Social media', 27, C.s2], ['Direct', 15, C.s3]];
  new Chart(document.getElementById('trafficChart'), {
    type: 'doughnut',
    data: { labels: sources.map(s => s[0]), datasets: [{ data: sources.map(s => s[1]), backgroundColor: sources.map(s => s[2]), borderColor: '#fff', borderWidth: 2, hoverOffset: 6 }] },
    options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false }, tooltip: { ...tooltip, callbacks: { label: c => ` ${c.label}: ${c.parsed}%` } } } }
  });
  document.getElementById('trafficLegend').innerHTML = sources.map(s =>
    `<li class="d-flex align-items-center justify-content-between py-1"><span><span class="d-inline-block rounded-circle me-2" style="width:10px;height:10px;background:${s[2]}"></span>${s[0]}</span><strong>${s[1]}%</strong></li>`).join('');

  // 3) Posts by category – single series bar
  new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: { labels: ['Asia', 'Europe', 'Adventure', 'Travel Tips', 'Food'], datasets: [{ label: 'Posts', data: [142, 118, 96, 74, 56], backgroundColor: C.s1, hoverBackgroundColor: '#1b64be', borderRadius: 4, borderSkipped: 'start', barPercentage: .6 }] },
    options: {
      maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { ...tooltip, callbacks: { label: c => ' ' + c.parsed.y + ' posts' } } },
      scales: { x: { grid: { display: false }, border: { color: C.axis } }, y: { beginAtZero: true, grid: { color: C.grid }, border: { display: false } } }
    }
  });
</script>
</body>
</html>
