// Interaksi ringan untuk navigasi responsif Literasi Ceria (Vanilla JS)
document.addEventListener('DOMContentLoaded', () => {
  const menuBtn = document.getElementById('lc-menu-btn');
  const navMenu = document.getElementById('lc-nav');

  if (menuBtn && navMenu) {
    menuBtn.addEventListener('click', () => {
      const open = navMenu.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
});
