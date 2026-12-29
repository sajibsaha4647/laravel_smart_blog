<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>@yield('title', 'Wonderful Places | Travel Blog')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="{{ asset( 'frontend/css/style.css')  }}}}" rel="stylesheet">
</head>
<body>

@include('frontend.partials.navbar')

@yield('content')

@include('frontend.partials.footer')

<button id="backToTop" class="btn btn-accent"><i class="bi bi-arrow-up"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="{{ asset('frontend/js/main.js') }}"></script>
{{-- <script>
  // Category filter + live search
  const items = document.querySelectorAll('#postGrid [data-cat]');
  document.querySelectorAll('#filters button').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('#filters button').forEach(b => { b.classList.remove('btn-brand'); b.classList.add('btn-outline-secondary'); });
    btn.classList.add('btn-brand'); btn.classList.remove('btn-outline-secondary');
    const f = btn.dataset.filter;
    items.forEach(i => i.classList.toggle('d-none', f !== 'all' && i.dataset.cat !== f));
  }));
  document.getElementById('searchInput').addEventListener('input', e => {
    const q = e.target.value.toLowerCase();
    items.forEach(i => i.classList.toggle('d-none', !i.textContent.toLowerCase().includes(q)));
  });
</script> --}}

@stack('scripts')
</body>
</html>
