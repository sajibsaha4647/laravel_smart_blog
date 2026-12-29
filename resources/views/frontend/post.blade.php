@extends('frontend.layouts.app')

@section('title', 'Story | Wanderlust')         {{-- post --}}
@section('content')
@include('frontend.partials.header', ['title' => 'Sunsets in Santorini', 'image' => 'https://picsum.photos/seed/santorini/1600/700'])
<section class="section">
  <div class="container">
    <div class="row g-5">
      <article class="col-lg-8">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm post-content">
          <p class="lead">There's a moment, just before the sun touches the sea in Oia, when the whole island seems to hold its breath. Hundreds of people fall silent, cameras raised — and then everyone applauds the sky.</p>
          <p>Santorini is one of those places that lives up to the postcards. Perched on the rim of a sunken volcanic caldera, its white villages cling to cliffs 300 metres above the Aegean. In this guide I'll share everything you need: where to stay, how to get around, the best sunset spots and the beaches most people miss.</p>

          <h3 class="mt-5 mb-3">When to Visit</h3>
          <p>The sweet spot is <strong>May–June or September–October</strong>. You'll get warm swimming weather, fewer cruise-ship crowds and lower hotel prices than in peak July–August.</p>

          <img src="https://picsum.photos/seed/oia/1200/650" class="img-fluid rounded-4 my-4" alt="Oia village">

          <h3 class="mt-4 mb-3">Best Sunset Spots</h3>
          <ul>
            <li><strong>Oia Castle</strong> — the iconic spot. Arrive 90 minutes early.</li>
            <li><strong>Imerovigli &amp; Skaros Rock</strong> — equally stunning, half the crowd.</li>
            <li><strong>Akrotiri Lighthouse</strong> — wild, quiet and perfect for photographers.</li>
            <li><strong>A catamaran cruise</strong> — watch from the water with dinner on board.</li>
          </ul>

          <blockquote class="my-5">"Travel is the only thing you buy that makes you richer." — and Santorini proves it every evening.</blockquote>

          <h3 class="mb-3">Getting Around</h3>
          <p>Local KTEL buses connect Fira with most villages for €2–3. For freedom, rent an ATV or small car — roads are narrow, so go slow. The hike from Fira to Oia (10 km) along the caldera rim is unforgettable and takes about 3 hours.</p>

          <div class="row g-3 my-4 gallery">
            <div class="col-4"><img src="https://picsum.photos/seed/santo1/400/300" alt=""></div>
            <div class="col-4"><img src="https://picsum.photos/seed/santo2/400/300" alt=""></div>
            <div class="col-4"><img src="https://picsum.photos/seed/santo3/400/300" alt=""></div>
          </div>

          <h3 class="mb-3">Budget Breakdown (per day)</h3>
          <table class="table table-striped">
            <thead><tr><th>Item</th><th>Budget</th><th>Mid-range</th></tr></thead>
            <tbody>
              <tr><td>Accommodation</td><td>€45</td><td>€150</td></tr>
              <tr><td>Food</td><td>€25</td><td>€60</td></tr>
              <tr><td>Transport</td><td>€8</td><td>€35</td></tr>
              <tr><td>Activities</td><td>€15</td><td>€80</td></tr>
            </tbody>
          </table>

          <hr class="my-5">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div><strong>Tags:</strong> <a href="#" class="tag">Greece</a><a href="#" class="tag">Islands</a><a href="#" class="tag">Sunset</a></div>
            <div><strong>Share:</strong>
              <a href="#" class="btn btn-sm btn-primary rounded-circle"><i class="bi bi-facebook"></i></a>
              <a href="#" class="btn btn-sm btn-dark rounded-circle"><i class="bi bi-twitter-x"></i></a>
              <a href="#" class="btn btn-sm btn-success rounded-circle"><i class="bi bi-whatsapp"></i></a>
            </div>
          </div>
        </div>

        <!-- Author -->
        <div class="bg-white rounded-4 p-4 shadow-sm mt-4 author-box d-flex gap-4 align-items-center">
          <img src="https://i.pravatar.cc/200?img=15" alt="">
          <div><h5 class="mb-1">Imran Hossain</h5><p class="text-muted mb-0">Founder of Wanderlust. 62 countries and counting. Loves mountains, street food and slow travel.</p></div>
        </div>

        <!-- Comments -->
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm mt-4">
          <h4 class="mb-4">3 Comments</h4>
          <div class="comment d-flex gap-3 mb-4"><img src="https://i.pravatar.cc/120?img=32" alt=""><div><h6 class="mb-0">Sarah Johnson <small class="text-muted fw-normal">· 2 days ago</small></h6><p class="mb-1">Skaros Rock was the highlight of our trip, thanks for the tip!</p><a href="#" class="small">Reply</a></div></div>
          <div class="comment d-flex gap-3 mb-4 ms-5"><img src="https://i.pravatar.cc/120?img=15" alt=""><div><h6 class="mb-0">Imran Hossain <small class="text-muted fw-normal">· 1 day ago</small></h6><p class="mb-1">So glad you loved it, Sarah!</p><a href="#" class="small">Reply</a></div></div>
          <div class="comment d-flex gap-3 mb-5"><img src="https://i.pravatar.cc/120?img=12" alt=""><div><h6 class="mb-0">Rahim Ahmed <small class="text-muted fw-normal">· 5 hours ago</small></h6><p class="mb-1">Is October still warm enough for swimming?</p><a href="#" class="small">Reply</a></div></div>

          <h5 class="mb-3">Leave a Comment</h5>
          <form class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6"><input type="text" class="form-control" placeholder="Name *" required></div>
              <div class="col-md-6"><input type="email" class="form-control" placeholder="Email *" required></div>
              <div class="col-12"><textarea class="form-control" rows="5" placeholder="Your comment *" required></textarea></div>
              <div class="col-12"><button class="btn btn-brand rounded-pill px-4">Post Comment</button></div>
              <div class="col-12"><div class="alert alert-success form-success d-none mb-0">Your comment is awaiting moderation.</div></div>
            </div>
          </form>
        </div>
      </article>

      <aside class="col-lg-4">
        <div class="widget">
          <h5>Table of Contents</h5>
          <ol class="mb-0 ps-3"><li class="mb-2">When to Visit</li><li class="mb-2">Best Sunset Spots</li><li class="mb-2">Getting Around</li><li>Budget Breakdown</li></ol>
        </div>
        <div class="widget">
          <h5>Related Posts</h5>
          <div class="recent-post d-flex gap-3 mb-3"><img src="https://picsum.photos/seed/swissalps/200/200" alt=""><div><a href="{{ route('blog.show') }}" class="text-dark text-decoration-none fw-semibold small">Swiss Alps by Train</a><div class="post-meta small">Nov 11, 2026</div></div></div>
          <div class="recent-post d-flex gap-3 mb-3"><img src="https://picsum.photos/seed/italianfood/200/200" alt=""><div><a href="{{ route('blog.show') }}" class="text-dark text-decoration-none fw-semibold small">Eating Our Way Through Tuscany</a><div class="post-meta small">Oct 25, 2026</div></div></div>
          <div class="recent-post d-flex gap-3"><img src="https://picsum.photos/seed/paris/200/200" alt=""><div><a href="{{ route('blog.show') }}" class="text-dark text-decoration-none fw-semibold small">48 Hours in Paris</a><div class="post-meta small">Dec 15, 2026</div></div></div>
        </div>
        <div class="widget newsletter p-4">
          <h5 class="border-0 ps-0 text-white">Newsletter</h5>
          <p class="small opacity-75">Weekly travel inspiration straight to your inbox.</p>
          <form class="needs-validation" novalidate><input type="email" class="form-control mb-2" placeholder="Email" required><button class="btn btn-accent w-100">Subscribe</button><div class="form-success d-none small mt-2">Subscribed!</div></form>
        </div>
      </aside>
    </div>
  </div>
</section>


@endsection
