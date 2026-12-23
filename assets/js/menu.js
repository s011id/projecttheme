document.addEventListener('DOMContentLoaded', () => {
  const header = document.querySelector('#masthead.site-header');
  const navigation = document.querySelector('#site-navigation');
  const toggle = navigation?.querySelector('.menu-toggle');
  const toggleLabel = toggle?.querySelector('.menu-toggle-label');
  const menu = navigation?.querySelector('.main-menu-container');
  const backdrop = navigation?.querySelector('.menu-backdrop');
  const mobileQuery = window.matchMedia('(max-width: 767px)');

  const updateScrollState = () => {
    const isScrolled = window.scrollY > 40;
    header?.classList.toggle('is-scrolled', isScrolled);
    document.body.classList.toggle('is-scrolled', isScrolled);
  };

  window.addEventListener('scroll', updateScrollState, { passive: true });
  updateScrollState();

  if (!navigation || !toggle || !menu) {
    window.addEventListener('resize', updateScrollState);
    return;
  }

  const setMenuState = (isOpen) => {
    navigation.classList.toggle('is-open', isOpen);
    header?.classList.toggle('is-menu-open', isOpen);
    document.body.classList.toggle('is-menu-open', isOpen);
    toggle.setAttribute('aria-expanded', String(isOpen));
    const label = isOpen ? 'Close menu' : 'Open menu';
    toggle.setAttribute('aria-label', label);
    if (toggleLabel) {
      toggleLabel.textContent = label;
    }
  };

  const closeMenu = () => {
    if (!navigation.classList.contains('is-open')) {
      return;
    }
    setMenuState(false);
  };

  toggle.addEventListener('click', () => {
    const nextOpen = !navigation.classList.contains('is-open');
    setMenuState(nextOpen);
  });

  backdrop?.addEventListener('click', closeMenu);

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

  window.addEventListener('resize', () => {
    if (!mobileQuery.matches) {
      closeMenu();
    }
    updateScrollState();
  });
});
