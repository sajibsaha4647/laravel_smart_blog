<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Post | Wanderlust Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="css/admin.css" rel="stylesheet">
</head>
<body>
<aside id="sidebar" class="sidebar"></aside>
<div class="main">
  <header id="topbar"></header>
  <main class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 page-title">
      <div>
        <h3>Add New Post</h3>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html">Dashboard</a></li><li class="breadcrumb-item"><a href="posts.html">Posts</a></li><li class="breadcrumb-item active">Create</li></ol></nav>
      </div>
      <a href="posts.html" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Posts</a>
    </div>

    <!-- Form completion progress -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="stepper d-flex flex-wrap justify-content-between gap-3 mb-3">
          <div class="step" data-step="1"><span class="num">1</span> Content</div>
          <div class="step" data-step="2"><span class="num">2</span> Media</div>
          <div class="step" data-step="3"><span class="num">3</span> Category &amp; Tags</div>
          <div class="step" data-step="4"><span class="num">4</span> SEO</div>
        </div>
        <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Form completion</span><strong id="completePct">0%</strong></div>
        <div class="progress" style="height:10px"><div class="progress-bar bg-primary progress-bar-striped" id="completeBar" style="width:0%"></div></div>
      </div>
    </div>

    <form id="postForm" novalidate>
      <div class="row g-4">
        <div class="col-xl-8">
          <div class="card mb-4">
            <div class="card-header"><i class="bi bi-1-circle text-primary me-2"></i>Content</div>
            <div class="card-body">
              <div class="mb-3"><label class="form-label">Post Title <span class="text-danger">*</span></label><input name="title" class="form-control form-control-lg track" placeholder="e.g. 7 Days in Morocco" required minlength="5"><div class="invalid-feedback">Title must be at least 5 characters.</div></div>
              <div class="mb-3"><label class="form-label">Slug</label><div class="input-group"><span class="input-group-text">wanderlust.com/</span><input name="slug" class="form-control" id="slug" readonly></div></div>
              <div class="mb-3"><label class="form-label">Excerpt</label><textarea name="excerpt" class="form-control track" rows="2" maxlength="160" id="excerpt"></textarea><div class="form-text text-end"><span id="excerptCount">0</span>/160</div></div>
              <div>
                <label class="form-label">Content <span class="text-danger">*</span></label>
                <div class="btn-toolbar border rounded-top p-2 bg-light gap-1">
                  <div class="btn-group btn-group-sm"><button type="button" class="btn btn-light" data-cmd="bold"><i class="bi bi-type-bold"></i></button><button type="button" class="btn btn-light" data-cmd="italic"><i class="bi bi-type-italic"></i></button><button type="button" class="btn btn-light" data-cmd="underline"><i class="bi bi-type-underline"></i></button></div>
                  <div class="btn-group btn-group-sm"><button type="button" class="btn btn-light" data-cmd="insertUnorderedList"><i class="bi bi-list-ul"></i></button><button type="button" class="btn btn-light" data-cmd="insertOrderedList"><i class="bi bi-list-ol"></i></button></div>
                  <div class="btn-group btn-group-sm"><button type="button" class="btn btn-light" data-cmd="justifyLeft"><i class="bi bi-text-left"></i></button><button type="button" class="btn btn-light" data-cmd="justifyCenter"><i class="bi bi-text-center"></i></button></div>
                </div>
                <div id="editor" contenteditable="true" class="form-control rounded-0 rounded-bottom" style="min-height:260px"></div>
                <div class="invalid-feedback d-block d-none" id="editorError">Please write some content.</div>
                <div class="form-text"><span id="wordCount">0</span> words · ~<span id="readTime">0</span> min read</div>
              </div>
            </div>
          </div>

          <div class="card mb-4">
            <div class="card-header"><i class="bi bi-2-circle text-primary me-2"></i>Featured Image</div>
            <div class="card-body">
              <label class="upload-zone d-block" id="dropZone">
                <input type="file" accept="image/*" class="d-none" id="fileInput">
                <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                <h6 class="mt-2 mb-1">Drag &amp; drop or click to upload</h6>
                <small class="text-muted">PNG, JPG up to 5MB</small>
              </label>
              <div class="mt-3 d-none" id="uploadBox">
                <div class="d-flex align-items-center gap-3">
                  <i class="bi bi-file-earmark-image fs-3 text-primary"></i>
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between small"><span id="fileName">image.jpg</span><span id="uploadPct">0%</span></div>
                    <div class="progress mt-1" style="height:8px"><div class="progress-bar bg-success progress-bar-striped progress-bar-animated" id="uploadBar" style="width:0%"></div></div>
                  </div>
                  <button type="button" class="btn btn-sm btn-light text-danger" id="removeImg"><i class="bi bi-x-lg"></i></button>
                </div>
                <img id="preview" class="upload-preview mt-3 d-none" alt="Preview">
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><i class="bi bi-4-circle text-primary me-2"></i>SEO</div>
            <div class="card-body">
              <div class="mb-3"><label class="form-label">Meta Title</label><input name="metaTitle" class="form-control track" maxlength="60"></div>
              <div class="mb-3"><label class="form-label">Meta Description</label><textarea name="metaDesc" class="form-control track" rows="2" maxlength="160"></textarea></div>
              <div class="d-flex justify-content-between small mb-1"><span>SEO score</span><strong id="seoScore">0/100</strong></div>
              <div class="progress" style="height:8px"><div class="progress-bar" id="seoBar" style="width:0%"></div></div>
            </div>
          </div>
        </div>

        <div class="col-xl-4">
          <div class="card mb-4">
            <div class="card-header">Publish</div>
            <div class="card-body">
              <div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option>Published</option><option>Draft</option><option>Scheduled</option></select></div>
              <div class="mb-3"><label class="form-label">Publish Date</label><input type="date" name="date" class="form-control" id="date" required></div>
              <div class="mb-3"><label class="form-label">Author</label><select name="author" class="form-select"><option>Imran Hossain</option><option>Nadia Rahman</option><option>Rafi Karim</option><option>Emily Chen</option></select></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="featured" id="feat"><label class="form-check-label" for="feat">Featured post</label></div>
              <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="comm" checked><label class="form-check-label" for="comm">Allow comments</label></div>

              <div class="d-none mb-3" id="publishProgress">
                <div class="small mb-1" id="publishStage">Validating...</div>
                <div class="progress" style="height:8px"><div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" id="publishBar" style="width:0%"></div></div>
              </div>

              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary" id="publishBtn" data-loading-text="Publishing..."><i class="bi bi-send me-1"></i>Publish Post</button>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-outline-secondary flex-fill" id="draftBtn" data-loading-text="Saving..."><i class="bi bi-save me-1"></i>Save Draft</button>
                  <button type="button" class="btn btn-outline-info flex-fill" id="previewBtn"><i class="bi bi-eye me-1"></i>Preview</button>
                </div>
                <button type="reset" class="btn btn-link text-danger btn-sm" id="resetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset form</button>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><i class="bi bi-3-circle text-primary me-2"></i>Category &amp; Tags</div>
            <div class="card-body">
              <label class="form-label">Category <span class="text-danger">*</span></label>
              <select name="category" class="form-select track mb-1" required><option value="">Select category...</option><option>Asia</option><option>Europe</option><option>Adventure</option><option>Food</option><option>Travel Tips</option></select>
              <div class="invalid-feedback">Please choose a category.</div>
              <label class="form-label mt-3">Tags</label>
              <div class="input-group"><input class="form-control" id="tagInput" placeholder="Type and press Enter"><button type="button" class="btn btn-outline-primary" id="addTag"><i class="bi bi-plus"></i></button></div>
              <div class="mt-2" id="tagList"></div>
              <label class="form-label mt-3">Region</label>
              <div class="d-flex flex-wrap gap-2">
                <input type="radio" class="btn-check" name="region" id="r1" value="Domestic" checked><label class="btn btn-sm btn-outline-primary" for="r1">Domestic</label>
                <input type="radio" class="btn-check" name="region" id="r2" value="International"><label class="btn btn-sm btn-outline-primary" for="r2">International</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </main>
