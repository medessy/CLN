document.addEventListener('DOMContentLoaded', () => {
  const toggler = document.querySelector('[data-theme-toggle]');
  if (toggler) {
    toggler.addEventListener('click', async () => {
      const current = document.documentElement.getAttribute('data-theme') || 'light';
      const next = current === 'light' ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', next);
    });
  }
});
