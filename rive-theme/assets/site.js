/* Rive: small site-wide behaviour. Header turns solid once scrolled; sections fade up once as they enter; one services row open at a time. */
(function () {
  var hdr = document.getElementById('site-header');
  function onScroll() { if (hdr) hdr.classList.toggle('solid', window.scrollY > 10); }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (en) {
      en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('seen'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -10% 0px' });
    els.forEach(function (el) { io.observe(el); });
  } else { els.forEach(function (el) { el.classList.add('seen'); }); }

  document.querySelectorAll('.acc details').forEach(function (d, _, list) {
    d.addEventListener('toggle', function () { if (d.open) list.forEach(function (o) { if (o !== d) o.open = false; }); });
  });

  // Work slats: the one with focus or hover is the open one
  document.querySelectorAll('.slats').forEach(function (s) {
    var slats = s.querySelectorAll('.slat');
    slats.forEach(function (sl) {
      var go = function () { slats.forEach(function (o) { o.classList.toggle('open', o === sl); }); };
      sl.addEventListener('mouseenter', go); sl.addEventListener('focus', go);
    });
  });
})();
