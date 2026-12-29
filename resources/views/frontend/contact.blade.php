@extends('frontend.layouts.app')

@section('title', 'Contact | Wanderlust')       {{-- contact --}}

@section('content')
@include('frontend.partials.header', ['title' => 'Get In Touch', 'image' => 'https://picsum.photos/seed/contactheader/1600/600'])
<section class="section">
  <div class="container">
    <div class="row g-4 mb-5 text-center">
      <div class="col-md-4"><div class="contact-info-card"><div class="feature-icon mb-3"><i class="bi bi-geo-alt"></i></div><h5>Our Office</h5><p class="text-muted mb-0">House 12, Road 5, Dhanmondi<br>Dhaka 1205, Bangladesh</p></div></div>
      <div class="col-md-4"><div class="contact-info-card"><div class="feature-icon mb-3"><i class="bi bi-envelope"></i></div><h5>Email Us</h5><p class="text-muted mb-0">hello@wanderlust.com<br>partners@wanderlust.com</p></div></div>
      <div class="col-md-4"><div class="contact-info-card"><div class="feature-icon mb-3"><i class="bi bi-telephone"></i></div><h5>Call Us</h5><p class="text-muted mb-0">+880 1700 000000<br>Sun–Thu, 9am – 6pm</p></div></div>
    </div>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 h-100">
          <h3 class="mb-2">Send Us a Message</h3>
          <p class="text-muted mb-4">Questions, collaborations or guest post ideas — we reply within 24 hours.</p>
          <form class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" class="form-control" required><div class="invalid-feedback">Please enter your name.</div></div>
              <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" required><div class="invalid-feedback">Please enter a valid email.</div></div>
              <div class="col-md-6"><label class="form-label">Phone</label><input type="tel" class="form-control"></div>
              <div class="col-md-6"><label class="form-label">Subject</label>
                <select class="form-select" required><option value="">Choose...</option><option>General Question</option><option>Guest Post</option><option>Collaboration</option><option>Advertising</option></select>
                <div class="invalid-feedback">Please choose a subject.</div></div>
              <div class="col-12"><label class="form-label">Message</label><textarea class="form-control" rows="6" required></textarea><div class="invalid-feedback">Please write a message.</div></div>
              <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="agree" required><label class="form-check-label" for="agree">I agree to the privacy policy</label></div></div>
              <div class="col-12"><button class="btn btn-brand btn-lg rounded-pill px-5"><i class="bi bi-send me-2"></i>Send Message</button></div>
              <div class="col-12"><div class="alert alert-success form-success d-none mb-0"><i class="bi bi-check-circle me-2"></i>Thank you! Your message has been sent.</div></div>
            </div>
          </form>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="rounded-4 overflow-hidden shadow-sm h-100" style="min-height:400px">
          <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=90.36%2C23.73%2C90.40%2C23.76&amp;layer=mapnik" style="border:0;width:100%;height:100%;min-height:400px" loading="lazy" title="Map"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>


@endsection
