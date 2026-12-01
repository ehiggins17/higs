/* Members area: the interest group calendar. Month view, list view, filters, search, the details panel,
   the "Next up" countdown, "My groups", printing, and calendar-file links. No libraries. */
(function () {
  'use strict';
  var root = document.getElementById('mcal'), dataEl = document.getElementById('mcal-data');
  if (!root || !dataEl) return;
  var D; try { D = JSON.parse(dataEl.textContent || dataEl.innerHTML); } catch (err) { return; }
  if (!D || !D.months) return;

  var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  var DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
  var ICON = {
    pin: '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/>',
    video: '<rect x="2.500" y="6" width="13" height="12" rx="2.500"/><path d="m15.500 10.500 6-3.500v10l-6-3.500z"/>',
    mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.500 7 8.500 6.500L20.500 7"/>',
    phone: '<path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
    add: '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M12 13v5M9.500 15.500h5"/>',
    star: '<path d="m12 3.500 2.600 5.400 5.900.800-4.300 4.100 1 5.900L12 17l-5.200 2.700 1-5.900-4.300-4.100 5.900-.800z"/>',
    print: '<path d="M7 9V4h10v5M7 17H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v6H7z"/>',
    read: '<path d="M2 5.500C5 4 8.500 4 12 6c3.500-2 7-2 10-.500V19c-3-1.500-6.500-1.500-10 .500-3.500-2-7-2-10-.500z"/><path d="M12 6v13.500"/>',
    go: '<path d="m9 5 7 7-7 7"/>',
    spark: '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.500 2.500M15.500 15.500 18 18M18 6l-2.500 2.500M8.500 15.500 6 18"/>',
    clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    people: '<circle cx="9" cy="8" r="3.200"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.200a3 3 0 0 1 0 5.600M18 14.500a5.500 5.500 0 0 1 3 5.500"/>',
    link: '<path d="M10 14a4 4 0 0 0 5.700 0l3-3a4 4 0 0 0-5.700-5.700l-1 1"/><path d="M14 10a4 4 0 0 0-5.700 0l-3 3a4 4 0 0 0 5.700 5.700l1-1"/>'
  };
  function icon(k) { return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + (ICON[k] || '') + '</svg>'; }
  function $(id) { return document.getElementById(id); }
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function pad(n) { return (n < 10 ? '0' : '') + n; }
  function parts(ymd) { return { y: +ymd.slice(0, 4), m: +ymd.slice(5, 7), d: +ymd.slice(8, 10) }; }
  function dowOf(ymd) { var p = parts(ymd); return new Date(p.y, p.m - 1, p.d).getDay(); }
  function daysIn(y, m) { return new Date(y, m, 0).getDate(); }
  function addMonths(ym, n) { var y = +ym.slice(0, 4), m = +ym.slice(5, 7) - 1 + n; y += Math.floor(m / 12); m = ((m % 12) + 12) % 12; return y + '-' + pad(m + 1); }
  function addDays(ymd, n) { var p = parts(ymd), d = new Date(p.y, p.m - 1, p.d + n); return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function monthName(ym) { return MONTHS[+ym.slice(5, 7) - 1]; }
  function timeLabel(hm) { if (!hm) return ''; var h = +hm.slice(0, 2), mi = hm.slice(3, 5); if (h === 12 && mi === '00') return 'Noon'; return (h % 12 || 12) + (mi === '00' ? '' : ':' + mi) + (h >= 12 ? ' pm' : ' am'); }
  function dateLong(ymd) { var p = parts(ymd); return DAYS[dowOf(ymd)] + ', ' + MONTHS[p.m - 1] + ' ' + p.d; }
  function up(el, sel) { while (el && el !== document) { if (el.matches ? el.matches(sel) : el.msMatchesSelector(sel)) return el; el = el.parentNode; } return null; }
  function plural(n, one, many) { return n + ' ' + (n === 1 ? one : many); }
  function store(k, v) { try { if (v === undefined) return JSON.parse(window.localStorage.getItem(k)); window.localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} return null; }
  function todayStr() {
    try { var s = new Intl.DateTimeFormat('en-CA', { timeZone: D.tz, year: 'numeric', month: '2-digit', day: '2-digit' }).format(new Date()); if (/^\d{4}-\d{2}-\d{2}$/.test(s)) return s; } catch (e) {}
    var d = new Date(); return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
  }
  var reduce = false; try { reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
  function phone() { try { return window.matchMedia('(max-width: 900px)').matches; } catch (e) { return false; } }

  /* ---------- The data, indexed ---------- */
  var EV = D.events || [], byDate = {}, byId = {}, groupNames = {};
  function shortName(t) { var i = t.indexOf(':'); return (i > 8 && t.length > 34) ? t.slice(0, i) : t; }
  function whereLine(e) {
    if (e.mode === 'zoom') return 'On Zoom';
    var a = e.address ? e.address + (e.city || e.src === 'program' ? '' : ', Ann Arbor') : '';
    return [e.place, a].filter(Boolean).join(', ');
  }
  EV.forEach(function (e) {
    (byDate[e.date] = byDate[e.date] || []).push(e); byId[e.id] = e;
    var who = (e.contacts || []).map(function (c) { return c.name + ' ' + c.email; }).join(' ');
    e._hay = [e.title, e.what, e.place, e.address, e.city, who, e.gnote, e.when_note, e.mode === 'zoom' ? 'zoom online' : '', e.src === 'program' ? 'branch program' : '', (D.cats[e.cat] || '')].join(' ').toLowerCase();
    if (e.src === 'group') groupNames[e.key] = groupNames[e.key] || shortName(e.title);
  });
  var ymKeys = Object.keys(D.months).sort();
  ymKeys.forEach(function (ym) { (D.months[ym].nodate || []).forEach(function (n) { groupNames[n.key] = groupNames[n.key] || shortName(n.title); n._hay = [n.title, n.status, n.note, n.what, (D.cats[n.cat] || '')].join(' ').toLowerCase(); }); });
  var minYm = ymKeys[0], maxYm = ymKeys[ymKeys.length - 1];
  var eventDates = Object.keys(byDate).sort();

  /* ---------- State ---------- */
  var S = { ym: null, view: 'month', focus: null, showPast: false, drawer: null, drawerEv: null, opener: null };
  var F = { mode: 'all', cats: {}, group: '', mine: false, q: '' };
  var mine = store('aauwCalMine') || {};
  function hasMine() { for (var k in mine) if (mine[k]) return true; return false; }
  function anyCat() { for (var k in F.cats) if (F.cats[k]) return true; return false; }
  function filtering() { return F.mode !== 'all' || anyCat() || !!F.group || F.mine || !!F.q; }
  function words() { return F.q.toLowerCase().split(/\s+/).filter(Boolean); }
  function match(e) {
    if (F.mode !== 'all' && e.mode !== F.mode) return false;
    if (anyCat() && !F.cats[e.cat]) return false;
    if (F.group && e.key !== F.group) return false;
    if (F.mine && e.src !== 'program' && !mine[e.key]) return false;
    if (F.q) { var w = words(); for (var i = 0; i < w.length; i++) if (e._hay.indexOf(w[i]) < 0) return false; }
    return true;
  }
  function matchNodate(n) {
    if (F.mode !== 'all') return false;
    if (anyCat() && !F.cats[n.cat]) return false;
    if (F.group && n.key !== F.group) return false;
    if (F.mine && !mine[n.key]) return false;
    if (F.q) { var w = words(); for (var i = 0; i < w.length; i++) if (n._hay.indexOf(w[i]) < 0) return false; }
    return true;
  }
  function monthEvents(ym, all) { return EV.filter(function (e) { return e.date.slice(0, 7) === ym && (all || match(e)); }); }
  function dayEvents(date, all) { return (byDate[date] || []).filter(function (e) { return all || match(e); }); }

  /* ---------- Pieces of HTML ---------- */
  function chipTime(e) {
    if (e.time) return timeLabel(e.time);
    if (e.span) return 'Day ' + e.span[0] + ' of ' + e.span[1];
    return e.src === 'program' ? 'Branch program' : 'See details';
  }
  function chip(e) {
    return '<button type="button" tabindex="-1" class="mcal-chip c-' + esc(e.cat) + '" data-ev="' + esc(e.id) + '" data-date="' + e.date + '">' +
      '<span class="mcal-chip__t">' + esc(chipTime(e)) + (e.mode === 'zoom' ? '<b class="mcal-zoom">' + icon('video') + 'Zoom</b>' : '') + '</span>' +
      '<span class="mcal-chip__n">' + (mine[e.key] ? '<i class="mcal-mystar" aria-hidden="true">' + icon('star') + '</i>' : '') + esc(shortName(e.title)) + '</span></button>';
  }
  function dayLabel(date, list) {
    var s = dateLong(date) + '. ';
    if (!list.length) return s + 'Nothing on the calendar.';
    return s + list.length + ' on the calendar: ' + list.map(function (e) { return shortName(e.title) + (e.time ? ' at ' + timeLabel(e.time) : '') + (e.mode === 'zoom' ? ', on Zoom' : ''); }).join('; ') + '. Press Enter for details.';
  }
  function card(e) {
    var meta = [];
    if (e.mode === 'zoom') meta.push('<span class="mcal-zoom">' + icon('video') + 'On Zoom</span>'); else if (whereLine(e)) meta.push('<span>' + icon('pin') + esc(whereLine(e)) + '</span>');
    if (e.when_note && e.src !== 'program') meta.push('<span class="mcal-flagnote">' + esc(cap(e.when_note)) + '</span>');
    return '<button type="button" class="mcal-card c-' + esc(e.cat) + '" data-ev="' + esc(e.id) + '" data-date="' + e.date + '">' +
      '<span class="mcal-card__time">' + esc(chipTime(e)) + '</span>' +
      '<span class="mcal-card__main"><span class="mcal-card__name">' + (mine[e.key] ? '<i class="mcal-mystar" aria-hidden="true">' + icon('star') + '</i>' : '') + esc(e.title) + '</span>' +
      (e.what ? '<span class="mcal-card__what">' + esc(e.what) + '</span>' : '') +
      (meta.length ? '<span class="mcal-card__meta">' + meta.join('') + '</span>' : '') + '</span>' +
      '<span class="mcal-card__go">Details ' + icon('go') + '</span></button>';
  }
  function cap(s) { s = String(s || ''); return s.charAt(0).toUpperCase() + s.slice(1); }
  function mapUrl(e) { if (!e.map) return ''; return /^https?:/.test(e.map) ? e.map : 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(e.map); }
  function contactHtml(c, subject) {
    var h = '<div class="mcal-person"><span class="mcal-person__n">' + (c.role ? '<small>' + esc(c.role) + '</small> ' : '') + esc(c.name || c.email || c.phone) + '</span><span class="mcal-person__b">';
    if (c.email) h += '<a class="mcal-btn" href="mailto:' + esc(c.email) + '?subject=' + encodeURIComponent(subject) + '">' + icon('mail') + '<span>Email<span class="sr-only"> ' + esc(c.name) + '</span><small>' + esc(c.email) + '</small></span></a>';
    if (c.tel) h += '<a class="mcal-btn" href="tel:' + esc(c.tel) + '">' + icon('phone') + '<span>Call<span class="sr-only"> ' + esc(c.name) + '</span><small>' + esc(c.phone) + '</small></span></a>';
    return h + '</span></div>';
  }
  function row(label, body) { return '<div class="mcal-row"><dt>' + esc(label) + '</dt><dd>' + body + '</dd></div>'; }
  function detail(e, focus) {
    var tags = '<span class="mcal-tag mcal-tag--cat"><i aria-hidden="true"></i>' + esc(D.cats[e.cat] || '') + '</span>';
    if (e.mode === 'zoom') tags += '<span class="mcal-tag mcal-tag--zoom">' + icon('video') + 'On Zoom</span>';
    if (e.mode === 'person') tags += '<span class="mcal-tag">' + icon('people') + 'In person</span>';
    if (e.src === 'program' && e.gnote && e.gnote !== 'Branch program') tags += '<span class="mcal-tag">' + esc(e.gnote) + '</span>';
    if (e.src !== 'program' && e.when_note) tags += '<span class="mcal-tag mcal-tag--note">' + icon('clock') + esc(cap(e.when_note)) + '</span>';
    var h = '<article class="mcal-ev c-' + esc(e.cat) + (focus ? ' is-focus' : '') + '" id="mcal-ev-' + esc(e.id) + '" tabindex="-1"><div class="mcal-ev__tags">' + tags + '</div><h3>' + esc(e.title) + '</h3>';
    if (e.src !== 'program' && e.gnote) h += '<p class="mcal-ev__gnote">' + esc(e.gnote) + '</p>';
    h += '<dl class="mcal-rows">';
    if (e.what) h += row(e.src === 'program' ? 'Speaker' : 'What', esc(e.what));
    var when = dateLong(e.date) + (e.time ? ' at ' + timeLabel(e.time).replace('Noon', 'noon') + (e.end && e.src !== 'program' ? ' to ' + timeLabel(e.end).replace('Noon', 'noon') : '') : '');
    if (e.span) when += ' (day ' + e.span[0] + ' of ' + e.span[1] + ')';
    if (e.src === 'program' && e.when_note) when += '<small>' + esc(e.when_note) + '</small>';
    else if (e.when_note) when += '<small class="mcal-flagnote">' + esc(cap(e.when_note)) + '</small>';
    if (e.recur) when += '<small>' + esc(cap(e.recur)) + ' this month</small>';
    h += row('When', when);
    var m = mapUrl(e), where = '';
    if (e.mode === 'zoom') where = '<strong class="mcal-zoomline">' + icon('video') + 'This meeting is on Zoom</strong><small>' + (e.contacts && e.contacts.length ? 'Ask ' + esc(e.contacts[0].name || 'the contact below') + ' for the link.' : 'The link comes by email from the group.') + '</small>';
    else {
      var a = e.address ? e.address + (e.city || e.src === 'program' ? '' : ', Ann Arbor') : '';
      where = (e.place ? '<strong>' + esc(e.place) + '</strong>' : '') + (a ? '<span>' + esc(a) + '</span>' : '');
      if (m) where += '<a class="mcal-btn" href="' + esc(m) + '" target="_blank" rel="noopener">' + icon('pin') + '<span>Open a map<span class="sr-only"> to ' + esc(e.place || a) + ' (opens in a new tab)</span></span></a>';
    }
    if (where) h += row('Where', where);
    var subject = 'AAUW ' + shortName(e.title) + ', ' + dateLong(e.date), rs = '';
    if (e.rsvp_note) rs += '<span>' + esc(e.rsvp_note) + '</span>';
    (e.contacts || []).forEach(function (c) { rs += contactHtml(c, subject); });
    if (rs) h += row(e.rsvp_label || (e.contacts && e.contacts.length ? 'Contact' : 'RSVP'), rs);
    (e.extras || []).forEach(function (x) { h += row(x[0], esc(x[1])); });
    if (e.about) h += row('About', esc(e.about));
    h += '</dl><div class="mcal-ev__btns"><a class="mcal-btn mcal-btn--gold" href="' + esc(D.ics + '&ev=' + encodeURIComponent(e.id)) + '">' + icon('add') + '<span>Add to my calendar</span></a>';
    if (e.src === 'group') h += '<button type="button" class="mcal-btn mcal-star" data-star="' + esc(e.key) + '" aria-pressed="' + (mine[e.key] ? 'true' : 'false') + '">' + icon('star') + '<span>' + (mine[e.key] ? 'In My groups' : 'Add to My groups') + '</span></button>';
    if (e.url) h += '<a class="mcal-btn" href="' + esc(e.url) + '">' + icon('link') + '<span>' + esc(e.link_text || 'About this program') + '</span></a>';
    return h + '</div></article>';
  }

  /* ---------- Month bar ---------- */
  function renderBar() {
    var p = parts(S.ym + '-01');
    $('mcal-month').innerHTML = esc(MONTHS[p.m - 1]) + ' <em>' + p.y + '</em>';
    var prev = $('mcal-prev'), next = $('mcal-nextm');
    prev.disabled = S.ym <= minYm; next.disabled = S.ym >= maxYm;
    prev.setAttribute('aria-label', prev.disabled ? 'No earlier months' : 'Previous month, ' + monthName(addMonths(S.ym, -1)));
    next.setAttribute('aria-label', next.disabled ? 'No later months' : 'Next month, ' + monthName(addMonths(S.ym, 1)));
    var t = todayStr(), tm = t.slice(0, 7), bar = $('mcal-progress');
    $('mcal-today').disabled = false;
    $('mcal-today').className = 'mcal-pill' + (S.ym === tm ? ' is-here' : '');
    if (bar) { var frac = S.ym < tm ? 1 : S.ym > tm ? 0 : parts(t).d / daysIn(p.y, p.m); bar.firstChild.style.width = Math.round(frac * 1000) / 10 + '%'; bar.className = 'mcal-progress' + (S.ym === tm ? ' is-now' : ''); }
    var ed = $('mcal-edit'), mo = D.months[S.ym];
    if (ed) { if (mo && mo.edit) { ed.href = mo.edit; ed.textContent = (mo.posted ? 'Edit the ' : 'Add the ') + monthName(S.ym) + ' calendar text'; ed.hidden = false; } else ed.hidden = true; }
  }

  /* ---------- Month view ---------- */
  function renderGrid(dir) {
    var p = parts(S.ym + '-01'), first = new Date(p.y, p.m - 1, 1).getDay(), n = daysIn(p.y, p.m), t = todayStr(), rows = Math.ceil((first + n) / 7), h = '';
    var prevN = daysIn(p.m === 1 ? p.y - 1 : p.y, p.m === 1 ? 12 : p.m - 1), on = filtering();
    if (!S.focus || S.focus.slice(0, 7) !== S.ym) S.focus = t.slice(0, 7) === S.ym ? t : S.ym + '-01';
    h += '<div class="mcal-weeks" role="grid" aria-label="' + esc(MONTHS[p.m - 1] + ' ' + p.y) + '"><div class="mcal-dow" role="row">';
    DAYS.forEach(function (d, i) { h += '<span role="columnheader" aria-label="' + d + '" class="' + (i === 0 || i === 6 ? 'is-wknd' : '') + '"><b>' + d.slice(0, 3) + '</b><i>' + d.slice(3) + '</i></span>'; });
    h += '</div>';
    for (var r = 0; r < rows; r++) {
      h += '<div class="mcal-week" role="row">';
      for (var c = 0; c < 7; c++) {
        var day = r * 7 + c - first + 1, wk = (c === 0 || c === 6) ? ' is-wknd' : '';
        if (day < 1 || day > n) { h += '<div class="mcal-day is-out' + wk + '" role="gridcell" aria-hidden="true"><span class="mcal-day__num">' + (day < 1 ? prevN + day : day - n) + '</span></div>'; continue; }
        var date = S.ym + '-' + pad(day), list = dayEvents(date), all = dayEvents(date, true), cls = 'mcal-day' + wk;
        if (date === t) cls += ' is-today'; if (date < t) cls += ' is-past'; if (list.length) cls += ' has-ev'; if (on && !list.length) cls += ' is-dim';
        var dots = '', shown = list.slice(0, 4);
        shown.forEach(function (e) { dots += '<i class="c-' + esc(e.cat) + '"></i>'; });
        if (list.length > shown.length) dots += '<b>+' + (list.length - shown.length) + '</b>';
        h += '<div class="' + cls + '" role="gridcell" data-date="' + date + '">' +
          '<button type="button" class="mcal-day__btn" data-date="' + date + '" tabindex="' + (date === S.focus ? '0' : '-1') + '" aria-label="' + esc(dayLabel(date, list)) + '">' +
          '<span class="mcal-day__num">' + day + '</span>' + (date === t ? '<span class="mcal-day__tag">Today</span>' : '') + '<span class="mcal-day__dots" aria-hidden="true">' + dots + '</span></button>';
        if (list.length) { h += '<div class="mcal-day__evs">'; list.slice(0, 4).forEach(function (e) { h += chip(e); }); if (list.length > 4) h += '<button type="button" tabindex="-1" class="mcal-more" data-date="' + date + '">+' + (list.length - 4) + ' more</button>'; h += '</div>'; }
        else if (on && all.length) h += '<span class="mcal-day__hid" aria-hidden="true">' + all.length + ' hidden</span>';
        h += '</div>';
      }
      h += '</div>';
    }
    h += '</div>';
    var g = $('mcal-grid'); g.innerHTML = h;
    if (dir && !reduce) { g.className = 'mcal-grid'; void g.offsetWidth; g.className = 'mcal-grid ' + (dir > 0 ? 'slide-next' : 'slide-prev'); }
  }

  /* ---------- List view ---------- */
  function renderList(dir) {
    var list = monthEvents(S.ym), t = todayStr(), h = '', by = {}, dates = [], past = 0, mo = D.months[S.ym];
    list.forEach(function (e) { if (!by[e.date]) { by[e.date] = []; dates.push(e.date); } by[e.date].push(e); });
    var cur = S.ym === t.slice(0, 7), hidePast = cur && !S.showPast && !filtering();
    if (hidePast) dates.forEach(function (d) { if (d < t) past += by[d].length; });
    if (hidePast && past && past === list.length) hidePast = false;
    h += '<h3 class="mcal-list__h">' + esc(monthName(S.ym)) + ', day by day</h3>';
    if (!list.length) {
      h += '<div class="mcal-empty"><h3>' + (filtering() ? 'Nothing in ' + esc(monthName(S.ym)) + ' matches your search or filters.' : (mo && mo.posted ? 'Nothing is on the calendar for ' + esc(monthName(S.ym)) + '.' : 'The ' + esc(monthName(S.ym)) + ' calendar has not been added yet.')) + '</h3><p>' +
        (filtering() ? 'Try another word, or clear the filters to see everything.' : (mo && mo.posted ? '' : 'It is added when the ' + esc(monthName(S.ym)) + ' issue of <em>Connections</em> comes out.')) + '</p>' + (filtering() ? '<button type="button" class="mcal-btn" data-clear="1">Clear search and filters</button>' : '') + '</div>';
    } else {
      if (hidePast && past) h += '<button type="button" class="mcal-earlier" data-past="1">Show earlier in ' + esc(monthName(S.ym)) + ' (' + plural(past, 'meeting', 'meetings') + ')</button>';
      dates.forEach(function (d) {
        if (hidePast && d < t) return;
        var p = parts(d), tag = d === t ? 'Today' : (d === addDays(t, 1) ? 'Tomorrow' : '');
        h += '<section class="mcal-lday' + (d === t ? ' is-today' : '') + (d < t ? ' is-past' : '') + '" data-date="' + d + '"><h4 class="mcal-lday__d"><span class="w">' + DAYS[dowOf(d)].slice(0, 3) + '</span><span class="n">' + p.d + '</span><span class="m">' + MONTHS[p.m - 1].slice(0, 3) + '</span>' + (tag ? '<span class="tag">' + tag + '</span>' : '') + '<span class="sr-only"> ' + esc(dateLong(d)) + '</span></h4><div class="mcal-lday__evs">';
        by[d].forEach(function (e) { h += card(e); });
        h += '</div></section>';
      });
      if (!mo || !mo.posted) h += '<p class="mcal-note">The interest group calendar for ' + esc(monthName(S.ym)) + ' has not been added yet. For now this month shows branch programs only.</p>';
    }
    var el = $('mcal-list'); el.innerHTML = h;
    if (dir && !reduce) { el.className = 'mcal-list'; void el.offsetWidth; el.className = 'mcal-list ' + (dir > 0 ? 'slide-next' : 'slide-prev'); }
  }

  /* ---------- Groups with no date this month ---------- */
  function renderNodate() {
    var mo = D.months[S.ym], list = ((mo && mo.nodate) || []).filter(matchNodate), h = '';
    if (list.length) {
      h += '<div class="mcal-nodate__head"><h3>Also this month</h3><p>Groups with no meeting date in ' + esc(monthName(S.ym)) + '.</p></div><div class="mcal-nodate__grid">';
      list.forEach(function (n) {
        h += '<article class="mcal-rest c-' + esc(n.cat) + '"><h4>' + (mine[n.key] ? '<i class="mcal-mystar" aria-hidden="true">' + icon('star') + '</i>' : '') + esc(n.title) + '</h4>';
        if (n.status) h += '<p class="mcal-rest__s">' + esc(n.status) + '</p>';
        if (n.note) h += '<p>' + esc(n.note) + '</p>';
        if (n.what) h += '<p>' + esc(n.what) + '</p>';
        if (n.when_raw) h += '<p><b>When:</b> ' + esc(n.when_raw) + '</p>';
        if (n.where_raw) h += '<p><b>Where:</b> ' + esc(n.where_raw) + '</p>';
        (n.extras || []).forEach(function (x) { h += '<p><b>' + esc(x[0]) + ':</b> ' + esc(x[1]) + '</p>'; });
        if (n.rsvp_note) h += '<p><b>RSVP:</b> ' + esc(n.rsvp_note) + '</p>';
        if (n.contacts && n.contacts.length) { h += '<div class="mcal-rest__c">'; n.contacts.forEach(function (c) { h += contactHtml(c, 'AAUW ' + shortName(n.title)); }); h += '</div>'; }
        h += '</article>';
      });
      h += '</div>';
    }
    $('mcal-nodate').innerHTML = h;
  }

  /* ---------- Buttons under the calendar ---------- */
  function renderActions() {
    var list = monthEvents(S.ym), mo = D.months[S.ym], h = '', name = monthName(S.ym);
    if (list.length) {
      var href = D.ics + (filtering() ? '&ids=' + encodeURIComponent(list.map(function (e) { return e.id; }).join(',')) : '&ym=' + S.ym);
      h += '<a class="mcal-btn mcal-btn--gold" href="' + esc(href) + '">' + icon('add') + '<span>' + (filtering() ? 'Add these ' + list.length + ' to my calendar' : 'Add all of ' + esc(name) + ' to my calendar') + '</span></a>';
      h += '<button type="button" class="mcal-btn" data-print="1">' + icon('print') + '<span>Print ' + esc(name) + '</span></button>';
    }
    if (mo && mo.issue) h += '<button type="button" class="mcal-btn" data-read="' + esc(mo.issue.read) + '" data-dl="' + esc(mo.issue.dl) + '" data-title="' + esc(mo.issue.title) + '" data-ext="' + esc(mo.issue.ext) + '">' + icon('read') + '<span>Read the ' + esc(name) + ' <em>Connections</em></span></button>';
    if (mo && mo.posted && mo.updated) h += '<p class="mcal-updated">Interest group calendar for ' + esc(name) + ' last updated ' + esc(mo.updated) + '. Times can change; your group leader has the latest word.</p>';
    $('mcal-actions').innerHTML = h;
  }

  /* ---------- The line that says what is showing ---------- */
  function renderStatus(msg) {
    var st = $('mcal-status'), all = monthEvents(S.ym, true), list = monthEvents(S.ym), name = monthName(S.ym), h;
    if (msg) h = esc(msg);
    else if (!filtering()) {
      var g = 0, pr = {}, z = 0; all.forEach(function (e) { if (e.src === 'program') pr[e.pid] = 1; else g++; if (e.mode === 'zoom') z++; });
      var np = Object.keys(pr).length, bits = [];
      if (g) bits.push(plural(g, 'group meeting', 'group meetings')); if (np) bits.push(plural(np, 'branch program', 'branch programs'));
      h = bits.length ? '<b>' + esc(name) + ':</b> ' + bits.join(' and ') + (z ? ', ' + z + ' on Zoom' : '') + '.' : '<b>' + esc(name) + ':</b> nothing on the calendar yet.';
    } else {
      h = 'Showing <b>' + list.length + '</b> of ' + all.length + ' in ' + esc(name) + '.';
      if (F.q || F.group || F.mine) {
        var other = {}; EV.forEach(function (e) { var ym = e.date.slice(0, 7); if (ym !== S.ym && match(e)) other[ym] = (other[ym] || 0) + 1; });
        var ks = Object.keys(other).sort();
        if (ks.length) h += ' <span class="mcal-other">Also in: ' + ks.map(function (ym) { return '<button type="button" data-goto="' + ym + '">' + esc(monthName(ym)) + ' (' + other[ym] + ')</button>'; }).join(' ') + '</span>';
      }
    }
    st.innerHTML = h; $('mcal-clear').hidden = !filtering();
  }
  function renderFilters() {
    var sel = $('mcal-group'), keys = Object.keys(groupNames).sort(function (a, b) { return groupNames[a].localeCompare(groupNames[b]); }), h = '<option value="">All groups</option>';
    keys.forEach(function (k) { h += '<option value="' + esc(k) + '"' + (F.group === k ? ' selected' : '') + '>' + (mine[k] ? '★ ' : '') + esc(groupNames[k]) + '</option>'; });
    sel.innerHTML = h; sel.value = F.group;
    Array.prototype.forEach.call(root.querySelectorAll('[data-mode]'), function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-mode') === F.mode)); });
    Array.prototype.forEach.call(root.querySelectorAll('[data-cat]'), function (b) { b.setAttribute('aria-pressed', String(!!F.cats[b.getAttribute('data-cat')])); });
    var mb = $('mcal-mine'); mb.setAttribute('aria-pressed', String(F.mine));
    var nm = 0; for (var k in mine) if (mine[k]) nm++;
    mb.innerHTML = icon('star') + ' My groups' + (nm ? ' <b>' + nm + '</b>' : '');
    var tg = $('mcal-ftoggle'); if (tg) tg.className = 'mcal-filters__toggle' + (filtering() ? ' is-on' : '');
  }

  function render(dir, msg) {
    root.setAttribute('data-view', S.view);
    Array.prototype.forEach.call(root.querySelectorAll('.mcal-views [data-view]'), function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-view') === S.view)); });
    renderBar(); renderGrid(dir); renderList(dir); renderNodate(); renderActions(); renderStatus(msg);
  }

  /* ---------- Moving between months ---------- */
  function clampYm(ym) { return ym < minYm ? minYm : (ym > maxYm ? maxYm : ym); }
  function setHash(h) { try { window.history.replaceState(null, '', '#' + h); } catch (e) {} }
  function setMonth(ym, focusDate, keepFocus) {
    ym = clampYm(ym); var dir = ym > S.ym ? 1 : (ym < S.ym ? -1 : 0);
    S.ym = ym; S.showPast = false; S.focus = focusDate && focusDate.slice(0, 7) === ym ? focusDate : null;
    render(dir); setHash(ym);
    if (keepFocus) { var b = root.querySelector('.mcal-day__btn[data-date="' + S.focus + '"]'); if (b) b.focus(); }
  }

  /* ---------- The details panel ---------- */
  var drawer = $('mcal-drawer'), shade = $('mcal-shade');
  function neighbour(date, step) { var i = eventDates.indexOf(date), j; if (i < 0) { for (j = 0; j < eventDates.length; j++) if (eventDates[j] > date) break; i = step > 0 ? j - 1 : j; } return eventDates[i + step] || null; }
  function drawDrawer() {
    var date = S.drawer, list = dayEvents(date, true), t = todayStr(), h = '';
    $('mcal-drawer-k').textContent = date === t ? 'Today' : (date === addDays(t, 1) ? 'Tomorrow' : (list.length ? plural(list.length, 'thing', 'things') + ' on the calendar' : 'Nothing on the calendar'));
    $('mcal-drawer-h').textContent = dateLong(date) + ', ' + date.slice(0, 4);
    if (!list.length) h = '<p class="mcal-drawer__none">Nothing is on the calendar for this day.</p>';
    list.forEach(function (e) { h += detail(e, list.length > 1 && e.id === S.drawerEv); });
    $('mcal-drawer-body').innerHTML = h;
    var pv = neighbour(date, -1), nx = neighbour(date, 1), bp = $('mcal-day-prev'), bn = $('mcal-day-next');
    bp.disabled = !pv; bn.disabled = !nx;
    bp.querySelector('span').innerHTML = pv ? '<i>Earlier: </i>' + DAYS[dowOf(pv)].slice(0, 3) + ', ' + MONTHS[parts(pv).m - 1].slice(0, 3) + ' ' + parts(pv).d : 'Nothing earlier';
    bn.querySelector('span').innerHTML = nx ? '<i>Later: </i>' + DAYS[dowOf(nx)].slice(0, 3) + ', ' + MONTHS[parts(nx).m - 1].slice(0, 3) + ' ' + parts(nx).d : 'Nothing later';
  }
  function openDay(date, evId, opener) {
    if (!drawer) return;
    var was = S.drawer; S.drawer = date; S.drawerEv = evId || null; if (!was) S.opener = opener || document.activeElement;
    drawDrawer();
    if (!was) { drawer.hidden = false; shade.hidden = false; document.body.classList.add('mcal-open'); void drawer.offsetWidth; drawer.classList.add('is-open'); shade.classList.add('is-open'); }
    setHash(date);
    var body = $('mcal-drawer-body'); body.scrollTop = 0;
    var target = evId ? document.getElementById('mcal-ev-' + evId) : null;
    if (target && target.previousElementSibling) { try { target.scrollIntoView({ block: 'start' }); } catch (e) { body.scrollTop = target.offsetTop; } }
    $('mcal-drawer-h').focus();
  }
  function closeDrawer() {
    if (!S.drawer) return;
    S.drawer = null; drawer.classList.remove('is-open'); shade.classList.remove('is-open'); document.body.classList.remove('mcal-open');
    var done = function () { if (!S.drawer) { drawer.hidden = true; shade.hidden = true; } };
    if (reduce) done(); else setTimeout(done, 260);
    setHash(S.ym);
    var o = S.opener; S.opener = null;
    if (o && document.body.contains(o)) o.focus(); else { var b = root.querySelector('.mcal-day__btn[tabindex="0"]'); if (b) b.focus(); }
  }
  function stepDay(step) {
    var d = neighbour(S.drawer, step); if (!d) return;
    if (d.slice(0, 7) !== S.ym) { S.ym = clampYm(d.slice(0, 7)); S.focus = d; render(step); } else { S.focus = d; renderGrid(0); }
    S.opener = root.querySelector('.mcal-day__btn[data-date="' + d + '"]') || S.opener;
    S.drawer = d; S.drawerEv = null; drawDrawer(); setHash(d); $('mcal-drawer-body').scrollTop = 0; $('mcal-drawer-h').focus();
  }
  if (drawer) {
    $('mcal-drawer-close').addEventListener('click', closeDrawer);
    shade.addEventListener('click', closeDrawer);
    $('mcal-day-prev').addEventListener('click', function () { stepDay(-1); });
    $('mcal-day-next').addEventListener('click', function () { stepDay(1); });
    drawer.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' || e.key === 'Esc') { e.preventDefault(); closeDrawer(); return; }
      if (e.key !== 'Tab') return;
      var f = Array.prototype.filter.call(drawer.querySelectorAll('a[href], button:not([disabled])'), function (x) { return x.offsetParent !== null; });
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1], a = document.activeElement;
      if (e.shiftKey && (a === first || a === $('mcal-drawer-h') || !drawer.contains(a))) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && (a === last || !drawer.contains(a))) { e.preventDefault(); first.focus(); }
    });
  }

  /* ---------- Next up, with a live countdown ---------- */
  var nextEl = $('mcal-next'), nextEv = null, nextKey = '';
  function findNext() {
    var now = Date.now() / 1000, t = todayStr(), only = hasMine(), best = null, bestK = 0, i, e, end, k;
    for (i = 0; i < EV.length; i++) {
      e = EV[i]; if (e.date < t) continue;
      if (only && e.src !== 'program' && !mine[e.key]) continue;
      if (e.span && e.span[0] > 1 && e.date > t) continue;
      if (e.time) { end = e.ts + (e.end ? Math.max(1800, (+e.end.slice(0, 2) * 60 + +e.end.slice(3, 5) - +e.time.slice(0, 2) * 60 - +e.time.slice(3, 5)) * 60) : 7200); if (end <= now) continue; k = e.ts; }
      else k = e.ts + 43200;
      if (!best || k < bestK) { best = e; bestK = k; }
    }
    return best;
  }
  function drawNext() {
    if (!nextEl) return;
    var e = findNext(), t = todayStr(), key = (e ? e.id : '') + '|' + t + '|' + hasMine();
    if (key === nextKey) return; nextKey = key; nextEv = e;
    if (!e) { nextEl.hidden = true; return; }
    var day = e.date === t ? 'Today' : (e.date === addDays(t, 1) ? 'Tomorrow' : '');
    $('mcal-next-k').textContent = hasMine() ? 'Next up for my groups' : 'Next up';
    $('mcal-next-body').innerHTML = '<button type="button" class="mcal-next__ev c-' + esc(e.cat) + '" data-ev="' + esc(e.id) + '" data-date="' + e.date + '">' +
      '<span class="mcal-next__when">' + (day ? '<b>' + day + '</b> ' : '') + esc(dateLong(e.date)) + (e.time ? ' at ' + esc(timeLabel(e.time).replace('Noon', 'noon')) : '') + '</span>' +
      '<span class="mcal-next__name">' + esc(e.title) + '</span>' + (e.what ? '<span class="mcal-next__what">' + esc(e.what) + '</span>' : '') +
      '<span class="mcal-next__where">' + (e.mode === 'zoom' ? '<span class="mcal-zoom">' + icon('video') + 'On Zoom</span>' : (whereLine(e) ? icon('pin') + '<span>' + esc(e.place || whereLine(e)) + '</span>' : '')) + '<span class="mcal-next__go">See details ' + icon('go') + '</span></span></button>' +
      '<div class="mcal-count" id="mcal-count" aria-hidden="true"></div><p class="sr-only" id="mcal-count-sr"></p>';
    nextEl.hidden = false; tick();
  }
  function tick() {
    var el = $('mcal-count'); if (!el || !nextEv) return;
    var e = nextEv, now = Date.now() / 1000, left = Math.floor(e.ts - now), h, sr;
    if (!e.time) { var dd = Math.max(0, Math.round((new Date(parts(e.date).y, parts(e.date).m - 1, parts(e.date).d) - new Date(parts(todayStr()).y, parts(todayStr()).m - 1, parts(todayStr()).d)) / 86400000)); h = dd === 0 ? '<span class="mcal-count__now">Happening today</span>' : '<span><b>' + dd + '</b>' + (dd === 1 ? 'day' : 'days') + ' to go</span>'; sr = dd === 0 ? 'Today.' : 'In ' + plural(dd, 'day', 'days') + '.'; }
    else if (left <= 0) { h = '<span class="mcal-count__now">Happening now</span>'; sr = 'Happening now.'; }
    else {
      var d = Math.floor(left / 86400), hr = Math.floor((left % 86400) / 3600), mi = Math.floor((left % 3600) / 60), se = left % 60;
      h = '<span><b>' + d + '</b>' + (d === 1 ? 'day' : 'days') + '</span><span><b>' + pad(hr) + '</b>' + (hr === 1 ? 'hour' : 'hours') + '</span><span><b>' + pad(mi) + '</b>min</span>' + (reduce ? '' : '<span class="mcal-count__s"><b>' + pad(se) + '</b>sec</span>');
      sr = 'Starts in ' + (d ? plural(d, 'day', 'days') + ' and ' : '') + plural(hr, 'hour', 'hours') + '.';
    }
    if (el.innerHTML !== h) el.innerHTML = h;
    var s = $('mcal-count-sr'); if (s && s.textContent !== sr) s.textContent = sr;
  }
  setInterval(function () { drawNext(); tick(); }, reduce ? 30000 : 1000);

  /* ---------- Printing ---------- */
  function buildPrint() {
    var list = monthEvents(S.ym), mo = D.months[S.ym], h = '<h1>AAUW Ann Arbor: interest group calendar</h1><h2>' + esc(monthName(S.ym) + ' ' + S.ym.slice(0, 4)) + (filtering() ? ' (selected meetings only)' : '') + '</h2>', last = '';
    list.forEach(function (e) {
      if (e.date !== last) { if (last) h += '</div>'; h += '<div class="mcal-print__day"><h3>' + esc(dateLong(e.date)) + '</h3>'; last = e.date; }
      h += '<div class="mcal-print__ev"><p class="t"><b>' + esc(e.time ? timeLabel(e.time) : chipTime(e)) + '</b> ' + esc(e.title) + (e.mode === 'zoom' ? ' (on Zoom)' : '') + (e.src === 'program' ? ' (branch program)' : '') + '</p>';
      if (e.what) h += '<p>' + (e.src === 'program' ? '' : 'What: ') + esc(e.what) + '</p>';
      if (e.when_note) h += '<p>' + (e.src === 'program' || /^note/i.test(e.when_note) ? '' : 'Note: ') + esc(cap(e.when_note)) + '</p>';
      if (e.mode !== 'zoom' && whereLine(e)) h += '<p>Where: ' + esc(whereLine(e)) + '</p>';
      var who = (e.contacts || []).map(function (c) { return [(c.role ? c.role + ':' : ''), c.name, c.email, c.phone].filter(Boolean).join(' '); });
      if (e.rsvp_note) who.unshift(e.rsvp_note);
      if (who.length) h += '<p>' + esc(e.rsvp_label || 'Contact') + ': ' + esc(who.join('; ')) + '</p>';
      (e.extras || []).forEach(function (x) { h += '<p>' + esc(x[0]) + ': ' + esc(x[1]) + '</p>'; });
      h += '</div>';
    });
    if (last) h += '</div>';
    var nd = ((mo && mo.nodate) || []).filter(matchNodate);
    if (nd.length) {
      h += '<div class="mcal-print__day"><h3>Also this month (no meeting date)</h3>';
      nd.forEach(function (n) {
        var bits = [n.status, n.note, n.what].filter(Boolean); (n.extras || []).forEach(function (x) { bits.push(x[0] + ': ' + x[1]); });
        var who = (n.contacts || []).map(function (c) { return [(c.role ? c.role + ':' : ''), c.name, c.email, c.phone].filter(Boolean).join(' '); });
        h += '<div class="mcal-print__ev"><p class="t">' + esc(n.title) + '</p>' + (bits.length ? '<p>' + esc(bits.join('. ')) + '</p>' : '') + (who.length ? '<p>Contact: ' + esc(who.join('; ')) + '</p>' : '') + '</div>';
      });
      h += '</div>';
    }
    h += '<p class="mcal-print__foot">For members of AAUW Ann Arbor. Printed from the members area of the branch website. Times can change; check with your group.</p>';
    $('mcal-print').innerHTML = h;
  }
  window.addEventListener('beforeprint', buildPrint);

  /* ---------- Clicks ---------- */
  root.addEventListener('click', function (ev) {
    var t = ev.target, b;
    if ((b = up(t, '[data-star]'))) {
      var k = b.getAttribute('data-star'); mine[k] = !mine[k]; if (!mine[k]) delete mine[k]; store('aauwCalMine', mine);
      if (!hasMine()) F.mine = false;
      renderFilters(); render(0, mine[k] ? (groupNames[k] || 'This group') + ' is now in My groups. Choose "My groups" to see only your groups.' : (groupNames[k] || 'This group') + ' was taken out of My groups.');
      if (S.drawer) { drawDrawer(); var again = drawer.querySelector('[data-star="' + k + '"]'); if (again) again.focus(); }
      nextKey = ''; drawNext(); return;
    }
    if ((b = up(t, '.mcal-chip, .mcal-card, .mcal-next__ev'))) { openDay(b.getAttribute('data-date'), b.getAttribute('data-ev'), b.className.indexOf('mcal-chip') > -1 ? root.querySelector('.mcal-day__btn[data-date="' + b.getAttribute('data-date') + '"]') : b); return; }
    if ((b = up(t, '.mcal-more'))) { openDay(b.getAttribute('data-date'), null, root.querySelector('.mcal-day__btn[data-date="' + b.getAttribute('data-date') + '"]')); return; }
    if ((b = up(t, '.mcal-day__btn'))) { pickDay(b); return; }
    if ((b = up(t, '.mcal-day.has-ev'))) { var db = b.querySelector('.mcal-day__btn'); if (db) pickDay(db); return; }
    if ((b = up(t, '[data-view]')) && up(b, '.mcal-views')) { S.view = b.getAttribute('data-view'); store('aauwCalView', S.view); render(0); return; }
    if ((b = up(t, '[data-mode]'))) { F.mode = b.getAttribute('data-mode'); renderFilters(); render(0); return; }
    if ((b = up(t, '[data-cat]'))) { var c = b.getAttribute('data-cat'); F.cats[c] = !F.cats[c]; renderFilters(); render(0); return; }
    if ((b = up(t, '[data-goto]'))) { setMonth(b.getAttribute('data-goto')); return; }
    if ((b = up(t, '[data-past]'))) { S.showPast = true; renderList(0); var f = root.querySelector('.mcal-lday .mcal-card'); if (f) f.focus(); return; }
    if ((b = up(t, '[data-clear]'))) { clearFilters(); return; }
    if ((b = up(t, '[data-print]'))) { buildPrint(); window.print(); return; }
  });
  function pickDay(btn) {
    var date = btn.getAttribute('data-date'); S.focus = date; roving(date);
    if (dayEvents(date).length) openDay(date, null, btn); else renderStatus('Nothing is on the calendar for ' + dateLong(date) + '.');
  }
  function roving(date) { Array.prototype.forEach.call(root.querySelectorAll('.mcal-day__btn'), function (b) { b.tabIndex = b.getAttribute('data-date') === date ? 0 : -1; }); }
  function clearFilters() { F = { mode: 'all', cats: {}, group: '', mine: false, q: '' }; $('mcal-q').value = ''; renderFilters(); render(0); }
  $('mcal-clear').addEventListener('click', function () { clearFilters(); $('mcal-q').focus(); });
  $('mcal-prev').addEventListener('click', function () { setMonth(addMonths(S.ym, -1)); });
  $('mcal-nextm').addEventListener('click', function () { setMonth(addMonths(S.ym, 1)); });
  $('mcal-today').addEventListener('click', function () {
    var t = todayStr(); setMonth(t.slice(0, 7), t);
    var cell = root.querySelector('.mcal-day.is-today'); if (cell) { cell.classList.remove('is-ping'); void cell.offsetWidth; cell.classList.add('is-ping'); }
    renderStatus('Today is ' + dateLong(t) + '.');
  });
  $('mcal-group').addEventListener('change', function () { F.group = this.value; renderFilters(); render(0); });
  $('mcal-mine').addEventListener('click', function () {
    if (!hasMine()) { renderStatus('You have not chosen any groups yet. Open one of your meetings and choose "Add to My groups". This device will remember them.'); return; }
    F.mine = !F.mine; renderFilters(); render(0);
  });
  var qTimer = null;
  $('mcal-q').addEventListener('input', function () { var v = this.value; clearTimeout(qTimer); qTimer = setTimeout(function () { F.q = v.replace(/^\s+|\s+$/g, ''); renderFilters(); render(0); }, 160); });
  $('mcal-q').addEventListener('keydown', function (e) { if (e.key === 'Escape' && this.value) { this.value = ''; F.q = ''; renderFilters(); render(0); } });
  var ft = $('mcal-ftoggle');
  if (ft) ft.addEventListener('click', function () { var open = root.className.indexOf('filters-open') < 0; root.classList.toggle('filters-open', open); ft.setAttribute('aria-expanded', String(open)); if (open) $('mcal-q').focus(); });

  /* ---------- Keyboard in the month: arrows move day by day, Page Up and Page Down change month ---------- */
  $('mcal-grid').addEventListener('keydown', function (e) {
    var b = up(e.target, '.mcal-day__btn'); if (!b) return;
    var date = b.getAttribute('data-date'), k = e.key, to = null;
    if (k === 'ArrowLeft' || k === 'Left') to = addDays(date, -1);
    else if (k === 'ArrowRight' || k === 'Right') to = addDays(date, 1);
    else if (k === 'ArrowUp' || k === 'Up') to = addDays(date, -7);
    else if (k === 'ArrowDown' || k === 'Down') to = addDays(date, 7);
    else if (k === 'Home') to = addDays(date, -dowOf(date));
    else if (k === 'End') to = addDays(date, 6 - dowOf(date));
    else if (k === 'PageUp' || k === 'PageDown') { var ym = addMonths(date.slice(0, 7), k === 'PageUp' ? -1 : 1), d = Math.min(parts(date).d, daysIn(+ym.slice(0, 4), +ym.slice(5, 7))); to = ym + '-' + pad(d); }
    if (!to) return;
    e.preventDefault();
    if (to.slice(0, 7) < minYm || to.slice(0, 7) > maxYm) return;
    if (to.slice(0, 7) !== S.ym) setMonth(to.slice(0, 7), to, true);
    else { S.focus = to; roving(to); var nb = root.querySelector('.mcal-day__btn[data-date="' + to + '"]'); if (nb) nb.focus(); }
  });

  /* ---------- Swipe left or right on a phone to change month ---------- */
  var sx = 0, sy = 0, stage = $('mcal-stage');
  stage.addEventListener('touchstart', function (e) { if (e.touches.length === 1) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; } }, { passive: true });
  stage.addEventListener('touchend', function (e) {
    if (!sx || !e.changedTouches.length || !up(e.target, '#mcal-grid')) { sx = 0; return; }
    var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy; sx = 0;
    if (Math.abs(dx) > 70 && Math.abs(dy) < 45) setMonth(addMonths(S.ym, dx < 0 ? 1 : -1));
  }, { passive: true });

  /* ---------- Start ---------- */
  function fromHash() {
    var h = (window.location.hash || '').replace('#', '');
    if (/^\d{4}-\d{2}-\d{2}$/.test(h) && h.slice(0, 7) >= minYm && h.slice(0, 7) <= maxYm) return { ym: h.slice(0, 7), date: h };
    if (/^\d{4}-\d{2}$/.test(h) && h >= minYm && h <= maxYm) return { ym: h, date: null };
    return null;
  }
  var st = $('mcal-static'); if (st && st.parentNode) st.parentNode.removeChild(st);
  var saved = store('aauwCalView'); if (saved === 'list' || saved === 'month') S.view = saved;
  var start = fromHash(), t0 = todayStr();
  S.ym = start ? start.ym : clampYm(t0.slice(0, 7));
  root.classList.add('is-ready');
  renderFilters(); render(0); drawNext();
  if (start && start.date && (byDate[start.date] || []).length) openDay(start.date, null, root.querySelector('.mcal-day__btn[data-date="' + start.date + '"]'));
  window.addEventListener('hashchange', function () { var h = fromHash(); if (!h) return; if (h.ym !== S.ym) setMonth(h.ym, h.date); if (h.date && h.date !== S.drawer && (byDate[h.date] || []).length) openDay(h.date, null, null); });
})();
