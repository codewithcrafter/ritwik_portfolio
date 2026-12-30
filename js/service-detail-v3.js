(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!document.body.classList.contains('sr-v3')) return;

  document.body.classList.add('sr-motion-ready');

  document.querySelectorAll('.sr-grid, .sr-list').forEach(function (group) {
    var items = group.children;
    for (var i = 0; i < items.length; i++) {
      items[i].style.setProperty('--sr-delay', (i * 80) + 'ms');
    }
  });

  var targets = document.querySelectorAll('.sr-section .reveal, .sr-section .sr-card');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in-view');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' });
    targets.forEach(function (el) { io.observe(el); });
  } else {
    targets.forEach(function (el) { el.classList.add('is-in-view'); });
  }

  document.querySelectorAll('.sr-card').forEach(function (card) {
    card.addEventListener('mousemove', function (e) {
      var rect = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
      card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
    });
  });
})();
