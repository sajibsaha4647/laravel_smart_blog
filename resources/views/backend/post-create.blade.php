@extends('backend.layouts.app')

@section('title', 'Add New Post')
@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3>Add New Post</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Posts</a></li><li class="breadcrumb-item active">Create</li></ol></nav>
      </div>
      <a href="{{ route('admin.posts.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Posts</a>
    </div>

    <form method="POST" action="#" enctype="multipart/form-data">
      <div class="row g-4">
        <div class="col-xl-8">
          <div class="card mb-4">
            <div class="card-header"><i class="bi bi-1-circle text-primary me-2"></i>Content</div>
            <div class="card-body">
              <div class="mb-3"><label class="form-label" for="title">Post Title <span class="text-danger">*</span></label><input type="text" name="title" id="title" class="form-control form-control-lg" placeholder="e.g. 7 Days in Morocco" required></div>
              <div class="mb-3"><label class="form-label" for="slug">Slug</label><input type="text" name="slug" id="slug" class="form-control" placeholder="e.g. 7-days-in-morocco"></div>
              <div class="mb-3"><label class="form-label" for="excerpt">Excerpt</label><textarea name="excerpt" id="excerpt" class="form-control" rows="2" maxlength="500"></textarea></div>
              <div><label class="form-label" for="body">Content <span class="text-danger">*</span></label><textarea name="body" id="body" class="form-control" rows="12" required></textarea></div>
            </div>
          </div>

          <div class="card mb-4">
            <div class="card-header"><i class="bi bi-2-circle text-primary me-2"></i>Featured Image</div>
            <div class="card-body">
              <input type="file" name="featured_image" id="featured_image" class="form-control" accept="image/*" aria-label="Featured image">
              <div class="form-text">PNG or JPG</div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><i class="bi bi-4-circle text-primary me-2"></i>SEO</div>
            <div class="card-body">
              <div class="mb-3"><label class="form-label" for="meta_title">Meta Title</label><input type="text" name="meta_title" id="meta_title" class="form-control" maxlength="60"></div>
              <div><label class="form-label" for="meta_description">Meta Description</label><textarea name="meta_description" id="meta_description" class="form-control" rows="2" maxlength="160"></textarea></div>
            </div>
          </div>
        </div>

        <div class="col-xl-4">
          <div class="card mb-4">
            <div class="card-header">Publish</div>
            <div class="card-body">
              <div class="mb-3"><label class="form-label" for="status">Status</label>
                <select name="status" id="status" class="form-select">
                  <option value="draft">Draft</option>
                  <option value="published">Published</option>
                  <option value="scheduled">Scheduled</option>
                </select>
              </div>
              <div class="mb-3"><label class="form-label" for="published_at">Publish Date</label><input type="datetime-local" name="published_at" id="published_at" class="form-control"></div>
              <div class="mb-3"><label class="form-label" for="user_id">Author</label>
                <select name="user_id" id="user_id" class="form-select">
                  <option value="">Select author...</option>
                </select>
              </div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"><label class="form-check-label" for="is_featured">Featured post</label></div>
              <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="allow_comments" value="1" id="allow_comments"><label class="form-check-label" for="allow_comments">Allow comments</label></div>
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Save Post</button>
                <button type="reset" class="btn btn-link text-danger btn-sm"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset form</button>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><i class="bi bi-3-circle text-primary me-2"></i>Category &amp; Tags</div>
            <div class="card-body">
              <label class="form-label" for="category_id">Category <span class="text-danger">*</span></label>
              <select name="category_id" id="category_id" class="form-select" required>
                <option value="">Select category...</option>
              </select>
              <label class="form-label mt-3" for="tags">Tags</label>
              <select name="tags[]" id="tags" class="form-select" multiple>
              </select>
              <div class="form-text">Hold Ctrl to choose more than one.</div>
              <label class="form-label mt-3">Region</label>
              <div class="d-flex flex-wrap gap-2">
                <input type="radio" class="btn-check" name="region" id="r1" value="Domestic"><label class="btn btn-sm btn-outline-primary" for="r1">Domestic</label>
                <input type="radio" class="btn-check" name="region" id="r2" value="International"><label class="btn btn-sm btn-outline-primary" for="r2">International</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </main>
</div>

@endsection
