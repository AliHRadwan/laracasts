import './style.css';

const navToggle = document.getElementById('nav-toggle');
const mobileNav = document.getElementById('mobile-nav');

if (navToggle && mobileNav) {
  function setNavOpen(isOpen) {
    navToggle.setAttribute('aria-expanded', String(isOpen));
    mobileNav.hidden = !isOpen;
  }

  navToggle.addEventListener('click', () => {
    setNavOpen(navToggle.getAttribute('aria-expanded') !== 'true');
  });

  document.addEventListener('keydown', (keyboardEvent) => {
    if (keyboardEvent.key === 'Escape' && !mobileNav.hidden) {
      setNavOpen(false);
      navToggle.focus();
    }
  });
}