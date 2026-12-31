/**
 * Ritwik Sachdeva — Service Pages Visual Enhancements
 * Lightweight vanilla JS:
 *  - Converts marked grids ([data-sv-slider]) into accessible horizontal sliders
 *    with prev/next arrows, pagination dots, keyboard nav, and native touch swipe.
 *  - Adds gentle reveal observer for .sv-visual-frame images.
 *  - Respects prefers-reduced-motion; content stays visible if JS is disabled.
 */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initVisualReveal() {
    var frames = document.querySelectorAll('.sv-visual-frame');
    if (!frames.length) return;

    if (prefersReduced || !('IntersectionObserver' in window)) {
      frames.forEach(function (f) { f.classList.add('sv-in-view'); });
      return;
    }

    document.body.classList.add('sv-motion-on');
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('sv-in-view');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

    frames.forEach(function (f) { observer.observe(f); });
  }

  function createArrowIcon(dir) {
    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2.2');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true');
    var poly = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
    poly.setAttribute('points', dir === 'prev' ? '15 18 9 12 15 6' : '9 18 15 12 9 6');
    svg.appendChild(poly);
    return svg;
  }

  function initSlider(track) {
    var slides = Array.prototype.slice.call(track.children);
    if (slides.length < 3) return;

    var shell = document.createElement('div');
    shell.className = 'sv-slider-shell';
    shell.setAttribute('role', 'region');
    shell.setAttribute('aria-roledescription', 'carousel');
    shell.setAttribute('aria-label', track.getAttribute('data-sv-label') || 'Service highlights slider');

    track.parentNode.insertBefore(shell, track);
    track.classList.add('sv-slider-viewport');
    shell.appendChild(track);

    var controls = document.createElement('div');
    controls.className = 'sv-slider-controls';

    var dotsWrap = document.createElement('div');
    dotsWrap.className = 'sv-slider-dots';
    dotsWrap.setAttribute('role', 'tablist');
    dotsWrap.setAttribute('aria-label', 'Slider pagination');

    var arrows = document.createElement('div');
    arrows.className = 'sv-slider-arrows';

    var prevBtn = document.createElement('button');
    prevBtn.type = 'button';
    prevBtn.className = 'sv-slider-btn';
    prevBtn.setAttribute('aria-label', 'Previous slide');
    prevBtn.appendChild(createArrowIcon('prev'));

    var nextBtn = document.createElement('button');
    nextBtn.type = 'button';
    nextBtn.className = 'sv-slider-btn';
    nextBtn.setAttribute('aria-label', 'Next slide');
    nextBtn.appendChild(createArrowIcon('next'));

    arrows.appendChild(prevBtn);
    arrows.appendChild(nextBtn);
    controls.appendChild(dotsWrap);
    controls.appendChild(arrows);
    shell.appendChild(controls);

    function getStepSize() {
      var first = slides[0];
      if (!first) return 320;
      var style = window.getComputedStyle(track);
      var gap = parseFloat(style.columnGap || style.gap || '20') || 20;
      return first.getBoundingClientRect().width + gap;
    }

    function getPageCount() {
      var step = getStepSize();
      var maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
      if (maxScroll <= 2) return 1;
      return Math.max(1, Math.round(maxScroll / step) + 1);
    }

    function getCurrentIndex() {
      var step = getStepSize();
      var maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
      if (track.scrollLeft >= maxScroll - 4) return getPageCount() - 1;
      return Math.max(0, Math.min(getPageCount() - 1, Math.round(track.scrollLeft / step)));
    }

    function scrollToIndex(idx) {
      var count = getPageCount();
      var clamped = Math.max(0, Math.min(count - 1, idx));
      var maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
      var target = clamped === count - 1 ? maxScroll : clamped * getStepSize();
      track.scrollTo({
        left: target,
        behavior: prefersReduced ? 'auto' : 'smooth'
      });
    }

    var dots = [];
    function renderDots() {
      var count = getPageCount();
      dotsWrap.innerHTML = '';
      dots = [];
      controls.style.display = count <= 1 ? 'none' : 'flex';
      for (var i = 0; i < count; i++) {
        (function (index) {
          var dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'sv-slider-dot';
          dot.setAttribute('role', 'tab');
          dot.setAttribute('aria-label', 'Go to slide ' + (index + 1));
          dot.addEventListener('click', function () { scrollToIndex(index); });
          dotsWrap.appendChild(dot);
          dots.push(dot);
        })(i);
      }
      updateUI();
    }

    function updateUI() {
      var idx = getCurrentIndex();
      var maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
      prevBtn.disabled = track.scrollLeft <= 4;
      nextBtn.disabled = track.scrollLeft >= maxScroll - 4;
      dots.forEach(function (dot, i) {
        var active = i === idx;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-selected', String(active));
      });
    }

    prevBtn.addEventListener('click', function () { scrollToIndex(getCurrentIndex() - 1); });
    nextBtn.addEventListener('click', function () { scrollToIndex(getCurrentIndex() + 1); });

    shell.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { e.preventDefault(); scrollToIndex(getCurrentIndex() - 1); }
      else if (e.key === 'ArrowRight') { e.preventDefault(); scrollToIndex(getCurrentIndex() + 1); }
    });

    var scrollTimer = null;
    track.addEventListener('scroll', function () {
      if (scrollTimer) window.clearTimeout(scrollTimer);
      scrollTimer = window.setTimeout(updateUI, 40);
    }, { passive: true });

    var resizeTimer = null;
    window.addEventListener('resize', function () {
      if (resizeTimer) window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(renderDots, 120);
    });

    renderDots();
  }

  function decorateSectionsWithDoodles() {
    if (!document.body.classList.contains('sv-page')) return;
    var sections = document.querySelectorAll('main > section');
    if (!sections.length) return;

    var shapes = ['arcs', 'bezier', 'flow', 'spline', 'wave', 'protractor'];
    var slotSets = [
      ['tl', 'tr'],
      ['bl', 'br'],
      ['ml', 'mr'],
      ['tl', 'br'],
      ['tr', 'bl']
    ];

    sections.forEach(function (sec, idx) {
      if (sec.classList.contains('ec-b-section--dark')) return;
      var slots = slotSets[idx % slotSets.length];
      slots.forEach(function (pos, j) {
        var shape = shapes[(idx * 2 + j * 3) % shapes.length];
        var el = document.createElement('span');
        el.className = 'sv-doodle-float sv-doodle-float--' + pos + ' sv-shape-' + shape;
        el.setAttribute('aria-hidden', 'true');
        sec.insertBefore(el, sec.firstChild);
      });
    });
  }

  function init() {
    decorateSectionsWithDoodles();
    initVisualReveal();
    document.querySelectorAll('[data-sv-slider]').forEach(initSlider);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
