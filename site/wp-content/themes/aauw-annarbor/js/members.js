/* Members library: year chips, search, the reader, and the Who Went Where filter. */
(function () {
  'use strict';
  var lib = document.querySelector('.mlib'); if (!lib) return;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  // On a phone the section menu scrolls sideways: bring the page you are on into view.
  var navBox = lib.querySelector('.msecnav__links'), navCur = navBox && navBox.querySelector('[aria-current="page"]');
  if (navBox && navCur && navBox.scrollWidth > navBox.clientWidth) navBox.scrollLeft = Math.max(0, navCur.offsetLeft - navBox.offsetLeft - 12);

  // Branch-year chips
  var chips = lib.querySelectorAll('.mchips button[data-year]');
  chips.forEach(function (b) {
    b.addEventListener('click', function () {
      var y = b.getAttribute('data-year');
      chips.forEach(function (c) { c.setAttribute('aria-pressed', String(c === b)); });
      lib.querySelectorAll('.myear[data-year]').forEach(function (s) { s.hidden = y !== 'all' && s.getAttribute('data-year') !== y; });
      lib.querySelectorAll('[data-showcase]').forEach(function (s) { s.hidden = y !== 'all' && s.getAttribute('data-showcase') !== y; });
    });
  });

  // Reader: the document opens over the page; Newer and Older step through the documents on this page
  var reader = document.getElementById('mreader');
  if (reader) {
    var frame = document.getElementById('mreader-frame'), title = document.getElementById('mreader-title'), dl = document.getElementById('mreader-dl'), tab = document.getElementById('mreader-tab');
    var prev = document.getElementById('mreader-prev'), next = document.getElementById('mreader-next'), closeBtn = document.getElementById('mreader-close');
    var list = [], at = -1, opener = null;
    function show(i) {
      var b = list[i]; if (!b) return; at = i;
      title.textContent = b.getAttribute('data-title'); dl.href = b.getAttribute('data-dl'); tab.href = b.getAttribute('data-read');
      var ext = (b.getAttribute('data-ext') || '').toLowerCase();
      frame.src = (ext === 'pdf' || ext === 'jpg' || ext === 'jpeg' || ext === 'png') ? b.getAttribute('data-read') + '#view=FitH' : 'about:blank';
      prev.disabled = i <= 0; next.disabled = i >= list.length - 1;
    }
    function open(btn) {
      // On a phone the built-in viewer does a better job than a frame, so the document opens on its own.
      if (window.matchMedia('(max-width: 700px)').matches) { window.open(btn.getAttribute('data-read'), '_blank', 'noopener'); return; }
      var seen = {}; list = Array.prototype.filter.call(document.querySelectorAll('.mlib [data-read]'), function (x) { var k = x.getAttribute('data-read'); if (seen[k] || x.closest('[hidden]')) return false; seen[k] = 1; return true; });
      var i = 0; list.forEach(function (x, n) { if (x.getAttribute('data-read') === btn.getAttribute('data-read')) i = n; });
      opener = btn; reader.hidden = false; document.body.classList.add('mreader-open'); show(i); closeBtn.focus();
    }
    function close() { reader.hidden = true; frame.src = 'about:blank'; document.body.classList.remove('mreader-open'); if (opener) opener.focus(); }
    document.addEventListener('click', function (e) {
      var b = e.target.closest ? e.target.closest('.mlib button[data-read]') : null;
      if (b) { e.preventDefault(); open(b); }
    });
    prev.addEventListener('click', function () { show(at - 1); }); next.addEventListener('click', function () { show(at + 1); });
    closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', function (e) { if (reader.hidden) return; if (e.key === 'Escape') close(); if (e.key === 'ArrowLeft' && at > 0) show(at - 1); if (e.key === 'ArrowRight' && at < list.length - 1) show(at + 1); });
  }

  // Search across everything in the library
  var q = document.getElementById('mq'), box = document.getElementById('mresults'), data = window.AAUW_LIBRARY || [];
  if (q && box) {
    q.addEventListener('input', function () {
      var words = q.value.toLowerCase().split(/\s+/).filter(Boolean);
      if (!words.length) { box.hidden = true; box.innerHTML = ''; return; }
      var hits = data.filter(function (d) { var hay = (d.t + ' ' + d.n + ' ' + d.k + ' ' + d.w).toLowerCase(); return words.every(function (w) { return hay.indexOf(w) > -1; }); }).slice(0, 12);
      box.hidden = false;
      box.innerHTML = hits.length ? hits.map(function (d) {
        return '<div class="r"><div><b>' + esc(d.t) + '</b><span>' + esc(d.k) + (d.w ? ' · ' + esc(d.w) : '') + (d.n ? ' · ' + esc(d.n) : '') + '</span></div><div class="mbtns">' +
          (d.f ? '<button type="button" class="mbtn mbtn--red mbtn--sm" data-read="' + esc(d.r) + '" data-dl="' + esc(d.d) + '" data-title="' + esc(d.t) + '" data-ext="' + esc(d.e) + '">Read</button><a class="mbtn mbtn--line mbtn--sm" href="' + esc(d.d) + '" download>Download</a>' : '<span class="mlib-soon">Not added yet</span>') + '</div></div>';
      }).join('') : '<div class="none">Nothing in the library matches that. Try a month, a year, or a word such as "minutes".</div>';
    });
  }

  // Who Went Where: filter by college, state, or name
  var wq = document.getElementById('mwq'), www = document.getElementById('mwww');
  if (wq && www) {
    var count = document.getElementById('mwcount'), none = document.getElementById('mwnone');
    wq.addEventListener('input', function () {
      var v = wq.value.trim().toLowerCase(), shown = 0, people = 0;
      www.querySelectorAll('.mcollege').forEach(function (c) {
        var head = c.querySelector('h3').textContent.toLowerCase(), headHit = !v || head.indexOf(v) > -1, any = false;
        c.querySelectorAll('li').forEach(function (li) { var hit = headHit || li.textContent.toLowerCase().indexOf(v) > -1; li.hidden = !hit; if (hit) { any = true; people++; } });
        c.hidden = !(headHit || any); if (!c.hidden) shown++;
      });
      count.textContent = v ? shown + (shown === 1 ? ' college, ' : ' colleges, ') + people + (people === 1 ? ' member' : ' members') : count.getAttribute('data-all');
      none.hidden = shown > 0;
    });
  }
})();
