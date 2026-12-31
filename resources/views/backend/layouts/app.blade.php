<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') | Wanderlust Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('backend/css/admin.css')  }}" rel="stylesheet">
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


@yield('content')

@auth
  <form id="logoutForm" method="POST" action="{{ route('admin.logout') }}" class="d-none">
    @csrf
  </form>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="{{ asset('backend/js/admin.js') }}"></script>

@stack('script')

</body>
</html>
