@extends('backend.layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3><i class="bi bi-shield-lock text-primary me-2"></i>Roles &amp; Permissions</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Roles &amp; Permissions</li></ol></nav>
      </div>
      <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Add Role</a>
    </div>

    <ul class="nav nav-pills mb-4 gap-2">
      <li class="nav-item"><button type="button" class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabRoles"><i class="bi bi-person-badge me-1"></i>Roles</button></li>
      <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="pill" data-bs-target="#tabMatrix"><i class="bi bi-grid-3x3-gap me-1"></i>Permission Matrix</button></li>
      <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="pill" data-bs-target="#tabAssign"><i class="bi bi-person-gear me-1"></i>Assign Roles to Users</button></li>
    </ul>

    <div class="tab-content">
      <!-- Roles -->
      <div class="tab-pane fade show active" id="tabRoles">
        <div class="card">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>Role</th><th>Permissions</th><th class="text-end">Actions</th></tr></thead>
              <tbody>
                  <tr>
                    <td><strong>Role name</strong></td>
                    <td>
                      <span class="badge bg-light text-dark border">Permission name</span>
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
      </div>

      <!-- Matrix -->
      <div class="tab-pane fade" id="tabMatrix">
        <form class="card" method="POST" action="#">
          <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Permission Matrix <small class="text-muted fw-normal">— tick a box to grant a permission to a role</small></span>
            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-check2 me-1"></i>Save Changes</button>
          </div>
          <div class="table-responsive">
            <table class="table table-hover matrix mb-0">
              <thead><tr><th>Permission</th><th>Super Admin</th><th>Editor</th><th>Author</th></tr></thead>
              <tbody>
                <tr>
                  <td>Manage posts</td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Super Admin][]" value="manage posts" aria-label="Super Admin: manage posts"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Editor][]" value="manage posts" aria-label="Editor: manage posts"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Author][]" value="manage posts" aria-label="Author: manage posts"></td>
                </tr>
                <tr>
                  <td>Edit any post</td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Super Admin][]" value="edit any post" aria-label="Super Admin: edit any post"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Editor][]" value="edit any post" aria-label="Editor: edit any post"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Author][]" value="edit any post" aria-label="Author: edit any post"></td>
                </tr>
                <tr>
                  <td>Manage categories</td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Super Admin][]" value="manage categories" aria-label="Super Admin: manage categories"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Editor][]" value="manage categories" aria-label="Editor: manage categories"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Author][]" value="manage categories" aria-label="Author: manage categories"></td>
                </tr>
                <tr>
                  <td>Manage comments</td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Super Admin][]" value="manage comments" aria-label="Super Admin: manage comments"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Editor][]" value="manage comments" aria-label="Editor: manage comments"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Author][]" value="manage comments" aria-label="Author: manage comments"></td>
                </tr>
                <tr>
                  <td>Manage users</td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Super Admin][]" value="manage users" aria-label="Super Admin: manage users"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Editor][]" value="manage users" aria-label="Editor: manage users"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Author][]" value="manage users" aria-label="Author: manage users"></td>
                </tr>
                <tr>
                  <td>Manage roles</td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Super Admin][]" value="manage roles" aria-label="Super Admin: manage roles"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Editor][]" value="manage roles" aria-label="Editor: manage roles"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Author][]" value="manage roles" aria-label="Author: manage roles"></td>
                </tr>
                <tr>
                  <td>Manage settings</td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Super Admin][]" value="manage settings" aria-label="Super Admin: manage settings"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Editor][]" value="manage settings" aria-label="Editor: manage settings"></td>
                  <td><input type="checkbox" class="form-check-input" name="permissions[Author][]" value="manage settings" aria-label="Author: manage settings"></td>
                </tr>
              </tbody>
            </table>
          </div>
        </form>
      </div>

      <!-- Assign -->
      <div class="tab-pane fade" id="tabAssign">
        <div class="card">
          <div class="card-header">User Role Assignment</div>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>User</th><th>Current Role</th><th style="width:320px">Change Role</th></tr></thead>
              <tbody>
                  <tr>
                    <td><div class="fw-semibold">User name</div><small class="text-muted">email@example.com</small></td>
                    <td><span class="badge bg-primary-subtle text-primary">Role</span></td>
                    <td>
                      <form method="POST" action="#" class="d-flex gap-2">
                        <select name="role" class="form-select form-select-sm" aria-label="Role for User name">
                          <option value="Super Admin">Super Admin</option>
                          <option value="Editor">Editor</option>
                          <option value="Author">Author</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                      </form>
                    </td>
                  </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

@endsection
