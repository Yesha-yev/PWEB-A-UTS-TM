function showToast(message, opts = {}) {
  const container = document.getElementById('toastContainer');
  if (!container) return;
  const div = document.createElement('div');
  div.className = `toast align-items-center ${opts.type === 'error' ? 'bg-danger text-white' : 'bg-white'}`;
  div.setAttribute('role','alert');
  div.setAttribute('aria-live','assertive');
  div.setAttribute('aria-atomic','true');
  div.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
  container.appendChild(div);
  const bs = new bootstrap.Toast(div, { delay: opts.delay || 3000 });
  bs.show();
  div.addEventListener('hidden.bs.toast', () => div.remove());
}

function onScrollReveal() {
  document.querySelectorAll('.reveal').forEach(el => {
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight - 80) el.classList.add('active');
  });
}
window.addEventListener('scroll', onScrollReveal);
window.addEventListener('load', onScrollReveal);

function initCardSearch(inputSelector, cardSelector) {
  const input = document.querySelector(inputSelector);
  if (!input) return;
  input.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    document.querySelectorAll(cardSelector).forEach(c => {
      const text = (c.dataset.search || '').toLowerCase();
      c.style.display = text.includes(q) ? '' : 'none';
    });
  });
}
document.addEventListener('DOMContentLoaded', () => {
  initCardSearch('#searchUmkm', '.card-umkm');
  initCardSearch('#searchProduk', '.card-product');
});
