@extends('frontend.layouts.app')

@section('title','Wanderlust | Travel Blog')

@section('content')

<!-- Hero -->
<header class="hero">
  <div class="container text-center">
    <p class="text-uppercase fw-semibold mb-2" style="letter-spacing:4px;color:var(--accent)">Explore the world with us</p>
    <h1 class="fw-bold mb-4">Every Journey Begins<br>With a Single Step</h1>
    <p class="lead mb-5 mx-auto" style="max-width:640px">Stories, guides and tips from travellers who chased sunsets across 60+ countries. Find your next adventure.</p>
    <form class="search-box d-flex mx-auto shadow" onsubmit="event.preventDefault();location.href='{{ route('blog.index') }}'">
      <input type="text" class="form-control rounded-pill ps-4" placeholder="Where do you want to go?">
      <button class="btn btn-brand rounded-pill px-4"><i class="bi bi-search"></i></button>
    </form>
    <div class="mt-5"><a href="#featured" class="text-white fs-3"><i class="bi bi-chevron-double-down"></i></a></div>
  </div>
</header>

<!-- Features -->
<section class="section">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="feature-icon mb-3"><i class="bi bi-map"></i></div>
        <h4>Detailed Guides</h4>
        <p class="text-muted">Step-by-step itineraries, budgets and local secrets for every destination.</p>
      </div>
      <div class="col-md-4">
        <div class="feature-icon mb-3"><i class="bi bi-camera"></i></div>
        <h4>Stunning Photography</h4>
        <p class="text-muted">Breathtaking photos that capture the soul of each place we visit.</p>
      </div>
      <div class="col-md-4">
        <div class="feature-icon mb-3"><i class="bi bi-people"></i></div>
        <h4>Travel Community</h4>
        <p class="text-muted">Join thousands of travellers sharing tips, stories and inspiration.</p>
      </div>
    </div>
  </div>
</section>

<!-- Featured posts -->
<section class="section bg-light" id="featured">
  <div class="container">
    <div class="section-title text-center">
      <small>Latest Stories</small>
      <h2>Featured Travel Posts</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="card post-card">
          <div class="img-wrap"><img src="https://picsum.photos/seed/santorini/800/500" class="card-img-top" alt="Santorini"><span class="badge badge-cat">Europe</span></div>
          <div class="card-body p-4">
            <div class="post-meta mb-2"><i class="bi bi-calendar3"></i> Dec 18, 2026 &nbsp; <i class="bi bi-clock"></i> 6 min read</div>
            <h5 class="card-title"><a href="{{ route('blog.show') }}">Sunsets in Santorini: A Complete Island Guide</a></h5>
            <p class="card-text text-muted">White-washed villages, volcanic beaches and the best spots to watch the sun dip into the Aegean.</p>
            <a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card post-card">
          <div class="img-wrap"><img src="https://picsum.photos/seed/bali/800/500" class="card-img-top" alt="Bali"><span class="badge badge-cat">Asia</span></div>
          <div class="card-body p-4">
            <div class="post-meta mb-2"><i class="bi bi-calendar3"></i> Dec 12, 2026 &nbsp; <i class="bi bi-clock"></i> 8 min read</div>
            <h5 class="card-title"><a href="{{ route('blog.show') }}">10 Hidden Waterfalls in Bali You Must Visit</a></h5>
            <p class="card-text text-muted">Skip the crowds and discover jungle cascades known only to locals and lucky wanderers.</p>
            <a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card post-card">
          <div class="img-wrap"><img src="https://picsum.photos/seed/patagonia/800/500" class="card-img-top" alt="Patagonia"><span class="badge badge-cat">Adventure</span></div>
          <div class="card-body p-4">
            <div class="post-meta mb-2"><i class="bi bi-calendar3"></i> Dec 05, 2026 &nbsp; <i class="bi bi-clock"></i> 10 min read</div>
            <h5 class="card-title"><a href="{{ route('blog.show') }}">Trekking Patagonia: The W Trek on a Budget</a></h5>
            <p class="card-text text-muted">Glaciers, granite towers and wild winds — how we did the W Trek for under $600.</p>
            <a href="{{ route('blog.show') }}" class="fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center mt-5"><a href="{{ route('blog.index') }}" class="btn btn-brand rounded-pill px-5 py-2">View All Posts</a></div>
  </div>
</section>

