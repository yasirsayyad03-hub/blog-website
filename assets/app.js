document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.nav-links');
  if (toggle && nav) toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
  });
  document.querySelectorAll('[data-confirm]').forEach(form => form.addEventListener('submit', e => {
    if (!confirm(form.dataset.confirm || 'Are you sure?')) e.preventDefault();
  }));
});


// Show a local preview before a featured image is uploaded.
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('featured_image');
    const preview = document.getElementById('image-preview');
    if (!input || !preview) return;
    let currentUrl = null;
    input.addEventListener('change', () => {
        if (currentUrl) URL.revokeObjectURL(currentUrl);
        const file = input.files && input.files[0];
        if (!file) {
            preview.removeAttribute('src');
            preview.hidden = true;
            return;
        }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 3 * 1024 * 1024) {
            input.value = '';
            preview.hidden = true;
            alert('Choose a JPG, PNG or WEBP image smaller than 3 MB.');
            return;
        }
        currentUrl = URL.createObjectURL(file);
        preview.src = currentUrl;
        preview.hidden = false;
    });
});
