@extends('backend.layouts.app')

@section('title', 'Login')

@section('content')

@if ($errors->any())
        <div class="alert alert-danger small">{{ $errors->first() }}</div>
      @endif

<div class="auth-wrap">
  <div class="card auth-card shadow-lg">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width:56px;height:56px;background:linear-gradient(135deg,#818cf8,#f472b6);font-size:1.6rem"><i class="bi bi-globe-americas"></i></span>
        <h4 class="fw-bold mb-1">Welcome Back</h4>
        <p class="text-muted small">Sign in to the Wanderlust admin panel</p>
      </div>

       <form id="loginForm" method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <div class="form-floating mb-3">
           <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
                <label for="email">Email address</label>
            <div class="invalid-feedback">Enter a valid email.</div>
        </div>
        <div class="form-floating mb-3 position-relative">
           <input type="password" name="password" class="form-control" id="pw" placeholder="Password" required>
            <label for="pw">Password</label>
          <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-2" id="togglePw"><i class="bi bi-eye"></i></button><div class="invalid-feedback">At least 6 characters.</div></div>
        <div class="d-flex justify-content-between align-items-center mb-4 small">
          <div class="form-check"><input class="form-check-input" type="checkbox" id="rem"><label class="form-check-label" for="rem">Remember me</label></div>
          <a href="#" class="text-primary text-decoration-none">Forgot password?</a>
        </div>
        <button class="btn btn-primary w-100 py-2" id="loginBtn">Sign In</button>
        <div class="progress mt-3 d-none" style="height:4px" id="loginProg"><div class="progress-bar progress-bar-striped progress-bar-animated" style="width:100%"></div></div>
      </form>

      <p class="text-center text-muted small mt-4 mb-0">Demo: any email + 6-character password</p>
    </div>
  </div>
</div>

@endsection

@push('script')
<script>
  document.getElementById('togglePw').addEventListener('click', function () {
    const pw = document.getElementById('pw');
    pw.type = pw.type === 'password' ? 'text' : 'password';
    this.innerHTML = `<i class="bi bi-eye${pw.type === 'password' ? '' : '-slash'}"></i>`;
  });
</script>
@endpush


{{-- @push('script')
<script>
  document.getElementById('togglePw').addEventListener('click', function () {
    const pw = document.getElementById('pw');
    pw.type = pw.type === 'password' ? 'text' : 'password';
    this.innerHTML = `<i class="bi bi-eye${pw.type === 'password' ? '' : '-slash'}"></i>`;
  });
  document.getElementById('loginForm').addEventListener('submit', function (e) {
    e.preventDefault();
    if (!this.checkValidity()) { this.classList.add('was-validated'); return; }
    const btn = document.getElementById('loginBtn');
    btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';
    document.getElementById('loginProg').classList.remove('d-none');
    setTimeout(() => location.href = '{{ route('admin.dashboard') }}', 1200);
  });
</script>
@endpush --}}
