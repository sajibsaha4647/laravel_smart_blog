@extends('backend.layouts.app')

@section('title', 'Comments')

@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="page-title mb-4">
      <h3>Comments</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Comments</li></ol></nav>
    </div>

    <div class="card">
      <div class="card-header">
        <form method="GET" action="#" class="d-flex flex-wrap gap-2 align-items-center">
          <input type="text" name="search" class="form-control form-control-sm me-auto" style="max-width:240px" placeholder="Search comments...">
          <select name="status" class="form-select form-select-sm" style="width:auto">
            <option value="">All statuses</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="spam">Spam</option>
          </select>
          <button type="submit" class="btn btn-sm btn-light">Filter</button>
        </form>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Author</th><th style="min-width:280px">Comment</th><th>On Post</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
              <tr>
                <td><strong class="small">Author name</strong><div class="small text-muted">email@example.com</div></td>
                <td class="small">Comment text</td>
                <td class="small text-primary">Post title</td>
                <td><span class="badge bg-secondary-subtle text-secondary">Pending</span></td>
                <td class="text-end text-nowrap">
                  <form method="POST" action="#" class="d-inline">
                    <button type="submit" name="status" value="approved" class="btn btn-sm btn-success action-btn" title="Approve"><i class="bi bi-check-lg"></i></button>
                    <button type="submit" name="status" value="spam" class="btn btn-sm btn-warning action-btn" title="Mark as spam"><i class="bi bi-shield-exclamation"></i></button>
                  </form>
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
