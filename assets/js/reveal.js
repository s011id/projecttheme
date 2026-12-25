/**
 * Site-wide subtle gallery fade-in reveal (pure opacity 0 -> 1, 0.9s ease, one-shot).
 * Progressive enhancement: never hides content if reduced motion is preferred
 * or IntersectionObserver is unavailable, and never touches element transforms.
 */

const REVEAL_SELECTORS = [
  // Hero titles (cover background photography remains solid opacity: 1)
  '.main-pages-desktop__content',
  '.home-desktop__content',
  '.workshops__content',
  '.open-atelier__content',
  // Home
  '.introduction__content',
  '.activities__image-wrap',
  '.activities__content',
  '.short-workshops__media',
  '.short-workshops__content',
  '.made-in-ratelier__title',
  '.paintings-collection__artwork',
  '.paintings-collection__quote',
  // Workshops
  '.intro-to-workshop__quote-wrap',
  '.intro-to-workshop__disclaimer',
  '.foundations-oil__title',
  '.foundations-oil__artwork',
  '.foundations-oil__details',
  '.chiaroscuro__title',
  '.chiaroscuro__artwork',
  '.chiaroscuro__details',
  '.watercolor__title',
  '.watercolor__artwork',
  '.watercolor__details',
  '.life-drawing__title',
  '.life-drawing__hero',
  '.life-drawing__secondary',
  '.life-drawing__details',
  // Open Atelier
  '.the-process__title',
  '.the-process__image',
  '.the-process__step',
  '.tiers__title',
  '.tiers__image',
  '.tiers__item',
  // About
  '.about-quote',
  '.who-are-we__title',
  '.who-are-we__description',
  '.about-us__title',
  '.maxina__image',
  '.maxina__details',
  '.max__image',
  '.max__details',
  '.funny-image__photo',
  '.funny-image__caption',
  '.ratelier-information__title',
  '.ratelier-information__details',
  // Sign In
  '.sign-in__heading-column',
  '.sign-in__form-wrap',
  // Footer
  '.footer-inner > *',
  '.footer-bottom',
];

const EXCLUDED_ANCESTORS =
  '#masthead, .site-header, .ratelier-page-brush-canvas, .ratelier-brush-layer, .lines_separator';

function isExcluded(el) {
  if (!el || el.nodeType !== 1) return true;
  if (el.closest(EXCLUDED_ANCESTORS)) return true;
  const style = window.getComputedStyle(el);
  if (style.display === 'none' || style.visibility === 'hidden') return true;
  return false;
}

function collectTargets() {
  const rawNodes = document.querySelectorAll(REVEAL_SELECTORS.join(', '));
  const expanded = [];

  rawNodes.forEach((node) => {
    if (isExcluded(node)) return;
    if (window.getComputedStyle(node).display === 'contents') {
      Array.from(node.children).forEach((child) => {
        if (!isExcluded(child)) expanded.push(child);
      });
    } else {
      expanded.push(node);
    }
  });

  const targetSet = new Set(expanded);
  const targets = [];

  expanded.forEach((el) => {
    if (targets.includes(el)) return;
    let parent = el.parentElement;
    while (parent) {
      if (targetSet.has(parent)) return;
      parent = parent.parentElement;
    }
    targets.push(el);
  });

  return targets;
}

function initGalleryReveal() {
  if (typeof window === 'undefined' || typeof document === 'undefined') return;

  const reducedMotionQuery =
    typeof window.matchMedia === 'function'
      ? window.matchMedia('(prefers-reduced-motion: reduce)')
      : null;

  if (
    (reducedMotionQuery && reducedMotionQuery.matches) ||
    !('IntersectionObserver' in window)
  ) {
    return;
  }

  const targets = collectTargets();
  if (!targets.length) return;

  const pending = new Set(targets);
  let observer = null;

  const revealElement = (el, delayMs) => {
    if (!pending.has(el)) return;
    pending.delete(el);
    el.style.setProperty('--reveal-delay', `${delayMs}ms`);
    el.setAttribute('data-reveal', 'visible');
    if (observer) {
      observer.unobserve(el);
    }
  };

  const revealAllImmediately = () => {
    Array.from(pending).forEach((el) => revealElement(el, 0));
    if (observer) {
      observer.disconnect();
      observer = null;
    }
  };

  targets.forEach((el) => {
    el.setAttribute('data-reveal', 'pending');
  });

  document.documentElement.classList.add('js-reveal-ready');

  const vh = window.innerHeight || document.documentElement.clientHeight;
  const initialVisible = [];
  const toObserve = [];

  targets.forEach((el) => {
    const rect = el.getBoundingClientRect();
    if (rect.bottom <= 0) {
      revealElement(el, 0);
    } else if (rect.top < vh * 0.96 && rect.bottom > 0) {
      initialVisible.push({ el, top: rect.top, left: rect.left });
    } else {
      toObserve.push(el);
    }
  });

  if (initialVisible.length) {
    initialVisible.sort((a, b) => a.top - b.top || a.left - b.left);
    window.requestAnimationFrame(() => {
      window.requestAnimationFrame(() => {
        initialVisible.forEach(({ el }, idx) => {
          revealElement(el, Math.min(idx * 40, 240));
        });
      });
    });
  }

  if (toObserve.length) {
    observer = new IntersectionObserver(
      (entries) => {
        const entering = entries
          .filter((entry) => entry.isIntersecting && pending.has(entry.target))
          .map((entry) => ({
            el: entry.target,
            top: entry.boundingClientRect.top,
            left: entry.boundingClientRect.left,
          }))
          .sort((a, b) => a.top - b.top || a.left - b.left);

        entering.forEach(({ el }, idx) => {
          revealElement(el, Math.min(idx * 45, 270));
        });
      },
      {
        threshold: 0.05,
        rootMargin: '0px 0px -24px 0px',
      }
    );

    toObserve.forEach((el) => observer.observe(el));
  }

  let sweepScheduled = false;
  const runViewportSweep = () => {
    sweepScheduled = false;
    if (!pending.size) return;

    const currentVh = window.innerHeight || document.documentElement.clientHeight;
    const atPageBottom =
      window.scrollY + currentVh >= document.documentElement.scrollHeight - 4;

    const passed = [];
    const inView = [];

    pending.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.bottom <= 0) {
        passed.push(el);
      } else if (rect.top < currentVh && (rect.bottom > 0 || atPageBottom)) {
        inView.push({ el, top: rect.top, left: rect.left });
      }
    });

    passed.forEach((el) => revealElement(el, 0));

    if (inView.length) {
      inView.sort((a, b) => a.top - b.top || a.left - b.left);
      inView.forEach(({ el }, idx) => {
        revealElement(el, Math.min(idx * 45, 270));
      });
    }
  };

  const scheduleSweep = () => {
    if (sweepScheduled || !pending.size) return;
    sweepScheduled = true;
    window.requestAnimationFrame(runViewportSweep);
  };

  window.addEventListener('scroll', scheduleSweep, { passive: true });
  window.addEventListener('hashchange', scheduleSweep, { passive: true });
  window.addEventListener('resize', scheduleSweep, { passive: true });
  window.addEventListener('load', scheduleSweep, { passive: true });

  if (reducedMotionQuery && typeof reducedMotionQuery.addEventListener === 'function') {
    reducedMotionQuery.addEventListener('change', (event) => {
      if (event.matches) {
        revealAllImmediately();
      }
    });
  }
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initGalleryReveal);
} else {
  initGalleryReveal();
}
