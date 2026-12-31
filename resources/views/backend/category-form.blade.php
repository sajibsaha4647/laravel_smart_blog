@extends('backend.layouts.app')
@section('title', 'Category')
@section('content')

@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="page-title mb-4">
      <h3>Category</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Categories</a></li><li class="breadcrumb-item active">Form</li></ol></nav>
    </div>

    @if ($errors->any())
  <div class="alert alert-danger">
    @foreach ($errors->all() as $error)
      <div>{{ $error }}</div>
    @endforeach
  </div>
@endif

  <form class="card" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
  @csrf
  @if ($category->exists)
    @method('PUT')
  @endif

      <div class="card-body">
        <div class="mb-3">
          <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
         <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="slug">Slug</label>
          <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" class="form-control" placeholder="e.g. travel-tips">
        </div>
        <div class="mb-3">
          <label class="form-label" for="icon">Icon (Bootstrap Icons name)</label>
          <input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon) }}" class="form-control" placeholder="e.g. airplane">
        </div>
        <div class="mb-3">
          <label class="form-label" for="description">Description</label>
         <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked($errors->any() ? old('is_active') : $category->is_active)>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active">
          <label class="form-check-label" for="is_active">Active</label>
        </div>
      </div>
      <div class="card-footer bg-transparent text-end">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-primary px-4">Save</button>
      </div>
    </form>
  </main>
</div>

@endsection
