@extends('backend.layouts.app')
@section('title', 'Categories')
@section('content')

@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3>Categories</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Categories</li></ol></nav>
      </div>
      <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Add Category</a>
    </div>

    <div class="card">
      <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span class="me-auto">All Categories</span>
        <form method="GET" action="#">
          <input name="search" class="form-control form-control-sm" style="max-width:240px" placeholder="Search and press Enter">
        </form>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Name</th><th>Slug</th><th>Description</th><th>Posts</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="icon-btn bg-primary-subtle text-primary"><i class="bi bi-tag"></i></span><strong>Category name</strong></div></td>
                <td><code>category-slug</code></td>
                <td class="text-muted small">Category description</td>
                <td>0</td>
                <td>
                  <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Active</span>
                </td>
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
