@extends('backend.layouts.app')

@section('title', 'Add User')
@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="page-title mb-4">
      <h3>Add User</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li><li class="breadcrumb-item active">Add</li></ol></nav>
    </div>

    <form class="card" method="POST" action="#" enctype="multipart/form-data">
      <div class="card-body row g-3">
        <div class="col-md-6"><label class="form-label" for="name">Full Name <span class="text-danger">*</span></label><input type="text" name="name" id="name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label" for="email">Email <span class="text-danger">*</span></label><input type="email" name="email" id="email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label" for="role">Role</label>
          <select name="role" id="role" class="form-select">
            <option value="">Select role...</option>
            <option value="Super Admin">Super Admin</option>
            <option value="Editor">Editor</option>
            <option value="Author">Author</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label" for="status">Status</label>
          <select name="status" id="status" class="form-select">
            <option value="active">Active</option>
            <option value="pending">Pending</option>
            <option value="banned">Banned</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label" for="password">Password</label><input type="password" name="password" id="password" class="form-control" autocomplete="new-password" required></div>
        <div class="col-md-6"><label class="form-label" for="avatar">Avatar</label><input type="file" name="avatar" id="avatar" class="form-control" accept="image/*"></div>
        <div class="col-12"><label class="form-label" for="bio">Bio</label><textarea name="bio" id="bio" class="form-control" rows="3"></textarea></div>
      </div>
      <div class="card-footer bg-transparent text-end">
        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-primary px-4">Save User</button>
      </div>
    </form>
  </main>
</div>

@endsection
