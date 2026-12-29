

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-transparent py-3">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-globe-americas"></i> Wander<span>lust</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.index') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.show') ? 'active' : '' }}" href="{{ route('blog.show') }}">Stories</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-accent rounded-pill px-4" href="{{ route('blog.index') }}">Explore</a></li>
      </ul>
    </div>
  </div>
</nav>
