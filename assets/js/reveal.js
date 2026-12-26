/**
 * Site-wide subtle gallery fade-in reveal (pure opacity 0 -> 1, 0.9s ease, one-shot).
 * Progressive enhancement: never hides content if reduced motion is preferred
 * or IntersectionObserver is unavailable, never touches element transforms,
 * never animates brushstrokes, pre-decodes nearby lazy images ahead of reveal,
 * and cleans up scroll/resize listeners once all targets have revealed.
 */

const REVEAL_SELECTORS = [
  // Opening covers/heroes and Sign In stay immediately visible (zero load blink/flashbang)
  // Home (2nd+ subpages)
  '.introduction__content',
  '.activities__image-wrap',
  '.activities__content',
  '.short-workshops__media',
  '.short-workshops__content',
  '.short-workshops__footer-cta',
  '.made-in-ratelier__title',
  '.paintings-collection__artwork',
  '.paintings-collection__quote',
  '.paintings-collection__cta',
  // Workshops (2nd+ subpages)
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
  // Open Atelier (2nd+ subpages)
  '.the-process__title',
  '.the-process__image',
  '.the-process__step',
  '.tiers__title',
  '.tiers__image',
  '.tiers__item',
  // About (2nd+ subpages — opening .about-quote stays static)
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
  // Submit Artwork (2nd+ subpages — opening .submit-cover stays static)
  '.submit-intro__statement',
  '.submit-intro__disclaimer',
  '.submit-page__upload',
  '.submit-page__form-col',
  // Footer
  '.footer-inner > *',
  '.footer-bottom',
];

const EXCLUDED_ANCESTORS =
  '#masthead, .site-header, .ratelier-page-brush-canvas, .ratelier-monumental, .ratelier-brush-layer, .ratelier-brush, .lines_separator';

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

function preDecodeImage(img) {
  if (!img || img.dataset.ratelierPredecoded === '1') return;
  if (img.closest(EXCLUDED_ANCESTORS)) return;
  img.dataset.ratelierPredecoded = '1';
  if (img.loading === 'lazy') {
    img.loading = 'eager';
  }
  if (typeof img.decode === 'function') {
    img.decode().catch(() => {});
  }
}

function initImageLookahead() {
  if (!('IntersectionObserver' in window)) return null;

  const lazyImgs = Array.from(document.querySelectorAll('img')).filter((img) => {
    if (img.closest(EXCLUDED_ANCESTORS)) return false;
    return img.hasAttribute('src') && img.getAttribute('src');
  });

  if (!lazyImgs.length) return null;

  const decodeObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        preDecodeImage(entry.target);
        decodeObserver.unobserve(entry.target);
      });
    },
    {
      rootMargin: '300px 0px 300px 0px',
      threshold: 0,
    }
  );

  lazyImgs.forEach((img) => decodeObserver.observe(img));
  return decodeObserver;
}

function initGalleryReveal() {
  if (typeof window === 'undefined' || typeof document === 'undefined') return;

  // Eagerly decode static background brushstrokes into GPU memory on page entry
  // (zero opacity/transform animation — ensures they already exist before scrolling).
  document.querySelectorAll('.ratelier-monumental, .ratelier-brush').forEach((img) => {
    if (typeof img.decode === 'function') {
      img.decode().catch(() => {});
    }
  });

  const decodeObserver = initImageLookahead();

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

  const vh = window.innerHeight || document.documentElement.clientHeight;
  const toObserve = [];

  // Only arm elements strictly BELOW the initial viewport fold so above-the-fold
  // content never blinks 1 -> 0 -> 1 on page load or refresh.
  targets.forEach((el) => {
    const rect = el.getBoundingClientRect();
    if (rect.top >= vh * 0.96) {
      toObserve.push(el);
    }
  });

  if (!toObserve.length) return;

  const pending = new Set(toObserve);
  let observer = null;
  let sweepScheduled = false;
  let listenersActive = true;

  const teardownListeners = () => {
    if (!listenersActive) return;
    listenersActive = false;
    window.removeEventListener('scroll', scheduleSweep);
    window.removeEventListener('hashchange', scheduleSweep);
    window.removeEventListener('resize', scheduleSweep);
    window.removeEventListener('load', scheduleSweep);
    if (observer) {
      observer.disconnect();
      observer = null;
    }
  };

  const revealElement = (el, delayMs) => {
    if (!pending.has(el)) return;
    pending.delete(el);
    el.style.setProperty('--reveal-delay', `${delayMs}ms`);
    el.setAttribute('data-reveal', 'visible');
    if (observer) {
      observer.unobserve(el);
    }
    if (pending.size === 0) {
      teardownListeners();
      if (decodeObserver) {
        decodeObserver.disconnect();
      }
    }
  };

  const revealAllImmediately = () => {
    Array.from(pending).forEach((el) => revealElement(el, 0));
    teardownListeners();
  };

  toObserve.forEach((el) => {
    el.setAttribute('data-reveal', 'pending');
  });

  document.documentElement.classList.add('js-reveal-ready');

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

  const runViewportSweep = () => {
    sweepScheduled = false;
    if (!pending.size) {
      teardownListeners();
      return;
    }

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

  function scheduleSweep() {
    if (sweepScheduled || !pending.size) return;
    sweepScheduled = true;
    window.requestAnimationFrame(runViewportSweep);
  }

  if (pending.size > 0) {
    window.addEventListener('scroll', scheduleSweep, { passive: true });
    window.addEventListener('hashchange', scheduleSweep, { passive: true });
    window.addEventListener('resize', scheduleSweep, { passive: true });
    window.addEventListener('load', scheduleSweep, { passive: true });
  } else {
    teardownListeners();
  }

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
