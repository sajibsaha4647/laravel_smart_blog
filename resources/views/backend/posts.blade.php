@extends('backend.layouts.app')

@section('title', 'All Posts')

@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3>All Posts</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Posts</li></ol></nav>
      </div>
      <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Add New Post</a>
    </div>

    <div class="card">
      <div class="card-header">
        <form method="GET" action="#" class="d-flex flex-wrap gap-2 align-items-center">
          <input type="text" name="search" class="form-control me-auto" style="max-width:280px" placeholder="Search posts...">
          <select name="status" class="form-select" style="width:auto">
            <option value="">All statuses</option>
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="scheduled">Scheduled</option>
          </select>
          <select name="category_id" class="form-select" style="width:auto">
            <option value="">All categories</option>
          </select>
          <button type="submit" class="btn btn-light">Filter</button>
        </form>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Post</th><th>Author</th><th>Category</th><th>Views</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
              <tr>
                <td><div class="fw-semibold">Post title</div><small class="text-muted">Post excerpt</small></td>
                <td>Author name</td>
                <td><span class="badge bg-primary-subtle text-primary">Category</span></td>
                <td>0</td>
                <td><span class="badge bg-secondary-subtle text-secondary">Draft</span></td>
                <td class="text-nowrap">Date</td>
                <td class="text-end text-nowrap">
                  <a href="#" class="btn btn-sm btn-light action-btn text-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                  <form method="POST" action="#" class="d-inline">
                    <button type="submit" class="btn btn-sm btn-light action-btn text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

@endsection
