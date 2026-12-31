@extends('backend.layouts.app')
@section('title', 'Users')
@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3>Users</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Users</li></ol></nav>
      </div>
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-person-plus me-1"></i>Add User</a>
    </div>

    <div class="card">
      <div class="card-header">
        <form method="GET" action="#" class="d-flex flex-wrap gap-2 align-items-center">
          <input type="text" name="search" class="form-control form-control-sm me-auto" style="max-width:240px" placeholder="Search users...">
          <select name="role" class="form-select form-select-sm" style="width:auto">
            <option value="">All roles</option>
            <option value="Super Admin">Super Admin</option>
            <option value="Editor">Editor</option>
            <option value="Author">Author</option>
          </select>
          <button type="submit" class="btn btn-sm btn-light">Filter</button>
        </form>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>User</th><th>Role</th><th>Posts</th><th>Status</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
              <tr>
                <td><div class="fw-semibold">User name</div><small class="text-muted">email@example.com</small></td>
                <td><span class="badge bg-primary-subtle text-primary">Role</span></td>
                <td>0</td>
                <td><span class="badge bg-secondary-subtle text-secondary">Active</span></td>
                <td class="text-nowrap small text-muted">Date</td>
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
