@extends('backend.layouts.app')

@section('title', 'Settings')

@section('content')
@include('backend.partials.sidebar')
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="page-title mb-4">
      <h3>Settings</h3>
      <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Settings</li></ol></nav>
    </div>

    <div class="row g-4">
      <div class="col-lg-3">
        <div class="card">
          <div class="card-body text-center">
            <i class="bi bi-person-circle text-muted" style="font-size:4rem"></i>
            <h6 class="mb-0">User name</h6><small class="text-muted">Role</small>
          </div>
          <div class="list-group list-group-flush nav" role="tablist">
            <button type="button" class="list-group-item list-group-item-action active" data-bs-toggle="list" data-bs-target="#general"><i class="bi bi-sliders me-2"></i>General</button>
            <button type="button" class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#profile"><i class="bi bi-person me-2"></i>Profile</button>
            <button type="button" class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#security"><i class="bi bi-shield-lock me-2"></i>Security</button>
            <button type="button" class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#notify"><i class="bi bi-bell me-2"></i>Notifications</button>
          </div>
        </div>
      </div>

      <div class="col-lg-9">
        <div class="tab-content">
          <div class="tab-pane fade show active" id="general">
            <form class="card" method="POST" action="#">
              <div class="card-header">General Settings</div>
              <div class="card-body row g-3">
                <div class="col-md-6"><label class="form-label" for="site_name">Site Title</label><input type="text" name="site_name" id="site_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label" for="site_tagline">Tagline</label><input type="text" name="site_tagline" id="site_tagline" class="form-control"></div>
                <div class="col-md-6"><label class="form-label" for="contact_email">Contact Email</label><input type="email" name="contact_email" id="contact_email" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label" for="contact_phone">Contact Phone</label><input type="text" name="contact_phone" id="contact_phone" class="form-control"></div>
                <div class="col-12"><label class="form-label" for="contact_address">Contact Address</label><input type="text" name="contact_address" id="contact_address" class="form-control"></div>
                <div class="col-md-6"><label class="form-label" for="posts_per_page">Posts per page</label><input type="number" name="posts_per_page" id="posts_per_page" class="form-control" min="1"></div>
                <div class="col-md-6"><label class="form-label" for="timezone">Timezone</label>
                  <select name="timezone" id="timezone" class="form-select">
                    <option value="Asia/Dhaka">Asia/Dhaka</option>
                    <option value="UTC">UTC</option>
                    <option value="Europe/London">Europe/London</option>
                  </select>
                </div>
                <div class="col-md-6"><label class="form-label" for="default_category_id">Default category</label>
                  <select name="default_category_id" id="default_category_id" class="form-select">
                    <option value="">Select category...</option>
                  </select>
                </div>
                <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintenance_mode"><label class="form-check-label" for="maintenance_mode">Maintenance mode</label></div></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button type="submit" class="btn btn-primary px-4">Save Changes</button></div>
            </form>
          </div>

          <div class="tab-pane fade" id="profile">
            <form class="card" method="POST" action="#">
              <div class="card-header">Profile</div>
              <div class="card-body row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Full Name</label><input type="text" name="name" id="name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label" for="email">Email</label><input type="email" name="email" id="email" class="form-control" required></div>
                <div class="col-12"><label class="form-label" for="bio">Bio</label><textarea name="bio" id="bio" class="form-control" rows="3"></textarea></div>
                <div class="col-md-6"><label class="form-label" for="instagram">Instagram</label><input type="text" name="instagram" id="instagram" class="form-control"></div>
                <div class="col-md-6"><label class="form-label" for="website">Website</label><input type="text" name="website" id="website" class="form-control"></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button type="submit" class="btn btn-primary px-4">Update Profile</button></div>
            </form>
          </div>

          <div class="tab-pane fade" id="security">
            <form class="card" method="POST" action="#">
              <div class="card-header">Change Password</div>
              <div class="card-body row g-3">
                <div class="col-12"><label class="form-label" for="current_password">Current Password</label><input type="password" name="current_password" id="current_password" class="form-control" autocomplete="current-password" required></div>
                <div class="col-md-6"><label class="form-label" for="password">New Password</label><input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password" required></div>
                <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirm Password</label><input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password" required></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button type="submit" class="btn btn-primary px-4">Update Password</button></div>
            </form>
          </div>

          <div class="tab-pane fade" id="notify">
            <form class="card" method="POST" action="#">
              <div class="card-header">Notifications</div>
              <div class="card-body">
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="notify_new_comment" value="1" id="notify_new_comment"><label class="form-check-label" for="notify_new_comment">Email me when a new comment is posted</label></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="notify_new_user" value="1" id="notify_new_user"><label class="form-check-label" for="notify_new_user">Email me when a user registers</label></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="notify_weekly_report" value="1" id="notify_weekly_report"><label class="form-check-label" for="notify_weekly_report">Weekly analytics report</label></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="notify_security" value="1" id="notify_security"><label class="form-check-label" for="notify_security">Security alerts</label></div>
              </div>
              <div class="card-footer bg-transparent text-end"><button type="submit" class="btn btn-primary px-4">Save Preferences</button></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

@endsection
