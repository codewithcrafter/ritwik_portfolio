/**
 * RITWIK SACHDEVA PORTFOLIO - MAIN SCRIPT
 * Handles preloader, fixed header scroll state, mobile navigation & dropdowns,
 * hero typing animation, scroll reveal animations, counters, and floating dock actions.
 */
(function () {
  'use strict';

  let appInitialized = false;
  function initApp() {
    if (appInitialized) return;
    appInitialized = true;
    enforceLightTheme();
    initPreloader();
    initHeaderAndNav();
    initTypingAnimation();
    initScrollReveal();
    initCounters();
    initFloatingDock();
    initCustomCursor();
    initServiceDetailsToggles();
    initFaqAccordion();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp, { once: true });
  } else {
    initApp();
  }

  /* 0. Permanent Light Theme */
  function enforceLightTheme() {
    const STORAGE_KEY = 'ritwik_portfolio_theme';
    document.documentElement.setAttribute('data-theme', 'light');
    try {
      window.localStorage.setItem(STORAGE_KEY, 'light');
    } catch (err) {
      // Ignore storage restrictions
    }
  }

  /* 1. Branded Preloader */
  function initPreloader() {
    const preloader = document.getElementById('site-preloader');
    if (!preloader) return;

    let hidden = false;
    const hidePreloader = () => {
      if (hidden) return;
      hidden = true;
      preloader.classList.add('is-hidden');
      window.setTimeout(() => {
        preloader.style.display = 'none';
      }, 460);
    };

    const waitFontsAndHide = () => {
      const fontPromise = (document.fonts && document.fonts.ready)
        ? Promise.race([
            document.fonts.ready,
            new Promise((resolve) => window.setTimeout(resolve, 400))
          ])
        : Promise.resolve();
      fontPromise.then(() => window.setTimeout(hidePreloader, 80));
    };

    if (document.readyState === 'complete') {
      waitFontsAndHide();
    } else {
      window.addEventListener('load', waitFontsAndHide, { once: true });
      // Safety fallback so preloader never blocks longer than 1.4s
      window.setTimeout(hidePreloader, 1400);
    }
  }

  /* 2. Header Scroll, Active Link, Desktop & Mobile Dropdowns */
  function initHeaderAndNav() {
    const header = document.getElementById('site-header');
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');

    // Scroll shadow
    if (header) {
      const onScroll = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 18);
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Active page highlight fallback (supports clean URLs, .php, and /)
    const normalizePage = (val) => {
      const seg = String(val || '').split('?')[0].split('#')[0].replace(/\/+$/, '').split('/').pop() || '';
      const clean = seg.replace(/\.(html|php)$/i, '') || 'index';
      if (clean === 'about-us') return 'about';
      if (clean === 'contact-us') return 'contact';
      return clean;
    };
    const currentFile = normalizePage(window.location.pathname);
    document.querySelectorAll('.nav-link[data-page], .mobile-nav-link[data-page]').forEach((link) => {
      const page = normalizePage(link.getAttribute('data-page'));
      if (page === currentFile) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
      }
    });

    // Desktop dropdown keyboard/hover/click support
    document.querySelectorAll('.nav-item.has-dropdown').forEach((item) => {
      const trigger = item.querySelector('.nav-link');
      const dropdown = item.querySelector('.dropdown-menu');
      if (!trigger || !dropdown) return;

      const menuLinks = Array.from(dropdown.querySelectorAll('a'));
      let closeTimer = null;

      const setOpen = (open) => {
        if (closeTimer) {
          window.clearTimeout(closeTimer);
          closeTimer = null;
        }
        item.classList.toggle('is-open', open);
        trigger.setAttribute('aria-expanded', String(open));
      };

      trigger.setAttribute('aria-expanded', 'false');

      item.addEventListener('mouseenter', () => {
        if (window.innerWidth > 960) setOpen(true);
      });

      item.addEventListener('mouseleave', () => {
        if (window.innerWidth > 960) {
          closeTimer = window.setTimeout(() => setOpen(false), 140);
        }
      });

      item.addEventListener('focusout', (e) => {
        if (!item.contains(e.relatedTarget)) {
          setOpen(false);
        }
      });

      trigger.addEventListener('keydown', (e) => {
        if (e.key === ' ') {
          e.preventDefault();
          setOpen(!item.classList.contains('is-open'));
        } else if (e.key === 'ArrowDown') {
          e.preventDefault();
          setOpen(true);
          if (menuLinks[0]) menuLinks[0].focus();
        } else if (e.key === 'Escape') {
          setOpen(false);
          trigger.focus();
        }
      });

      dropdown.addEventListener('keydown', (e) => {
        const idx = menuLinks.indexOf(document.activeElement);
        if (e.key === 'Escape') {
          e.preventDefault();
          setOpen(false);
          trigger.focus();
        } else if (e.key === 'ArrowDown' && menuLinks.length) {
          e.preventDefault();
          menuLinks[(idx + 1) % menuLinks.length].focus();
        } else if (e.key === 'ArrowUp' && menuLinks.length) {
          e.preventDefault();
          menuLinks[(idx - 1 + menuLinks.length) % menuLinks.length].focus();
        }
      });

      document.addEventListener('click', (e) => {
        if (!item.contains(e.target)) {
          setOpen(false);
        }
      });
    });

    // Mobile drawer toggle
    if (mobileToggle && mobileDrawer) {
      const toggleDrawer = (forceState) => {
        const isOpen = typeof forceState === 'boolean'
          ? forceState
          : !mobileDrawer.classList.contains('is-open');

        mobileDrawer.classList.toggle('is-open', isOpen);
        mobileToggle.setAttribute('aria-expanded', String(isOpen));
        mobileDrawer.setAttribute('aria-hidden', String(!isOpen));
        document.body.style.overflow = isOpen ? 'hidden' : '';
      };

      mobileToggle.addEventListener('click', () => toggleDrawer());

      // Mobile dropdown accordions
      mobileDrawer.querySelectorAll('.mobile-dropdown-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const targetId = btn.getAttribute('aria-controls');
          const submenu = document.getElementById(targetId);
          if (!submenu) return;
          const expanded = btn.getAttribute('aria-expanded') === 'true';
          btn.setAttribute('aria-expanded', String(!expanded));
          submenu.classList.toggle('is-open', !expanded);
        });
      });

      // Close drawer when clicking any navigation link inside it
      mobileDrawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => toggleDrawer(false));
      });

      window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
          toggleDrawer(false);
          mobileToggle.focus();
        }
      });

      window.addEventListener('resize', () => {
        if (window.innerWidth > 960 && mobileDrawer.classList.contains('is-open')) {
          toggleDrawer(false);
        }
      });
    }
  }

  /* 3. Hero Typing Animation */
  function initTypingAnimation() {
    const target = document.getElementById('hero-typing-text');
    if (!target) return;

    const titles = [
      'Brand Strategist',
      'Growth Advisor',
      'Digital Marketer',
      'Campaign Planner'
    ];

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
      target.textContent = titles[0];
      return;
    }

    let titleIndex = 0;
    let charIndex = titles[0].length;
    let isDeleting = false;

    function tick() {
      const current = titles[titleIndex];
      if (!isDeleting) {
        charIndex += 1;
        target.textContent = current.slice(0, charIndex);
        if (charIndex >= current.length) {
          isDeleting = true;
          window.setTimeout(tick, 1850);
          return;
        }
        window.setTimeout(tick, 85);
      } else {
        charIndex -= 1;
        target.textContent = current.slice(0, charIndex);
        if (charIndex <= 0) {
          isDeleting = false;
          titleIndex = (titleIndex + 1) % titles.length;
          window.setTimeout(tick, 320);
          return;
        }
        window.setTimeout(tick, 48);
      }
    }

    window.setTimeout(() => {
      isDeleting = true;
      tick();
    }, 1700);
  }

  /* 4. Scroll Reveal Observer */
  function initScrollReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;
    items.forEach((el) => el.classList.add('is-visible'));
  }

  /* 5. Animated Genuine Editable Statistics */
  function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const animateCounter = (el) => {
      const target = Number(el.getAttribute('data-counter')) || 0;
      const suffix = el.getAttribute('data-suffix') || '';
      const duration = 1100;
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(eased * target);
        el.textContent = `${current}${suffix}`;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = `${target}${suffix}`;
        }
      };
      requestAnimationFrame(step);
    };

    if (!('IntersectionObserver' in window)) {
      counters.forEach(animateCounter);
      return;
    }

    const obs = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.4 }
    );

    counters.forEach((c) => obs.observe(c));
  }

  /* 6. Floating Dock Go Up Action */
  function initFloatingDock() {
    const goUpBtn = document.getElementById('dock-go-up');

    if (goUpBtn) {
      goUpBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  }

  /* 7. Subtle Custom Desktop Cursor */
  function initCustomCursor() {
    const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!canHover || prefersReduced) return;

    const cursor = document.createElement('div');
    cursor.className = 'custom-cursor';
    cursor.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cursor);

    let mouseX = -100;
    let mouseY = -100;
    let posX = -100;
    let posY = -100;
    let visible = false;

    document.addEventListener('mousemove', (e) => {
      mouseX = e.clientX;
      mouseY = e.clientY;
      if (!visible) {
        visible = true;
        cursor.classList.add('is-active');
      }
    });

    document.addEventListener('mouseleave', () => {
      visible = false;
      cursor.classList.remove('is-active');
    });

    const interactiveSelector = 'a, button, input, select, textarea, .project-card, .service-preview-card';
    document.addEventListener('mouseover', (e) => {
      if (e.target.closest(interactiveSelector)) {
        cursor.classList.add('is-hovering');
      }
    });
    document.addEventListener('mouseout', (e) => {
      if (e.target.closest(interactiveSelector)) {
        cursor.classList.remove('is-hovering');
      }
    });

    function render() {
      posX += (mouseX - posX) * 0.22;
      posY += (mouseY - posY) * 0.22;
      cursor.style.left = `${posX}px`;
      cursor.style.top = `${posY}px`;
      requestAnimationFrame(render);
    }
    requestAnimationFrame(render);
  }

  /* 8. Services Page "Learn More" Inline Details Toggles */
  function initServiceDetailsToggles() {
    document.querySelectorAll('[data-service-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-service-toggle');
        const panel = document.getElementById(targetId);
        if (!panel) return;
        const isOpen = panel.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(isOpen));
        btn.textContent = isOpen ? 'Show Less' : 'Learn More';
      });
    });
  }
  /* 9. Home Page Interactive FAQ Accordion */
  function initFaqAccordion() {
    const items = document.querySelectorAll('.faq-item');
    if (!items.length) return;

    items.forEach((item) => {
      const trigger = item.querySelector('.faq-trigger');
      const panel = item.querySelector('.faq-panel');
      if (!trigger || !panel) return;

      trigger.addEventListener('click', () => {
        const isOpen = item.classList.toggle('is-open');
        trigger.setAttribute('aria-expanded', String(isOpen));
        panel.setAttribute('aria-hidden', String(!isOpen));
      });
    });
  }
})();
