/* Rive opening: "brands from the centre" (design spec v9, v8 timing).
   Every timing comes from the theme settings (Appearance > Customize > Rive), passed in #rive-opening-config.
   Two versions: "full" (come out, rush, RIVE lands, dive) and "simple" (brands appear in place; the cut-first fallback). */
(function () {
  var hero = document.getElementById('opening');
  if (!hero || !window.RiveLayout) return;
  var CFG = JSON.parse(document.getElementById('rive-opening-config').textContent);
  var stage = hero.querySelector('.stage'), field = hero.querySelector('.field'), line = document.getElementById('riveline');
  var skip = document.getElementById('skip-intro'), tip = document.getElementById('tip'), live = document.getElementById('opening-live');
  var depthEl = hero.querySelector('.depth'), inside = document.getElementById('inside');
  var canAnimate = typeof Element.prototype.animate === 'function';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var polish = CFG.polish === 'full' && canAnimate;
  var FONT = { serif: 'italic 400 1em Georgia,"Times New Roman",serif', wide: '300 1em "Helvetica Neue",Arial,sans-serif', mono: '700 1em "Courier New",monospace', slab: '700 1em Rockwell,"Roboto Slab",Georgia,serif', low: '800 1em "Helvetica Neue",Arial,sans-serif', sans: '800 1em "Helvetica Neue",Arial,sans-serif' };
  var KEY = 'rive-intro-seen';

  var all = Array.prototype.slice.call(field.querySelectorAll('.tile'));
  var mainEl = all.filter(function (a) { return a.dataset.main; })[0];
  var others = all.filter(function (a) { return !a.dataset.main; });
  var tiles = [], centre = { x: 0, y: 0 }, phone = false, timers = [], anims = [], zoomAnims = [], introDone = false, zooming = false, diveTimer = null, holdAnim = null;

  document.documentElement.classList.add('js-opening');
  all.forEach(function (a) {
    var nm = a.firstElementChild, st = a.dataset.style || 'sans';
    nm.style.font = FONT[st] || FONT.sans;
    nm.style.letterSpacing = st === 'wide' ? '.2em' : (a === mainEl ? '.3em' : '0');
    if (st === 'low') nm.textContent = nm.textContent.toLowerCase();
  });

  function seen() { try { return CFG.once && sessionStorage.getItem(KEY) === '1'; } catch (e) { return false; } }
  function markSeen() { try { sessionStorage.setItem(KEY, '1'); } catch (e) {} }
  var TT = function () { return phone ? CFG.phone : CFG.wide; };

  // ---------- layout ----------
  function layout() {
    phone = window.innerWidth < 640;
    var W = field.clientWidth, H = field.clientHeight;
    var n = Math.min(others.length, phone ? CFG.count.phone : CFG.count.wide);
    var probe = RiveLayout.layout(W, H, phone, [], 0, 0);
    Object.assign(line.style, { left: probe.line.x + 'px', top: probe.line.y + 'px', width: probe.line.w + 'px' });
    var L = RiveLayout.layout(W, H, phone, others.map(function (a) { return a.dataset.shape; }), n, line.offsetHeight);
    centre = { x: W / 2, y: H / 2 };
    tiles = [];
    others.forEach(function (a, k) {
      var li = a.parentNode;
      if (k < L.tiles.length) { li.hidden = false; tiles.push({ el: a, r: L.tiles[k] }); }
      else { li.hidden = true; }   // beyond the count for this screen: still in the page for search and no-JS, not shown
    });
    tiles.push({ el: mainEl, r: L.main, main: true });
    tiles.forEach(function (t) {
      Object.assign(t.el.style, { left: t.r.x + 'px', top: t.r.y + 'px', width: t.r.w + 'px', height: t.r.h + 'px' });
      var nm = t.el.firstElementChild, fs = t.r.h * 0.3; nm.style.fontSize = fs + 'px';
      var max = t.r.w * 0.84; if (nm.scrollWidth > max) nm.style.fontSize = (fs * max / nm.scrollWidth) + 'px';
    });
    // keyboard order: RIVE first, then outward
    tiles.slice().sort(function (a, b) { return dist(a) - dist(b); }).forEach(function (t) { field.appendChild(t.el.parentNode); });
    if (introDone) tiles.forEach(function (t) { t.el.classList.add('in'); });
  }
  function dist(t) { return Math.hypot(t.r.x + t.r.w / 2 - centre.x, t.r.y + t.r.h / 2 - centre.y); }

  // ---------- timing (all from settings) ----------
  function timing(k) {
    var c = TT();
    if (k < c.readable) return { g: c.rg, h: c.rh, f: c.rf };
    var j = k - c.readable;
    return { g: Math.max(c.gMin, c.g0 * Math.pow(c.gK, j)), h: Math.max(c.hMin, c.h0 * Math.pow(c.hK, j)), f: Math.max(c.gMin, c.g0 * Math.pow(c.gK, j)) };
  }
  function plan(n) {
    var t = TT().start, starts = [];
    for (var k = 0; k < n; k++) { starts.push(t); var x = timing(k); t += x.g + x.h + x.f; }
    return { starts: starts, mainAt: t, lands: t + CFG.mainGrow };
  }

  function clearAll() { timers.forEach(clearTimeout); timers = []; anims.forEach(function (a) { a.cancel(); }); anims = []; clearTimeout(diveTimer); }

  function bigScale(t) {
    var W = field.clientWidth, big = Math.min(W * (phone ? 0.62 : 0.3), 400, tiles[tiles.length - 1].r.w * 1.1);
    return big / t.r.w;
  }
  function comeOut(t, k) {
    var el = t.el, x = timing(k), D = x.g + x.h + x.f, S = bigScale(t), b = CFG.depth;
    el.classList.add('in'); el.style.zIndex = Math.max(21, 49 - k);
    var dx = centre.x - (t.r.x + t.r.w / 2), dy = centre.y - (t.r.y + t.r.h / 2), tr = 'translate(' + dx + 'px,' + dy + 'px) ';
    anims.push(el.animate([
      { transform: tr + 'scale(' + S * 0.02 + ')', opacity: 0, filter: 'blur(' + b + 'px)', offset: 0, easing: 'cubic-bezier(.5,0,.15,1)' },
      { transform: tr + 'scale(' + S * 0.25 + ')', opacity: 0.9, filter: 'blur(' + b * 0.4 + 'px)', offset: x.g / D * 0.45, easing: 'cubic-bezier(.3,0,.2,1)' },
      { transform: tr + 'scale(' + S + ')', opacity: 1, filter: 'blur(0px)', offset: x.g / D, easing: 'linear' },
      { transform: tr + 'scale(' + S * 1.07 + ')', opacity: 1, filter: 'blur(0px)', offset: (x.g + x.h) / D, easing: 'cubic-bezier(.55,0,.2,1)' },
      { transform: 'translate(0,0) scale(1)', opacity: 1, filter: 'blur(0px)', offset: 1 }
    ], { duration: D, fill: 'backwards' }));
  }
  function landMain() {
    var el = mainEl, b = CFG.depth; el.classList.add('in'); el.style.zIndex = 50;
    anims.push(el.animate([
      { transform: 'scale(.02)', opacity: 0, filter: 'blur(' + b + 'px)', easing: 'cubic-bezier(.3,0,.2,1)' },
      { transform: 'scale(1.08)', opacity: 1, filter: 'blur(0px)', offset: 0.8, easing: 'cubic-bezier(.3,0,.3,1)' },
      { transform: 'scale(1)', opacity: 1, filter: 'blur(0px)' }], { duration: CFG.mainGrow }));
    timers.push(setTimeout(function () { line.classList.add('on'); live.textContent = mainEl.textContent + '. ' + line.textContent; }, CFG.mainGrow * 0.6));
  }

  function playFull() {
    depthEl.classList.add('on');
    var list = tiles.filter(function (t) { return !t.main; }), P = plan(list.length);
    list.forEach(function (t, k) { timers.push(setTimeout(function () { comeOut(t, k); }, P.starts[k])); });
    timers.push(setTimeout(landMain, P.mainAt));
    timers.push(setTimeout(function () { finish(true); }, P.lands));
  }
  // Simple version: brands fade up in place one after another (no come-out, no rush, no automatic dive)
  function playSimple() {
    var list = tiles.filter(function (t) { return !t.main; });
    list.forEach(function (t, k) { timers.push(setTimeout(function () { t.el.style.transition = 'opacity .25s'; t.el.classList.add('in'); }, TT().start + k * CFG.stagger)); });
    var at = TT().start + list.length * CFG.stagger;
    timers.push(setTimeout(function () { mainEl.style.transition = 'opacity .3s'; mainEl.classList.add('in'); line.classList.add('on'); }, at));
    timers.push(setTimeout(function () { finish(false); }, at + 350));
  }
  function play() {
    clearAll(); introDone = false;
    tiles.forEach(function (t) { t.el.classList.remove('in'); });
    line.classList.remove('on'); skip.classList.remove('gone');
    if (reduced || seen() || !canAnimate) { finish(false); return; }
    markSeen();
    if (polish) playFull(); else playSimple();
  }
  function finish(fromIntro) {
    clearAll();
    tiles.forEach(function (t) { t.el.classList.add('in'); t.el.style.zIndex = ''; t.el.style.transition = ''; });
    mainEl.style.zIndex = 50;
    line.classList.add('on');
    introDone = true; skip.classList.add('gone'); depthEl.classList.remove('on');
    if (fromIntro === true && CFG.autoDive && polish && !reduced) {
      holdAnim = mainEl.animate([{ transform: 'scale(1)' }, { transform: 'scale(1)', offset: 0.35 }, { transform: 'scale(1.05)' }], { duration: CFG.autoHold, easing: 'ease-in', fill: 'forwards' });
      diveTimer = setTimeout(function () { var h = holdAnim; holdAnim = null; disarm(false); open(mainEl); if (h) zoomAnims.push(h); }, CFG.autoHold);
      ['wheel', 'touchstart', 'pointerdown', 'keydown', 'scroll'].forEach(function (e) { window.addEventListener(e, userActed, { passive: true }); });
    }
  }
  function disarm(cancelHold) {
    clearTimeout(diveTimer); diveTimer = null;
    ['wheel', 'touchstart', 'pointerdown', 'keydown', 'scroll'].forEach(function (e) { window.removeEventListener(e, userActed); });
    if (holdAnim && cancelHold) { holdAnim.cancel(); holdAnim = null; }
  }
  function userActed() { disarm(true); }
  skip.addEventListener('click', function () { finish(false); markSeen(); });

  // ---------- the dive ----------
  var white = document.createElement('div'); white.className = 'dive-white'; document.body.appendChild(white);
  function open(el) {
    if (zooming) return;
    if (!introDone) finish(false);
    disarm(true); tip.classList.remove('on');
    var isMain = el === mainEl, href = el.getAttribute('href');
    var done = function () { if (isMain) enterInside(true); else window.location.assign(href); };
    if (reduced || !canAnimate) { done(); return; }
    var t = tiles.filter(function (x) { return x.el === el; })[0];
    if (!polish || !t) {   // simple version: short cross-fade
      white.classList.add('on'); setTimeout(done, 160); return;
    }
    zooming = true;
    var W = field.clientWidth, H = field.clientHeight, cx = t.r.x + t.r.w / 2, cy = t.r.y + t.r.h / 2;
    var s = Math.max(W / t.r.w, H / t.r.h) * 1.6, d = phone ? CFG.divePhone : CFG.dive, ease = 'cubic-bezier(.6,0,.25,1)';
    el.style.zIndex = 65; el.blur();
    stage.style.transformOrigin = '0 0';
    var bg = getComputedStyle(el).backgroundColor, bc = getComputedStyle(el).borderColor;
    zoomAnims.push(
      stage.animate([{ transform: 'none' }, { transform: 'translate(' + (W / 2 - cx * s) + 'px,' + (H / 2 - cy * s) + 'px) scale(' + s + ')' }], { duration: d, easing: ease, fill: 'forwards' }),
      el.firstElementChild.animate([{ opacity: 1 }, { opacity: 1, offset: 0.55 }, { opacity: 0 }], { duration: d, fill: 'forwards' }),
      el.animate([{ background: bg, borderColor: bc }, { background: bg, offset: 0.6 }, { background: '#ffffff', borderColor: '#ffffff' }], { duration: d, fill: 'forwards' }),
      line.animate([{ opacity: 1 }, { opacity: 1, offset: 0.3 }, { opacity: 0 }], { duration: d * 0.8, fill: 'forwards' })
    );
    tiles.forEach(function (o) { if (o.el !== el) zoomAnims.push(o.el.animate([{ opacity: 1, filter: 'blur(0px)' }, { opacity: 1, filter: 'blur(0px)', offset: 0.3 }, { opacity: 0, filter: 'blur(6px)' }], { duration: d * 0.8, fill: 'forwards' })); });
    setTimeout(function () { white.classList.add('on'); }, d * 0.85);
    setTimeout(function () { zooming = false; done(); }, d);
  }
  function resetZoom() {
    zoomAnims.forEach(function (a) { a.cancel(); }); zoomAnims = []; zooming = false;
    tiles.forEach(function (t) { t.el.style.zIndex = t.main ? 50 : ''; });
    white.classList.remove('on');
  }

  // Rive's own page: the camera lands inside RIVE; the opening steps aside and the rest of the home page is the page
  function enterInside(push) {
    document.body.classList.add('inside');
    if (push && location.hash !== '#inside') history.pushState({ inside: 1 }, '', '#inside');
    window.scrollTo(0, 0);
    resetZoom();
    if (inside) inside.focus({ preventScroll: true });
    live.textContent = 'Opened: inside Rive';
  }
  function leaveInside(focusMain) {
    document.body.classList.remove('inside');
    resetZoom(); finish(false); layout();
    window.scrollTo(0, 0);
    if (focusMain) mainEl.focus({ preventScroll: true });
  }
  window.addEventListener('popstate', function () { if (location.hash === '#inside') enterInside(false); else if (document.body.classList.contains('inside')) leaveInside(true); });
  // Back from a brand page (page restored from the browser's cache): undo the dive
  window.addEventListener('pageshow', function (e) { if (e.persisted) { resetZoom(); finish(false); } });

  all.forEach(function (a) {
    a.addEventListener('click', function (e) { if (e.metaKey || e.ctrlKey || e.shiftKey) return; e.preventDefault(); open(a); });
    a.addEventListener('mouseenter', function () { showTip(a); });
    a.addEventListener('focus', function () { showTip(a); });
    a.addEventListener('mouseleave', function () { tip.classList.remove('on'); });
    a.addEventListener('blur', function () { tip.classList.remove('on'); });
  });
  function showTip(a) {
    if (zooming || phone) return;
    var t = tiles.filter(function (x) { return x.el === a; })[0]; if (!t) return;
    tip.innerHTML = '';
    tip.textContent = t.main ? 'Step inside Rive →' : (a.dataset.name + ' · why it wins →');
    tip.style.left = (t.r.x + t.r.w / 2) + 'px'; tip.style.top = (t.main ? t.r.y - 48 : t.r.y + t.r.h) + 'px';   // RIVE's label goes above it, clear of Ryan's line
    tip.classList.add('on');
  }
  var see = document.getElementById('see-brands');
  if (see) see.addEventListener('click', function (e) { e.preventDefault(); if (location.hash === '#inside') history.back(); else leaveInside(true); });

  var lastW = 0, lastH = 0, rt;
  window.addEventListener('resize', function () {
    if (zooming || window.innerWidth === lastW) return;   // phones fire resize on scroll (address bar): only react to width changes
    clearTimeout(rt); rt = setTimeout(function () { lastW = window.innerWidth; layout(); if (!introDone) play(); }, 150);
  });

  lastW = window.innerWidth;
  layout();
  if (location.hash === '#inside') { finish(false); enterInside(false); } else { play(); }

  // For QC: the planned timings on this screen, in seconds (open the console and run __rivePlan()).
  window.__rivePlan = function () {
    var n = tiles.length - 1, P = plan(n), d = phone ? CFG.divePhone : CFG.dive;
    return { version: polish ? 'full' : 'simple', phone: phone, brands: n, readable: Math.min(TT().readable, n), riveLands: +(P.lands / 1000).toFixed(2), diveStarts: +((P.lands + CFG.autoHold) / 1000).toFixed(2), pageOpen: +((P.lands + CFG.autoHold + d) / 1000).toFixed(2) };
  };
})();
