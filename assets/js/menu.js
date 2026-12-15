document.addEventListener('DOMContentLoaded', () => {
  const header = document.querySelector('#masthead.site-header');
  const navigation = document.querySelector('#site-navigation');
  const toggle = navigation?.querySelector('.menu-toggle');
  const menu = navigation?.querySelector('.main-menu-container');

  if (!navigation || !toggle || !menu) {
    return;
  }

  const mobileQuery = window.matchMedia('(max-width: 767px)');

  const updateScrollState = () => {
    if (!header) {
      return;
    }

    if (mobileQuery.matches && window.scrollY > 40) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  };

  const closeMenu = () => {
    navigation.classList.remove('is-open');
    header?.classList.remove('is-menu-open');
    toggle.setAttribute('aria-expanded', 'false');
  };

  toggle.addEventListener('click', () => {
    const isOpen = navigation.classList.toggle('is-open');
    header?.classList.toggle('is-menu-open', isOpen);
    toggle.setAttribute('aria-expanded', String(isOpen));
  });

  menu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('click', (event) => {
    if (!navigation.classList.contains('is-open')) {
      return;
    }
    if (header && !header.contains(event.target)) {
      closeMenu();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && navigation.classList.contains('is-open')) {
      closeMenu();
      toggle.focus();
    }
  });

  window.addEventListener('scroll', updateScrollState, { passive: true });
  window.addEventListener('resize', () => {
    if (!mobileQuery.matches) {
      closeMenu();
    }
    updateScrollState();
  });

  updateScrollState();
});
