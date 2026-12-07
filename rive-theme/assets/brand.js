/* Brand page: the small map of the opening screen with this brand lit, and "Next to it on the screen" (the four nearest). */
(function () {
  var data = document.getElementById('rive-map-data'), map = document.getElementById('cw-map');
  if (!data || !map || !window.RiveLayout) return;
  var D = JSON.parse(data.textContent), W = 1440, H = 800, mw = 150, mh = 96;
  var L = RiveLayout.layout(W, H, false, D.shapes, 20, 46);
  var boxes = L.tiles.concat([L.main]);
  boxes.forEach(function (r, k) {
    var i = document.createElement('i');
    if (k === D.index) i.className = 'me';
    i.style.cssText = 'left:' + r.x / W * mw + 'px;top:' + r.y / H * mh + 'px;width:' + r.w / W * mw + 'px;height:' + r.h / H * mh + 'px';
    map.appendChild(i);
  });
  var me = L.tiles[D.index];
  if (!me) { map.style.display = 'none'; return; }   // not on the desktop screen (beyond the top 20)
  var near = L.tiles.map(function (r, k) { return { k: k, d: Math.hypot(r.x + r.w / 2 - me.x - me.w / 2, r.y + r.h / 2 - me.y - me.h / 2) }; })
    .filter(function (o) { return o.k !== D.index; }).sort(function (a, b) { return a.d - b.d; }).slice(0, 4);
  var ul = document.getElementById('cw-next');
  if (ul && near.length === 4) {
    ul.innerHTML = '';
    near.forEach(function (o) {
      var li = document.createElement('li'), a = document.createElement('a');
      a.href = D.names[o.k][1]; a.textContent = D.names[o.k][0]; li.appendChild(a); ul.appendChild(li);
    });
  }
})();
