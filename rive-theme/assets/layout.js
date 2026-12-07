/* Rive: where each brand sits on the opening screen. Shared by the opening and the small map on each brand page.
   From the v9 design sample: an invisible grid, cells nudged with a fixed seed (same layout every visit),
   kept clear of RIVE in the centre, Ryan's line under it and "Skip intro". */
(function () {
  var ASPECT = { w: 2.3, m: 1.6, s: 1.15 };
  function rng(seed) { return function () { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; }; }

  /* W, H: field size. shapes: logo shape of each brand in ranked order. n: how many to place. lineH: height of Ryan's line. */
  function layout(W, H, phone, shapes, n, lineH) {
    var mw = Math.min(W * (phone ? 0.5 : 0.26), 340), mh = mw / ASPECT.w * 1.15;
    var lw = phone ? Math.min(W - 40, 320) : Math.min(W * 0.44, 540), ly = H / 2 + mh / 2 + (phone ? 12 : 16);
    var lh = lineH || (phone ? 60 : 46);
    var keep = [
      { x: W / 2 - mw / 2 - 10, y: H / 2 - mh / 2 - 10, w: mw + 20, h: mh + 20 },
      { x: W / 2 - lw / 2 - 12, y: ly - 6, w: lw + 24, h: lh + 18 },
      phone ? { x: W - 120, y: H - 64, w: 120, h: 64 } : { x: W - 150, y: H - 70, w: 150, h: 70 }
    ];
    var N = Math.min(shapes.length, n), cellW = phone ? 150 : 300, cellH = phone ? 95 : 190, tiles = [];
    for (var tries = 0; tries < 30; tries++) {
      var cols = Math.max(3, Math.round(W / cellW)), rows = Math.max(4, Math.round(H / cellH));
      var cw = W / cols, ch = H / rows, R = rng(7), placed = [], slots = [];
      for (var r = 0; r < rows; r++) for (var c = 0; c < cols; c++) slots.push({ c: c, r: r, k: R() });
      slots.sort(function (a, b) { return a.k - b.k; });
      var bi = 0;
      for (var s = 0; s < slots.length && bi < N; s++) {
        var asp = ASPECT[shapes[bi]] || ASPECT.m;
        var w = Math.min(cw * (phone ? 0.88 : 0.8), ch * (phone ? 0.78 : 0.7) * asp); w *= 0.82 + R() * 0.18;
        var h = w / asp;
        var x = slots[s].c * cw + (cw - w) / 2 + (R() - 0.5) * (cw - w) * 0.6;
        var y = slots[s].r * ch + (ch - h) / 2 + (R() - 0.5) * (ch - h) * 0.6;
        var hit = keep.some(function (k) { return x < k.x + k.w && x + w > k.x && y < k.y + k.h && y + h > k.y; });
        if (hit) continue;
        placed.push({ x: x, y: y, w: w, h: h }); bi++;
      }
      if (placed.length >= N || tries === 29) { tiles = placed; break; }
      cellW *= 0.93; cellH *= 0.93;
    }
    return { tiles: tiles, main: { x: W / 2 - mw / 2, y: H / 2 - mh / 2, w: mw, h: mh }, line: { x: W / 2 - lw / 2, y: ly, w: lw } };
  }
  window.RiveLayout = { layout: layout, ASPECT: ASPECT };
})();
