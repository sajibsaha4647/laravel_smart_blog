// Navbar background on scroll + back-to-top + reading progress
const nav = document.querySelector('.navbar');
const topBtn = document.getElementById('backToTop');
const progress = document.querySelector('.reading-progress');

function onScroll() {
  const y = window.scrollY;
  if (nav && nav.classList.contains('navbar-transparent')) nav.classList.toggle('scrolled', y > 60);
  if (topBtn) topBtn.style.display = y > 400 ? 'block' : 'none';
  if (progress) {
    const h = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
  }
}
window.addEventListener('scroll', onScroll);
onScroll();
if (topBtn) topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

// Simple form handlers (front-end demo only)
document.querySelectorAll('form.needs-validation').forEach(form => {
  form.addEventListener('submit', e => {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      return;
    }
    const alert = form.querySelector('.form-success');
    if (alert) alert.classList.remove('d-none');
    form.reset();
    form.classList.remove('was-validated');
  });
});

// Animated counters
document.querySelectorAll('[data-count]').forEach(el => {
  const target = +el.dataset.count;
  const obs = new IntersectionObserver(entries => {
    if (!entries[0].isIntersecting) return;
    let cur = 0;
    const step = Math.max(1, Math.ceil(target / 60));
    const t = setInterval(() => {
      cur = Math.min(target, cur + step);
      el.textContent = cur.toLocaleString() + (el.dataset.suffix || '');
      if (cur >= target) clearInterval(t);
    }, 25);
    obs.disconnect();
  });
  obs.observe(el);
});