</div>

<!-- Preview modal -->
<div class="modal fade" id="previewModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content border-0 rounded-4"><div class="modal-header"><h5 class="modal-title">Preview</h5><button class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body" id="previewBody"></div></div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/admin.js"></script>
<script>
  const form = document.getElementById('postForm');
  const editor = document.getElementById('editor');
  const $ = id => document.getElementById(id);
  let tags = [], imageData = null;
  $('date').valueAsDate = new Date();

  // Toolbar
  document.querySelectorAll('[data-cmd]').forEach(b => b.addEventListener('click', () => { document.execCommand(b.dataset.cmd); editor.focus(); }));

  // Slug, counters, completion
  form.elements.title.addEventListener('input', () => $('slug').value = form.elements.title.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''));
  $('excerpt').addEventListener('input', e => $('excerptCount').textContent = e.target.value.length);

  function updateProgress() {
    const words = editor.innerText.trim().split(/\s+/).filter(Boolean).length;
    $('wordCount').textContent = words;
    $('readTime').textContent = Math.max(1, Math.ceil(words / 200));
    const checks = [form.elements.title.value.length >= 5, form.elements.excerpt.value.length > 0, words > 0, !!imageData, !!form.elements.category.value, tags.length > 0, !!form.elements.metaTitle.value, !!form.elements.metaDesc.value];
    const pct = Math.round(checks.filter(Boolean).length / checks.length * 100);
    $('completeBar').style.width = pct + '%';
    $('completePct').textContent = pct + '%';
    $('completeBar').classList.toggle('bg-success', pct === 100);
    const steps = [checks[0] && checks[2], checks[3], checks[4], checks[6] && checks[7]];
    const firstOpen = steps.indexOf(false);
    document.querySelectorAll('.step').forEach((s, i) => { s.classList.toggle('done', steps[i]); s.classList.toggle('active', i === firstOpen); });
    // SEO score
    let seo = 0;
    if (form.elements.metaTitle.value.length >= 30) seo += 30; else if (form.elements.metaTitle.value) seo += 15;
    if (form.elements.metaDesc.value.length >= 100) seo += 30; else if (form.elements.metaDesc.value) seo += 15;
    if (words >= 300) seo += 25; else if (words > 50) seo += 10;
    if (imageData) seo += 15;
    $('seoScore').textContent = seo + '/100';
    $('seoBar').style.width = seo + '%';
    $('seoBar').className = 'progress-bar ' + (seo >= 70 ? 'bg-success' : seo >= 40 ? 'bg-warning' : 'bg-danger');
  }
  form.addEventListener('input', updateProgress);
  form.addEventListener('change', updateProgress);
  editor.addEventListener('input', updateProgress);

  // Tags
  function renderTags() {
    $('tagList').innerHTML = tags.map((t, i) => `<span class="badge bg-primary-subtle text-primary me-1 mb-1 p-2">#${esc(t)} <i class="bi bi-x ms-1" role="button" data-i="${i}"></i></span>`).join('');
    updateProgress();
  }
  function addTag() { const v = $('tagInput').value.trim(); if (v && !tags.includes(v)) tags.push(v); $('tagInput').value = ''; renderTags(); }
  $('addTag').addEventListener('click', addTag);
  $('tagInput').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); addTag(); } });
  $('tagList').addEventListener('click', e => { if (e.target.dataset.i) { tags.splice(+e.target.dataset.i, 1); renderTags(); } });

  // Image upload with progress bar (simulated upload)
  const drop = $('dropZone');
  ['dragover', 'dragenter'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('drag'); }));
  ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.remove('drag'); }));
  drop.addEventListener('drop', e => e.dataTransfer.files[0] && handleFile(e.dataTransfer.files[0]));
  $('fileInput').addEventListener('change', e => e.target.files[0] && handleFile(e.target.files[0]));

  function handleFile(file) {
    if (!file.type.startsWith('image/')) return toast('Please choose an image file', 'warning');
    if (file.size > 5 * 1024 * 1024) return toast('Image must be under 5MB', 'warning');
    $('uploadBox').classList.remove('d-none'); $('preview').classList.add('d-none');
    $('fileName').textContent = file.name;
    const bar = $('uploadBar'); bar.classList.add('progress-bar-animated');
    let p = 0;
    const t = setInterval(() => {
      p = Math.min(100, p + Math.random() * 18);
      bar.style.width = p + '%'; $('uploadPct').textContent = Math.round(p) + '%';
      if (p >= 100) {
        clearInterval(t); bar.classList.remove('progress-bar-animated');
        const r = new FileReader();
        r.onload = () => { imageData = r.result; $('preview').src = imageData; $('preview').classList.remove('d-none'); updateProgress(); toast('Image uploaded'); };
        r.readAsDataURL(file);
      }
    }, 150);
  }
  $('removeImg').addEventListener('click', () => { imageData = null; $('uploadBox').classList.add('d-none'); $('fileInput').value = ''; updateProgress(); });

  // Save post into the same list used by posts.html
  function savePost(status) {
    const posts = JSON.parse(localStorage.getItem('wl_posts') || 'null') || SEED_POSTS;
    posts.unshift({
      id: Date.now(), title: form.elements.title.value, author: form.elements.author.value, category: form.elements.category.value || 'Travel Tips',
      status, date: form.elements.date.value, image: form.elements.title.value.split(' ')[0].toLowerCase() || 'travel', views: 0,
      featured: form.elements.featured.checked, excerpt: form.elements.excerpt.value, tags
    });
    localStorage.setItem('wl_posts', JSON.stringify(posts));
  }

  // Publish with multi-stage progress bar
  form.addEventListener('submit', e => {
    e.preventDefault();
    const empty = !editor.innerText.trim();
    $('editorError').classList.toggle('d-none', !empty);
    if (!form.checkValidity() || empty) { form.classList.add('was-validated'); toast('Please fix the highlighted fields', 'danger'); return; }
    const btn = $('publishBtn'); btnLoading(btn, true);
    const stages = ['Validating content...', 'Optimising images...', 'Generating SEO tags...', 'Publishing...', 'Done!'];
    $('publishProgress').classList.remove('d-none');
    let i = 0;
    const t = setInterval(() => {
      $('publishStage').textContent = stages[i];
      $('publishBar').style.width = ((i + 1) / stages.length * 100) + '%';
      if (++i === stages.length) {
        clearInterval(t);
        savePost(form.elements.status.value);
        btnLoading(btn, false);
        toast('Post published successfully!');
        setTimeout(() => location.href = 'posts.html', 1200);
      }
    }, 600);
  });

  $('draftBtn').addEventListener('click', function () {
    if (!form.elements.title.value.trim()) { toast('Add a title before saving a draft', 'warning'); form.elements.title.focus(); return; }
    btnLoading(this, true);
    setTimeout(() => { savePost('Draft'); btnLoading(this, false); toast('Draft saved', 'info'); }, 800);
  });

  $('previewBtn').addEventListener('click', () => {
    $('previewBody').innerHTML = `${imageData ? `<img src="${imageData}" class="img-fluid rounded-3 mb-3" alt="">` : ''}
      <span class="badge bg-primary-subtle text-primary">${esc(form.elements.category.value || 'Uncategorised')}</span>
      <h2 class="mt-2">${esc(form.elements.title.value || 'Untitled post')}</h2>
      <p class="text-muted">${esc(form.elements.author.value)} · ${esc(form.elements.date.value)}</p>
      <p class="lead">${esc(form.elements.excerpt.value)}</p>
      <div>${editor.innerHTML}</div>
      <div class="mt-3">${tags.map(t => `<span class="badge bg-light text-dark me-1">#${esc(t)}</span>`).join('')}</div>`;
    bootstrap.Modal.getOrCreateInstance('#previewModal').show();
  });

  $('resetBtn').addEventListener('click', () => {
    setTimeout(() => { editor.innerHTML = ''; tags = []; renderTags(); imageData = null; $('uploadBox').classList.add('d-none'); form.classList.remove('was-validated'); $('date').valueAsDate = new Date(); updateProgress(); });
  });

  updateProgress();
</script>
</body>
</html>
