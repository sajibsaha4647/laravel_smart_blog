<header class="page-header" style="--bg:url('{{ $image ?? 'https://picsum.photos/seed/aboutheader/1600/600' }}')">
  <div class="container">
    <h1 class="display-4 fw-bold">{{ $title }}</h1>
    <nav><ol class="breadcrumb justify-content-center mb-0"><li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item active text-white">{{ $title }}</li></ol></nav>
  </div>
</header>
