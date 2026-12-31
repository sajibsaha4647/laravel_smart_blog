@extends('backend.layouts.app')

@section('title', 'Add Role')
@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="page-title mb-4">
      <h3>Add Role</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles &amp; Permissions</a></li><li class="breadcrumb-item active">Add</li></ol></nav>
    </div>

    <form class="card" method="POST" action="#">
      <div class="card-body">
        <div class="mb-4"><label class="form-label" for="name">Role Name <span class="text-danger">*</span></label><input type="text" name="name" id="name" class="form-control" maxlength="30" required></div>
        <h6>Permissions</h6>
        <div class="row g-2">
            <div class="col-md-6 col-lg-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="manage posts" id="manage-posts"><label class="form-check-label" for="manage-posts">Manage posts</label></div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="edit any post" id="edit-any-post"><label class="form-check-label" for="edit-any-post">Edit any post</label></div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="manage categories" id="manage-categories"><label class="form-check-label" for="manage-categories">Manage categories</label></div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="manage comments" id="manage-comments"><label class="form-check-label" for="manage-comments">Manage comments</label></div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="manage users" id="manage-users"><label class="form-check-label" for="manage-users">Manage users</label></div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="manage roles" id="manage-roles"><label class="form-check-label" for="manage-roles">Manage roles</label></div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="manage settings" id="manage-settings"><label class="form-check-label" for="manage-settings">Manage settings</label></div>
            </div>
        </div>
      </div>
      <div class="card-footer bg-transparent text-end">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-primary px-4">Save Role</button>
      </div>
    </form>
  </main>
</div>

@endsection
