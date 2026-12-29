@extends('frontend.layouts.app')

@section('title', 'About Us | Wanderlust')      {{-- about --}}

@section('content')

@include('frontend.partials.header', ['title' => 'About Us', 'image' => 'https://picsum.photos/seed/aboutheader/1600/600'])

<!-- Story -->
<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 position-relative">
        <img src="https://picsum.photos/seed/travelstory/800/900" class="img-fluid rounded-4 shadow" alt="">
        <div class="position-absolute bottom-0 end-0 bg-white rounded-4 shadow p-4 m-3 text-center d-none d-md-block">
          <div class="stat-number">12+</div><small class="text-muted">Years of Travel</small>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="section-title mb-4"><small>Our Story</small><h2>From One Backpack to a Global Community</h2></div>
        <p class="text-muted">Wanderlust started in 2014 with a one-way ticket to Bangkok and a cheap laptop. What began as a diary for family back home grew into one of the most-read independent travel blogs, with readers in over 140 countries.</p>
        <p class="text-muted">We believe travel should be honest, sustainable and accessible to everyone. Every guide we publish is based on first-hand experience — no copy-paste, no sponsored fluff.</p>
        <div class="row g-3 mt-3">
          <div class="col-sm-6"><div class="d-flex gap-3"><i class="bi bi-check-circle-fill text-brand fs-4"></i><div><h6 class="mb-0">Honest Reviews</h6><small class="text-muted">We pay our own way</small></div></div></div>
          <div class="col-sm-6"><div class="d-flex gap-3"><i class="bi bi-check-circle-fill text-brand fs-4"></i><div><h6 class="mb-0">Eco-Friendly</h6><small class="text-muted">Responsible travel first</small></div></div></div>
          <div class="col-sm-6"><div class="d-flex gap-3"><i class="bi bi-check-circle-fill text-brand fs-4"></i><div><h6 class="mb-0">Local Insights</h6><small class="text-muted">Tips from real locals</small></div></div></div>
          <div class="col-sm-6"><div class="d-flex gap-3"><i class="bi bi-check-circle-fill text-brand fs-4"></i><div><h6 class="mb-0">Budget Friendly</h6><small class="text-muted">Travel more, spend less</small></div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Mission / Vision tabs -->
<section class="section bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <ul class="nav nav-pills justify-content-center mb-4 gap-2" role="tablist">
          <li class="nav-item"><button class="nav-link active rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#mission">Our Mission</button></li>
          <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#vision">Our Vision</button></li>
          <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#values">Our Values</button></li>
        </ul>
        <div class="tab-content bg-white rounded-4 shadow-sm p-5 text-center">
          <div class="tab-pane fade show active" id="mission"><i class="bi bi-compass fs-1 text-brand"></i><h4 class="mt-3">Inspire Meaningful Journeys</h4><p class="text-muted mb-0">To help people travel deeper — connecting with cultures, communities and nature rather than just ticking off sights.</p></div>
          <div class="tab-pane fade" id="vision"><i class="bi bi-eye fs-1 text-brand"></i><h4 class="mt-3">A World Without Borders</h4><p class="text-muted mb-0">A world where anyone, regardless of budget, can explore confidently and responsibly.</p></div>
          <div class="tab-pane fade" id="values"><i class="bi bi-heart fs-1 text-brand"></i><h4 class="mt-3">Respect, Curiosity, Honesty</h4><p class="text-muted mb-0">We respect the places we visit, stay endlessly curious, and always tell it like it is.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Team -->
<section class="section">
  <div class="container">
    <div class="section-title text-center"><small>The Crew</small><h2>Meet Our Travellers</h2></div>
    <div class="row g-4 text-center">
      <div class="col-sm-6 col-lg-3 team-card"><img src="https://i.pravatar.cc/300?img=15" alt=""><h5 class="mt-3 mb-0">Imran Hossain</h5><small class="text-muted">Founder &amp; Writer</small><div class="mt-2"><a href="#" class="text-secondary me-2"><i class="bi bi-instagram"></i></a><a href="#" class="text-secondary"><i class="bi bi-twitter-x"></i></a></div></div>
      <div class="col-sm-6 col-lg-3 team-card"><img src="https://i.pravatar.cc/300?img=45" alt=""><h5 class="mt-3 mb-0">Nadia Rahman</h5><small class="text-muted">Food &amp; Culture Editor</small><div class="mt-2"><a href="#" class="text-secondary me-2"><i class="bi bi-instagram"></i></a><a href="#" class="text-secondary"><i class="bi bi-twitter-x"></i></a></div></div>
      <div class="col-sm-6 col-lg-3 team-card"><img src="https://i.pravatar.cc/300?img=53" alt=""><h5 class="mt-3 mb-0">Rafi Karim</h5><small class="text-muted">Adventure Guide</small><div class="mt-2"><a href="#" class="text-secondary me-2"><i class="bi bi-instagram"></i></a><a href="#" class="text-secondary"><i class="bi bi-twitter-x"></i></a></div></div>
      <div class="col-sm-6 col-lg-3 team-card"><img src="https://i.pravatar.cc/300?img=47" alt=""><h5 class="mt-3 mb-0">Emily Chen</h5><small class="text-muted">Photographer</small><div class="mt-2"><a href="#" class="text-secondary me-2"><i class="bi bi-instagram"></i></a><a href="#" class="text-secondary"><i class="bi bi-twitter-x"></i></a></div></div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section bg-light">
  <div class="container" style="max-width:850px">
    <div class="section-title text-center"><small>FAQ</small><h2>Frequently Asked Questions</h2></div>
    <div class="accordion" id="faq">
      <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#q1">Can I write a guest post for Wanderlust?</button></h2><div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faq"><div class="accordion-body">Yes! We welcome original travel stories. Send your pitch through our contact page.</div></div></div>
      <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q2">Do you accept sponsored trips?</button></h2><div id="q2" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Rarely, and always clearly disclosed. Our opinions are never for sale.</div></div></div>
      <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q3">Can I use your photos?</button></h2><div id="q3" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Please contact us for licensing. Most photos are available with credit.</div></div></div>
    </div>
  </div>
</section>

@endsection
