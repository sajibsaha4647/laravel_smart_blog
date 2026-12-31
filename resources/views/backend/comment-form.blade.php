@extends('backend.layouts.app')

@section('title', 'Edit Comment')
@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="page-title mb-4">
      <h3>Edit Comment</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('admin.comments.index') }}">Comments</a></li><li class="breadcrumb-item active">Edit</li></ol></nav>
    </div>

    @if ($errors->any())
  <div class="alert alert-danger">
    @foreach ($errors->all() as $error)
      <div>{{ $error }}</div>
    @endforeach
  </div>
@endif

    <form class="card" method="POST" action="#">
      <div class="card-body">
        <div class="mb-3"><label class="form-label" for="name">Author</label><input type="text" name="name" id="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label" for="email">Email</label><input type="email" name="email" id="email" class="form-control" required></div>
        <div class="mb-3"><label class="form-label" for="body">Comment</label><textarea name="body" id="body" class="form-control" rows="4" required></textarea></div>
        <div><label class="form-label" for="status">Status</label>
          <select name="status" id="status" class="form-select">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="spam">Spam</option>
          </select>
        </div>
      </div>
      <div class="card-footer bg-transparent text-end">
        <a href="{{ route('admin.comments.index') }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-primary px-4">Save</button>
      </div>
    </form>
  </main>
</div>

@endsection
