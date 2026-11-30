/* Rego Technology – web presentation player (1920×1080 slides, scaled to the screen) */
(function () {
  var D = document, W = window;
  var deck = D.getElementById('rs-deck'), stage = D.getElementById('rs-stage');
  if (!deck || !stage) return;
  var S = [].slice.call(stage.children).filter(function (e) { return e.tagName === 'SECTION'; });
  var N = S.length, cur = -1, busy = false;
  var reduce = W.matchMedia && W.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var nEl = D.querySelector('.rs-n'), prog = D.querySelector('.rs-prog');
  var EASE = 'cubic-bezier(.7,0,.2,1)';

  function fit() {
    var s = Math.min(W.innerWidth / 1920, W.innerHeight / 1080);
    stage.style.transform = 'translate(-50%,-50%) scale(' + s + ')';
  }
  fit(); W.addEventListener('resize', fit);

  /* load media of a slide only when it (or a neighbour) is about to show */
  function hydrate(i) {
    var s = S[i]; if (!s || s._h) return; s._h = 1;
    [].forEach.call(s.querySelectorAll('img[data-src]'), function (im) { im.src = im.getAttribute('data-src'); });
    [].forEach.call(s.querySelectorAll('video[data-poster]'), function (v) { if (v.getAttribute('data-poster')) v.poster = v.getAttribute('data-poster'); });
  }
  function videos(i, play) {
    var s = S[i]; if (!s) return;
    [].forEach.call(s.querySelectorAll('video'), function (v) {
      if (play) {
        if (!v.src) { v.src = v.getAttribute('data-src'); }
        v.muted = true; v.currentTime = 0;
        var p = v.play(); if (p && p.catch) p.catch(function () {});
      } else { v.pause(); }
    });
  }

  /* build-in animations: data-build-in="rise order 2 auto" */
  var KF = {
    fade: [{ opacity: 0 }, { opacity: 1 }],
    rise: [{ opacity: 0, translate: '0 44px' }, { opacity: 1, translate: '0 0' }],
    scale: [{ opacity: 0, scale: '.92' }, { opacity: 1, scale: '1' }],
    pop: [{ opacity: 0, scale: '.8' }, { opacity: 1, scale: '1' }],
    left: [{ opacity: 0, translate: '-70px 0' }, { opacity: 1, translate: '0 0' }],
    right: [{ opacity: 0, translate: '70px 0' }, { opacity: 1, translate: '0 0' }]
  };
  function builds(i, base) {
    if (reduce || !S[i].animate) return;
    [].forEach.call(S[i].querySelectorAll('[data-build-in]'), function (el) {
      var t = (el.getAttribute('data-build-in') || '').split(/\s+/);
      var kind = KF[t[0]] ? t[0] : 'fade', ord = 1;
      for (var k = 1; k < t.length; k++) { if (/^\d+$/.test(t[k])) { ord = +t[k]; break; } }
      if (el._a) el._a.cancel();
      el._a = el.animate(KF[kind], { duration: 650, delay: base + (ord - 1) * 190, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' });
    });
  }

  function go(n, dir) {
    if (n < 0 || n >= N || n === cur || busy) return;
    dir = dir || (n > cur ? 1 : -1);
    var prev = cur, A = S[prev], B = S[n];
    hydrate(n); hydrate(n + 1); hydrate(n + 2); hydrate(n - 1);
    cur = n;
    B.classList.add('on');
    var tr = (B.getAttribute('data-transition') || 'fade');
    if (A) {
      A.classList.remove('on'); A.classList.add('out');
      videos(prev, false);
      if (!reduce && B.animate && prev !== -1) {
        busy = true;
        var d = 700, done = function () { A.classList.remove('out'); busy = false; };
        if (tr === 'push') {
          A.animate([{ transform: 'translateX(0)' }, { transform: 'translateX(' + (-100 * dir) + '%)' }], { duration: d, easing: EASE });
          B.animate([{ transform: 'translateX(' + (100 * dir) + '%)' }, { transform: 'translateX(0)' }], { duration: d, easing: EASE }).onfinish = done;
        } else {
          B.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 550, easing: 'ease' }).onfinish = done;
        }
        builds(n, tr === 'push' ? 380 : 220);
      } else { A.classList.remove('out'); builds(n, 0); }
    } else { builds(n, 150); }
    videos(n, true);
    if (nEl) nEl.textContent = (n + 1) + ' / ' + N;
    if (prog) prog.style.width = ((n + 1) / N * 100) + '%';
    try { history.replaceState(null, '', '#' + (n + 1)); } catch (e) {}
  }
  function next() { go(cur + 1, 1); }
  function prev() { go(cur - 1, -1); }

  /* keyboard */
  D.addEventListener('keydown', function (e) {
    if (e.target && /INPUT|TEXTAREA/.test(e.target.tagName)) return;
    var k = e.key;
    if (k === 'ArrowRight' || k === 'ArrowDown' || k === 'PageDown' || k === ' ' || k === 'Enter') { e.preventDefault(); next(); }
    else if (k === 'ArrowLeft' || k === 'ArrowUp' || k === 'PageUp' || k === 'Backspace') { e.preventDefault(); prev(); }
    else if (k === 'Home') { e.preventDefault(); go(0, -1); }
    else if (k === 'End') { e.preventDefault(); go(N - 1, 1); }
    else if (k === 'f' || k === 'F') { full(); }
    wake();
  });

  /* click: right part → next, left third → previous */
  deck.addEventListener('click', function (e) {
    if (e.target.closest('a,button,.rs-bar')) return;
    if (e.clientX < W.innerWidth / 3) prev(); else next();
  });

  /* swipe */
  var sx = 0, sy = 0, st = 0;
  deck.addEventListener('touchstart', function (e) { var t = e.touches[0]; sx = t.clientX; sy = t.clientY; st = Date.now(); }, { passive: true });
  deck.addEventListener('touchend', function (e) {
    var t = e.changedTouches[0], dx = t.clientX - sx, dy = t.clientY - sy;
    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.3 && Date.now() - st < 800) { if (dx < 0) next(); else prev(); }
  }, { passive: true });

  /* buttons + fullscreen */
  function full() {
    var el = D.documentElement;
    if (!D.fullscreenElement && !D.webkitFullscreenElement) { (el.requestFullscreen || el.webkitRequestFullscreen || function () {}).call(el); }
    else { (D.exitFullscreen || D.webkitExitFullscreen || function () {}).call(D); }
  }
  [].forEach.call(D.querySelectorAll('[data-rs]'), function (b) {
    b.addEventListener('click', function (e) {
      e.stopPropagation();
      var a = b.getAttribute('data-rs');
      if (a === 'prev') prev(); else if (a === 'next') next(); else if (a === 'full') full();
    });
  });

  /* show controls on activity */
  var tm;
  function wake() { D.body.classList.add('rs-show'); clearTimeout(tm); tm = setTimeout(function () { D.body.classList.remove('rs-show'); }, 2600); }
  D.addEventListener('mousemove', wake); D.addEventListener('touchstart', wake, { passive: true });
  var hint = D.querySelector('.rs-hint'); if (hint) setTimeout(function () { hint.classList.add('gone'); }, 4500);

  D.addEventListener('visibilitychange', function () { videos(cur, !D.hidden); });

  var h = parseInt((location.hash || '').slice(1), 10);
  go(h >= 1 && h <= N ? h - 1 : 0, 1);
  wake();
})();
