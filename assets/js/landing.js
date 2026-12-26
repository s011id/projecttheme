/**
 * Isolated kinetic marquee controller for the Ratelier starting page (/).
 * Smooth frame-rate-independent translate3d infinite loop with exponential
 * velocity braking on hover/focus (tau = 0.22s stop, tau = 0.32s resume).
 */
(function () {
  'use strict';

  function initKineticLanding() {
    var rowEls = Array.prototype.slice.call(document.querySelectorAll('.landing__row'));
    if (!rowEls.length) {
      return;
    }

    var reducedQuery =
      typeof window.matchMedia === 'function'
        ? window.matchMedia('(prefers-reduced-motion: reduce)')
        : null;
    var isReduced = Boolean(reducedQuery && reducedQuery.matches);

    var fineHoverQuery =
      typeof window.matchMedia === 'function'
        ? window.matchMedia('(hover: hover) and (pointer: fine)')
        : null;
    var canHover = Boolean(fineHoverQuery && fineHoverQuery.matches);

    var decodedCount = 0;

    function decodeHoverImage(img) {
      if (!img || img.getAttribute('data-hover-decoded') === '1') return;
      img.setAttribute('data-hover-decoded', '1');
      if (typeof img.decode === 'function') {
        img.decode().then(
          function () {
            decodedCount += 1;
          },
          function () {}
        );
      } else {
        decodedCount += 1;
      }
    }

    function hydrateContainerImages(root) {
      if (!canHover || !root) return;
      var imgs = root.querySelectorAll('img[data-hover-src]');
      for (var i = 0; i < imgs.length; i++) {
        var img = imgs[i];
        var nextSrc = img.getAttribute('data-hover-src');
        if (nextSrc && !img.getAttribute('src')) {
          img.setAttribute('src', nextSrc);
        }
        if (img.getAttribute('src')) {
          decodeHoverImage(img);
        }
      }
    }

    function scheduleDesktopHoverHydration() {
      if (!canHover) return;
      var run = function () {
        hydrateContainerImages(document);
      };
      if (document.readyState === 'complete') {
        if (typeof window.requestIdleCallback === 'function') {
          window.requestIdleCallback(run, { timeout: 600 });
        } else {
          window.setTimeout(run, 120);
        }
      } else {
        window.addEventListener(
          'load',
          function () {
            if (typeof window.requestIdleCallback === 'function') {
              window.requestIdleCallback(run, { timeout: 600 });
            } else {
              window.setTimeout(run, 120);
            }
          },
          { once: true, passive: true }
        );
      }
    }

    var rows = rowEls
      .map(function (el) {
        var track = el.querySelector('.landing__track');
        var group = track ? track.querySelector('.landing__group') : null;
        if (!track || !group) {
          return null;
        }

        var dir = parseFloat(el.getAttribute('data-direction')) < 0 ? -1 : 1;
        var baseSpeed = Math.max(10, parseFloat(el.getAttribute('data-speed')) || 36);
        var initPx = parseFloat(el.getAttribute('data-init-px'));
        var initialPhase = parseFloat(el.getAttribute('data-offset')) || 0;

        var state = {
          el: el,
          track: track,
          group: group,
          dir: dir,
          baseSpeed: baseSpeed,
          currentSpeed: isReduced ? 0 : baseSpeed,
          targetSpeed: isReduced ? 0 : baseSpeed,
          groupWidth: 0,
          offset: 0,
          initPx: isNaN(initPx) ? null : initPx,
          phase: initialPhase,
          hovered: false,
          focused: false,
          initialized: false,
        };

        var updateTarget = function () {
          if (isReduced) {
            state.targetSpeed = 0;
            state.currentSpeed = 0;
            return;
          }
          state.targetSpeed = state.hovered || state.focused ? 0 : state.baseSpeed;
        };

        el.addEventListener('pointerenter', function (e) {
          if (e.pointerType === 'touch') return;
          hydrateContainerImages(el);
          state.hovered = true;
          updateTarget();
        });

        el.addEventListener('pointerleave', function () {
          state.hovered = false;
          updateTarget();
        });

        el.addEventListener('focusin', function () {
          hydrateContainerImages(el);
          state.focused = true;
          updateTarget();
        });

        el.addEventListener('focusout', function () {
          state.focused = false;
          updateTarget();
        });

        state.updateTarget = updateTarget;
        return state;
      })
      .filter(Boolean);

    function wrapOffset(offset, width) {
      if (width <= 0) return 0;
      var wrapped = offset % width;
      if (wrapped > 0) wrapped -= width;
      if (wrapped <= -width) wrapped += width;
      return wrapped;
    }

    function ensureClones(state, vw) {
      var width = state.group.getBoundingClientRect().width;
      if (!width || width < 1) return;

      var requiredCopies = Math.max(2, Math.ceil((vw * 1.2) / width) + 1);
      var existing = state.track.querySelectorAll('.landing__group').length;

      for (var i = existing; i < requiredCopies; i++) {
        var clone = state.group.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        state.track.appendChild(clone);
      }

      if (!state.initialized) {
        state.groupWidth = width;
        state.offset =
          state.initPx !== null
            ? wrapOffset(-state.initPx, width)
            : wrapOffset(-(state.phase * width), width);
        state.initialized = true;
      } else if (Math.abs(width - state.groupWidth) > 0.5) {
        var prevPhase = state.groupWidth > 0 ? -state.offset / state.groupWidth : state.phase;
        state.groupWidth = width;
        state.offset = wrapOffset(-(prevPhase * width), width);
      }

      state.track.style.transform = 'translate3d(' + state.offset.toFixed(3) + 'px, 0, 0)';
    }

    function measureAll() {
      var vw = window.innerWidth || document.documentElement.clientWidth || 1440;
      for (var i = 0; i < rows.length; i++) {
        ensureClones(rows[i], vw);
      }
    }

    var rafId = 0;
    var lastTime = 0;

    function tick(now) {
      if (isReduced) {
        rafId = 0;
        return;
      }

      if (!lastTime) {
        lastTime = now;
      }

      var dt = Math.min(Math.max((now - lastTime) / 1000, 0), 0.05);
      lastTime = now;

      for (var i = 0; i < rows.length; i++) {
        var s = rows[i];
        if (s.groupWidth <= 0) continue;

        var tau = s.targetSpeed === 0 ? 0.22 : 0.32;
        var alpha = 1 - Math.exp(-dt / tau);
        s.currentSpeed += (s.targetSpeed - s.currentSpeed) * alpha;

        if (s.targetSpeed === 0 && s.currentSpeed < 0.08) {
          s.currentSpeed = 0;
        } else if (s.targetSpeed > 0 && Math.abs(s.targetSpeed - s.currentSpeed) < 0.08) {
          s.currentSpeed = s.targetSpeed;
        }

        if (s.currentSpeed > 0) {
          s.offset = wrapOffset(s.offset + s.dir * s.currentSpeed * dt, s.groupWidth);
          s.track.style.transform = 'translate3d(' + s.offset.toFixed(3) + 'px, 0, 0)';
        }
      }

      rafId = window.requestAnimationFrame(tick);
    }

    function startLoop() {
      if (isReduced || rafId) return;
      lastTime = 0;
      rafId = window.requestAnimationFrame(tick);
    }

    measureAll();
    scheduleDesktopHoverHydration();
    if (!isReduced) {
      startLoop();
    }

    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(measureAll);
    }

    window.addEventListener('load', measureAll, { passive: true });
    window.addEventListener('resize', measureAll, { passive: true });

    if (typeof ResizeObserver === 'function') {
      var ro = new ResizeObserver(function () {
        measureAll();
      });
      for (var i = 0; i < rows.length; i++) {
        ro.observe(rows[i].group);
      }
    }

    document.addEventListener('visibilitychange', function () {
      if (!document.hidden) {
        lastTime = 0;
      }
    });

    if (reducedQuery && typeof reducedQuery.addEventListener === 'function') {
      reducedQuery.addEventListener('change', function (event) {
        isReduced = Boolean(event.matches);
        for (var j = 0; j < rows.length; j++) {
          rows[j].updateTarget();
        }
        if (isReduced && rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = 0;
        } else if (!isReduced) {
          startLoop();
        }
      });
    }

    window.__ratelierHoverDecoded = function () {
      return decodedCount;
    };

    window.__ratelierLandingState = function () {
      return rows.map(function (s) {
        return {
          label: s.el.getAttribute('aria-label'),
          href: s.el.getAttribute('href'),
          dir: s.dir,
          baseSpeed: s.baseSpeed,
          currentSpeed: Math.round(s.currentSpeed * 100) / 100,
          targetSpeed: s.targetSpeed,
          offset: Math.round(s.offset * 100) / 100,
          groupWidth: Math.round(s.groupWidth * 100) / 100,
          copies: s.track.querySelectorAll('.landing__group').length,
        };
      });
    };
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKineticLanding);
  } else {
    initKineticLanding();
  }
})();
