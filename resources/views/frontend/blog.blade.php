@extends('frontend.layouts.app')

@section('title', 'Blog | Wanderlust')          {{-- blog --}}

@section('content')
@include('frontend.partials.header', ['title' => 'Travel Blog', 'image' => 'https://picsum.photos/seed/blogheader/1600/600'])
<section class="section">
  <div class="container">
    <div class="row g-5">
      <!-- Posts -->
      <div class="col-lg-8">
        <div class="d-flex flex-wrap gap-2 mb-4" id="filters">
          <button class="btn btn-brand rounded-pill btn-sm px-3" data-filter="all">All</button>
          <button class="btn btn-outline-secondary rounded-pill btn-sm px-3" data-filter="asia">Asia</button>
          <button class="btn btn-outline-secondary rounded-pill btn-sm px-3" data-filter="europe">Europe</button>
          <button class="btn btn-outline-secondary rounded-pill btn-sm px-3" data-filter="adventure">Adventure</button>
          <button class="btn btn-outline-secondary rounded-pill btn-sm px-3" data-filter="food">Food</button>
        </div>
        <div class="row g-4" id="postGrid">
          <div class="col-md-6" data-cat="europe"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/santorini/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Europe</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Imran &nbsp; <i class="bi bi-calendar3"></i> Dec 18, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">Sunsets in Santorini: A Complete Island Guide</a></h5><p class="text-muted">White-washed villages and volcanic beaches in the Aegean.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
          <div class="col-md-6" data-cat="asia"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/bali/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Asia</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Nadia &nbsp; <i class="bi bi-calendar3"></i> Dec 12, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">10 Hidden Waterfalls in Bali You Must Visit</a></h5><p class="text-muted">Jungle cascades known only to locals and lucky wanderers.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
          <div class="col-md-6" data-cat="adventure"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/patagonia/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Adventure</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Imran &nbsp; <i class="bi bi-calendar3"></i> Dec 05, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">Trekking Patagonia: The W Trek on a Budget</a></h5><p class="text-muted">Glaciers, granite towers and how we did it for under $600.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
          <div class="col-md-6" data-cat="food"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/streetfood/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Food</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Nadia &nbsp; <i class="bi bi-calendar3"></i> Nov 28, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">A Street Food Crawl Through Bangkok</a></h5><p class="text-muted">25 dishes, 3 nights, one very happy stomach.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
          <div class="col-md-6" data-cat="asia"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/kyoto/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Asia</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Imran &nbsp; <i class="bi bi-calendar3"></i> Nov 20, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">Kyoto in Autumn: Temples &amp; Maple Leaves</a></h5><p class="text-muted">The best week of the year to visit Japan's ancient capital.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
          <div class="col-md-6" data-cat="europe"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/swissalps/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Europe</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Rafi &nbsp; <i class="bi bi-calendar3"></i> Nov 11, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">Swiss Alps by Train: A Scenic Rail Itinerary</a></h5><p class="text-muted">Glacier Express, Bernina and the most beautiful seats in Europe.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
          <div class="col-md-6" data-cat="adventure"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/sajek/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Adventure</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Rafi &nbsp; <i class="bi bi-calendar3"></i> Nov 02, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">Above the Clouds in Sajek Valley</a></h5><p class="text-muted">Bangladesh's hill-top village where you wake up in the sky.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
          <div class="col-md-6" data-cat="food"><div class="card post-card"><div class="img-wrap"><img src="https://picsum.photos/seed/italianfood/800/500" class="card-img-top" alt=""><span class="badge badge-cat">Food</span></div><div class="card-body p-4"><div class="post-meta mb-2"><i class="bi bi-person"></i> Nadia &nbsp; <i class="bi bi-calendar3"></i> Oct 25, 2026</div><h5 class="card-title"><a href="{{ route('blog.show') }}">Eating Our Way Through Tuscany</a></h5><p class="text-muted">Pasta classes, wine cellars and hilltop trattorias.</p><a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a></div></div></div>
        </div>

        <nav class="mt-5">
          <ul class="pagination justify-content-center">
            <li class="page-item disabled"><a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a></li>
            <li class="page-item active"><a class="page-link bg-brand border-0" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a></li>
          </ul>
        </nav>
      </div>

      <!-- Sidebar -->
      <aside class="col-lg-4">
        <div class="widget">
          <h5>Search</h5>
          <div class="input-group"><input type="text" class="form-control" placeholder="Search posts..." id="searchInput"><button class="btn btn-brand"><i class="bi bi-search"></i></button></div>
        </div>
        <div class="widget text-center">
          <img src="https://i.pravatar.cc/200?img=15" class="rounded-circle mb-3" width="110" height="110" alt="">
          <h5 class="border-0 ps-0">Hi, I'm Imran!</h5>
          <p class="text-muted small">Full-time traveller, part-time photographer. Sharing my adventures from 62 countries.</p>
          <a href="{{ route('about') }}" class="btn btn-sm btn-outline-secondary rounded-pill">More About Me</a>
        </div>
        <div class="widget">
          <h5>Categories</h5>
          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between px-0">Asia <span class="badge bg-brand rounded-pill">42</span></li>
            <li class="list-group-item d-flex justify-content-between px-0">Europe <span class="badge bg-brand rounded-pill">35</span></li>
            <li class="list-group-item d-flex justify-content-between px-0">Adventure <span class="badge bg-brand rounded-pill">28</span></li>
            <li class="list-group-item d-flex justify-content-between px-0">Food &amp; Culture <span class="badge bg-brand rounded-pill">19</span></li>
            <li class="list-group-item d-flex justify-content-between px-0">Travel Tips <span class="badge bg-brand rounded-pill">24</span></li>
          </ul>
        </div>
        <div class="widget">
          <h5>Recent Posts</h5>
          <div class="recent-post d-flex gap-3 mb-3"><img src="https://picsum.photos/seed/maldives/200/200" alt=""><div><a href="{{ route('blog.show') }}" class="text-dark text-decoration-none fw-semibold small">Maldives on a Mid-Range Budget</a><div class="post-meta small">Dec 20, 2026</div></div></div>
          <div class="recent-post d-flex gap-3 mb-3"><img src="https://picsum.photos/seed/paris/200/200" alt=""><div><a href="{{ route('blog.show') }}" class="text-dark text-decoration-none fw-semibold small">48 Hours in Paris</a><div class="post-meta small">Dec 15, 2026</div></div></div>
          <div class="recent-post d-flex gap-3"><img src="https://picsum.photos/seed/iceland/200/200" alt=""><div><a href="{{ route('blog.show') }}" class="text-dark text-decoration-none fw-semibold small">Chasing Northern Lights in Iceland</a><div class="post-meta small">Dec 09, 2026</div></div></div>
        </div>
        <div class="widget">
          <h5>Tags</h5>
          <a href="#" class="tag">Beach</a><a href="#" class="tag">Mountains</a><a href="#" class="tag">Budget</a><a href="#" class="tag">Solo</a><a href="#" class="tag">Backpacking</a><a href="#" class="tag">Luxury</a><a href="#" class="tag">Photography</a><a href="#" class="tag">Road Trip</a>
        </div>
      </aside>
    </div>
  </div>
</section>


@endsection

@push('scripts')
<script>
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
</script>
@endpush
