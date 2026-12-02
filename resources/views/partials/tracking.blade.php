{{-- Meta tracking. Rendered only when META_TRACKING_ENABLED and META_PRIVACY_VERIFIED are both true. --}}
@if(app(\App\Services\Tracking\MetaTracker::class)->browserActive())
@php
    $trackingConfig = [
        'pixelId' => (string) config('meta.pixel_id'),
        'mode' => config('meta.consent_mode'),
        'allowed' => array_values((array) config('meta.allowed_events')),
    ];
@endphp
<script>
(function () {
  'use strict';
  var CFG = @json($trackingConfig);
  var STANDARD = ['PageView', 'ViewContent', 'Contact', 'InitiateCheckout', 'Lead'];
  var PRODUCTS = { k50QX: 'gold', nZ9Ql: 'platinum' };
  var started = false;

  function getCookie(name) {
    var m = document.cookie.match('(?:^|; )' + name + '=([^;]*)');
    return m ? decodeURIComponent(m[1]) : '';
  }
  function setCookie(name, value, days) {
    document.cookie = name + '=' + encodeURIComponent(value) + '; path=/; max-age=' + (days * 86400) +
      '; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
  }
  /* Meta Pixel may set its cookies on the parent domain, so clear both forms. */
  function dropCookie(name) {
    setCookie(name, '', 0);
    document.cookie = name + '=; path=/; max-age=0; domain=.' + location.hostname.replace(/^www\./, '');
  }
  function consented() {
    if (navigator.globalPrivacyControl) return false;
    var c = getCookie('rms_consent');
    return CFG.mode === 'opt_out' ? c !== 'denied' : c === 'granted';
  }
  function newId() {
    var r = (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 12);
    return 'b_' + r;
  }
  function onReady(fn) {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn, { once: true }); else fn();
  }

  /* First-party attribution: UTM values, landing path and referring site. */
  function saveAttribution() {
    var q = new URLSearchParams(location.search);
    var keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
    var data = {};
    try { data = JSON.parse(getCookie('rms_attr') || '{}'); } catch (e) {}
    if (keys.some(function (k) { return q.get(k); })) {
      keys.forEach(function (k) { if (q.get(k)) data[k] = q.get(k).slice(0, 150); else delete data[k]; });
    }
    if (!data.landing) data.landing = location.pathname.slice(0, 150);
    if (!data.referrer && document.referrer) {
      try { var h = new URL(document.referrer).hostname; if (h !== location.hostname) data.referrer = h; } catch (e) {}
    }
    setCookie('rms_attr', JSON.stringify(data), 90);
    var click = q.get('fbclid');
    if (click && /^[A-Za-z0-9_\-]{1,500}$/.test(click) && getCookie('_fbc').indexOf(click) === -1) {
      setCookie('_fbc', 'fb.1.' + Date.now() + '.' + click, 90);
    }
  }

  function loadPixel() {
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
    /* No automatic button or form scraping: only the events below are sent. */
    window.fbq('set', 'autoConfig', false, CFG.pixelId);
    window.fbq('init', CFG.pixelId);
  }

  function pixel(name, params, id) {
    if (CFG.allowed.indexOf(name) === -1 || !window.fbq) return;
    window.fbq(STANDARD.indexOf(name) > -1 ? 'trackSingle' : 'trackSingleCustom', CFG.pixelId, name, params || {}, { eventID: id });
  }

  var nativeFetch = window.fetch.bind(window);

  /* Pixel and server copy share one event id so Meta counts them once. */
  function track(name, params) {
    if (!started || !consented()) return;
    var id = newId();
    pixel(name, params, id);
    var token = document.querySelector('meta[name="csrf-token"]');
    nativeFetch('/t/event', {
      method: 'POST', keepalive: true, credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.content : '' },
      body: JSON.stringify({ event: name, event_id: id, params: params || {} })
    }).catch(function () {});
  }

  function start() {
    if (started || !consented()) return;
    started = true;
    saveAttribution();
    loadPixel();
    onReady(function () {
      track('PageView');
      if (location.pathname === '/community') track('ViewContent', { content_name: 'community' });
      observePricing();
    });
  }

  /* Lead events: the server decides success and supplies the shared event id.
     The page's own request and response are passed through untouched. */
  window.fetch = function (input) {
    var request = nativeFetch.apply(null, arguments);
    if (typeof input === 'string' && /^\/(contact\/lead|contact\/message|popup\/lead)$/.test(input)) {
      request.then(function (res) { return res.clone().json(); }).then(function (body) {
        var t = body && body.tracking;
        if (t && started && consented()) pixel(t.event, t.params, t.event_id);
      }).catch(function () {});
    }
    return request;
  };

  function gateOpen() {
    var o = document.getElementById('rms-overlay');
    return !!o && !o.classList.contains('rms-hidden');
  }

  function observePricing() {
    var section = document.getElementById('services');
    if (!section || !('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting && !gateOpen()) { io.disconnect(); track('PricingViewed', { content_name: 'pricing' }); }
    }, { threshold: 0.2 });
    io.observe(section);
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[href]') : null;
    if (!a) return;
    var href = a.getAttribute('href') || '';
    var where = location.pathname || '/';
    if (href.indexOf('tel:') === 0) return track('Contact', { method: 'phone', location: where });
    if (href.indexOf('mailto:') === 0) return track('Contact', { method: 'email', location: where });
    var pay = href.match(/(?:fanbasis\.com\/agency-checkout\/[^\/]+|commas\.com\/checkout)\/([A-Za-z0-9]+)/);
    if (pay) return track('InitiateCheckout', { content_ids: [PRODUCTS[pay[1]] || pay[1]], content_type: 'product', location: where });
    if (href.indexOf('skool.com/') > -1) return track('InitiateCheckout', { content_ids: ['community'], content_type: 'product', location: where });
    if (href === '/appointments' || href === '#booking') return track('BookingStarted', { location: where });
    if (href === '#start') return track('ReviewButtonClick', { location: where });
    if (/\bbtn-(gold|forest|outline-gold)\b/.test(a.className)) {
      var target = href.replace(/[^A-Za-z0-9_\-\/]/g, '').slice(0, 60);
      track('CTAClick', { content_name: target || 'link', location: where });
    }
  }, true);

  /* Only the fact that a form was started is sent, never what was typed or chosen. */
  var forms = {};
  function formStarted(id, name) {
    if (!started || forms[id]) return;
    forms[id] = true;
    track('FormStarted', { content_name: name });
  }
  document.addEventListener('focusin', function (e) {
    if (e.target.closest && e.target.closest('#credit-review-form')) formStarted('review', 'review_form');
  }, true);
  document.addEventListener('click', function (e) {
    if (e.target.closest && e.target.closest('#rms-root .rms-option')) formStarted('popup', 'popup_form');
  }, true);

  var depths = [25, 50, 75, 90];
  window.addEventListener('scroll', function () {
    if (!started || gateOpen() || !depths.length) return;
    var max = document.documentElement.scrollHeight - window.innerHeight;
    if (max <= 0) return;
    var pct = (window.scrollY / max) * 100;
    while (depths.length && pct >= depths[0]) track('ScrollDepth', { percent: depths.shift(), location: location.pathname });
  }, { passive: true });

  var seen = {};
  function videoStep(video, pct) {
    if (!started) return;
    var n = Array.prototype.indexOf.call(document.getElementsByTagName('video'), video) + 1;
    var key = n + ':' + pct;
    if (seen[key]) return;
    seen[key] = true;
    track('VideoProgress', { video: 'video_' + n, percent: pct, location: location.pathname });
  }
  document.addEventListener('play', function (e) { if (e.target.tagName === 'VIDEO') videoStep(e.target, 0); }, true);
  document.addEventListener('ended', function (e) { if (e.target.tagName === 'VIDEO') videoStep(e.target, 100); }, true);
  document.addEventListener('timeupdate', function (e) {
    var v = e.target;
    if (v.tagName !== 'VIDEO' || !v.duration) return;
    [25, 50, 75].forEach(function (p) { if ((v.currentTime / v.duration) * 100 >= p) videoStep(v, p); });
  }, true);

  /* Consent banner and preference control */
  function banner() {
    if (document.getElementById('rms-consent-bar')) return;
    var bar = document.createElement('div');
    bar.id = 'rms-consent-bar';
    bar.setAttribute('role', 'region');
    bar.setAttribute('aria-label', 'Cookie preferences');
    bar.style.cssText = 'position:fixed;left:12px;right:12px;bottom:12px;max-width:640px;margin:0 auto;z-index:2147483000;background:#111;color:#fff;border:1px solid rgba(203,149,21,.5);border-radius:14px;padding:14px 16px;font:13px/1.5 Inter,system-ui,sans-serif;display:flex;flex-wrap:wrap;gap:10px;align-items:center;box-shadow:0 10px 40px rgba(0,0,0,.6)';
    bar.innerHTML = '<span style="flex:1 1 260px">We use cookies, including Meta Pixel, to measure our advertising. <a href="/terms#privacy" style="color:#e8b830;text-decoration:underline">Privacy Policy</a></span>' +
      '<button type="button" data-choice="denied" style="padding:9px 18px;border-radius:999px;border:1px solid rgba(255,255,255,.35);background:transparent;color:#fff;cursor:pointer">Decline</button>' +
      '<button type="button" data-choice="granted" style="padding:9px 18px;border-radius:999px;border:0;background:#CB9515;color:#000;font-weight:700;cursor:pointer">Accept</button>';
    /* Stops the quiz popup's focus trap from stealing focus from these buttons. */
    bar.addEventListener('focusin', function (e) { e.stopPropagation(); });
    bar.addEventListener('click', function (e) {
      var choice = e.target.getAttribute && e.target.getAttribute('data-choice');
      if (!choice) return;
      setCookie('rms_consent', choice, 180);
      bar.remove();
      if (choice === 'granted') { start(); return; }
      ['_fbp', '_fbc', 'rms_attr'].forEach(dropCookie);
      if (started) location.reload();
    });
    document.body.appendChild(bar);
  }
  window.rmsCookiePreferences = function () { banner(); return false; };

  start();
  onReady(function () { if (CFG.mode === 'opt_in' && !getCookie('rms_consent') && !navigator.globalPrivacyControl) banner(); });
})();
</script>
@endif