<!-- Destinations -->
<section class="section">
  <div class="container">
    <div class="section-title text-center">
      <small>Top Picks</small>
      <h2>Popular Destinations</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3"><a href="{{ route('blog.index') }}" class="dest-card"><img src="https://picsum.photos/seed/paris/600/800" alt="Paris"><div class="overlay"><h4 class="mb-0">Paris</h4><small><i class="bi bi-geo-alt"></i> France · 24 posts</small></div></a></div>
      <div class="col-md-6 col-lg-3"><a href="{{ route('blog.index') }}" class="dest-card"><img src="https://picsum.photos/seed/kyoto/600/800" alt="Kyoto"><div class="overlay"><h4 class="mb-0">Kyoto</h4><small><i class="bi bi-geo-alt"></i> Japan · 18 posts</small></div></a></div>
      <div class="col-md-6 col-lg-3"><a href="{{ route('blog.index') }}" class="dest-card"><img src="https://picsum.photos/seed/maldives/600/800" alt="Maldives"><div class="overlay"><h4 class="mb-0">Maldives</h4><small><i class="bi bi-geo-alt"></i> Indian Ocean · 12 posts</small></div></a></div>
      <div class="col-md-6 col-lg-3"><a href="{{ route('blog.index') }}" class="dest-card"><img src="https://picsum.photos/seed/sajek/600/800" alt="Sajek Valley"><div class="overlay"><h4 class="mb-0">Sajek Valley</h4><small><i class="bi bi-geo-alt"></i> Bangladesh · 9 posts</small></div></a></div>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="section bg-light py-5">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-6 col-md-3"><div class="stat-number" data-count="62">0</div><p class="text-muted mb-0">Countries Visited</p></div>
      <div class="col-6 col-md-3"><div class="stat-number" data-count="480" data-suffix="+">0</div><p class="text-muted mb-0">Travel Stories</p></div>
      <div class="col-6 col-md-3"><div class="stat-number" data-count="35000" data-suffix="+">0</div><p class="text-muted mb-0">Monthly Readers</p></div>
      <div class="col-6 col-md-3"><div class="stat-number" data-count="12">0</div><p class="text-muted mb-0">Years on the Road</p></div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="section">
  <div class="container">
    <div class="section-title text-center">
      <small>Readers Say</small>
      <h2>What Our Travellers Say</h2>
    </div>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="row g-4">
            <div class="col-md-6"><div class="testimonial"><p class="fst-italic">"The Bali guide was a lifesaver. Every waterfall was exactly as described — and no crowds!"</p><div class="d-flex align-items-center gap-3"><img src="https://i.pravatar.cc/120?img=32" alt=""><div><h6 class="mb-0">Sarah Johnson</h6><small class="text-muted">Solo Traveller</small></div><div class="ms-auto text-warning"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div></div></div></div>
            <div class="col-md-6"><div class="testimonial"><p class="fst-italic">"Planned our whole honeymoon using Wanderlust. The budget breakdowns are incredibly useful."</p><div class="d-flex align-items-center gap-3"><img src="https://i.pravatar.cc/120?img=12" alt=""><div><h6 class="mb-0">Rahim Ahmed</h6><small class="text-muted">Couple Traveller</small></div><div class="ms-auto text-warning"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div></div></div></div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="row g-4">
            <div class="col-md-6"><div class="testimonial"><p class="fst-italic">"Beautiful photography and honest writing. My favourite travel blog by far."</p><div class="d-flex align-items-center gap-3"><img src="https://i.pravatar.cc/120?img=47" alt=""><div><h6 class="mb-0">Emily Chen</h6><small class="text-muted">Photographer</small></div><div class="ms-auto text-warning"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div></div></div></div>
            <div class="col-md-6"><div class="testimonial"><p class="fst-italic">"The Patagonia trek post convinced me to finally go. Best decision of my life."</p><div class="d-flex align-items-center gap-3"><img src="https://i.pravatar.cc/120?img=68" alt=""><div><h6 class="mb-0">Marco Rossi</h6><small class="text-muted">Backpacker</small></div><div class="ms-auto text-warning"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div></div></div></div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <button class="btn btn-outline-secondary rounded-circle me-2" data-bs-target="#testimonialCarousel" data-bs-slide="prev"><i class="bi bi-arrow-left"></i></button>
        <button class="btn btn-outline-secondary rounded-circle" data-bs-target="#testimonialCarousel" data-bs-slide="next"><i class="bi bi-arrow-right"></i></button>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter -->
<section class="pb-5">
  <div class="container">
    <div class="newsletter text-center">
      <h2 class="mb-3">Get Travel Inspiration in Your Inbox</h2>
      <p class="mb-4 opacity-75">Join 20,000+ subscribers. One email a week, no spam — ever.</p>
      <form class="row g-2 justify-content-center needs-validation" novalidate>
        <div class="col-md-5"><input type="email" class="form-control form-control-lg rounded-pill" placeholder="Your email address" required></div>
        <div class="col-auto"><button class="btn btn-accent btn-lg rounded-pill px-4">Subscribe</button></div>
        <div class="col-12"><div class="form-success d-none mt-2"><i class="bi bi-check-circle"></i> Thanks for subscribing!</div></div>
      </form>
    </div>
  </div>
</section>


@endsection


