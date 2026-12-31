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

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span class="me-auto">All Categories</span>
        <form method="GET" action="{{  route('admin.categories.index')  }}">
          <input name="search" value="{{  $search  }}" class="form-control form-control-sm" style="max-width:240px" placeholder="Search and press Enter">
        </form>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Name</th><th>Slug</th><th>Description</th><th>Posts</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><span class="icon-btn bg-primary-subtle text-primary"><i class="bi bi-tag"></i></span><strong>{{ $category->name }}</strong></div></td>
                     <td><code>{{ $category->slug }}</code></td>
                    <td class="text-muted small">{{ $category->description }}</td>
                    <td>{{ $category->posts_count }}</td>
                    <td>
                    <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>{{ $category->is_active? 'Active' : 'Hidden' }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-light text-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.categories.destroy') }}" class="d-inline">
                       @csrf
                       @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light action-btn text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                    </form>
                    </td>
              </tr>
              @empty
               <tr><td colspan="6" class="text-center">No categories found</td></tr>
            @endforeach
          </tbody>
          <div class="p-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
        </table>

      </div>
    </div>
  </main>
</div>

@endsection
