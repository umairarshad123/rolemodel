{{-- ================== CREDIT POPUP GATE (ISOLATED) ==================
     Role Model Solutions — 5-step credit quiz that gates the site.
     No close button, no click-outside, no Escape: the only way past it
     is to submit. Unlocks for GATE_TTL after a successful submit.
     Every rule is scoped to #rms-root so nothing leaks into the page.
===================================================================== --}}
<style>
  /* Freeze the page behind the gate */
  html.rms-locked, body.rms-locked{ overflow:hidden !important; }

  #rms-root, #rms-root * { box-sizing:border-box; font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; }

  #rms-root .rms-overlay{
    position:fixed; inset:0; display:flex; justify-content:center; align-items:center;
    background:rgba(6,6,6,.92); backdrop-filter:blur(14px); -webkit-backdrop-filter:blur(14px);
    z-index:2147483000; animation:rmsFadeIn .3s ease;
    min-height:100dvh; padding:12px; overscroll-behavior:contain;
  }
  #rms-root .rms-overlay.rms-hidden{ display:none; }
  @keyframes rmsFadeIn{ from{opacity:0} to{opacity:1} }

  #rms-root .rms-card{
    background:#fff; border-radius:20px; box-shadow:0 20px 60px rgba(0,0,0,.55);
    animation:rmsSlideUp .3s ease; position:relative; overflow:visible;
    width:min(92vw,640px); max-width:640px; max-height:calc(100dvh - 24px);
    display:flex; flex-direction:column;
  }
  @keyframes rmsSlideUp{ from{transform:translateY(50px);opacity:0} to{transform:translateY(0);opacity:1} }

  #rms-root .rms-head{
    background:linear-gradient(135deg,#255F4B 0%,#1a4534 100%);
    padding:24px 24px 16px; border-radius:20px 20px 0 0; flex:none;
  }
  #rms-root .rms-brand{
    display:block; color:#CB9515; font-size:11px; font-weight:700;
    letter-spacing:.14em; text-transform:uppercase; margin-bottom:14px;
  }

  #rms-root .rms-numbers{ display:flex; justify-content:space-between; margin-bottom:14px; }
  #rms-root .rms-num{
    width:44px; height:44px; border-radius:50%; display:flex; align-items:center; justify-content:center;
    background:rgba(255,255,255,.14); color:rgba(255,255,255,.6); font-weight:700; font-size:18px; transition:all .3s ease;
  }
  #rms-root .rms-num.rms-active{ background:#CB9515; color:#0a0a0a; transform:scale(1.05); }

  #rms-root .rms-steps{ display:flex; gap:12px; margin-top:14px; }
  #rms-root .rms-step{ flex:1; height:6px; background:rgba(255,255,255,.18); border-radius:10px; transition:background .3s ease; }
  #rms-root .rms-step.rms-active{ background:#CB9515; }

  #rms-root .rms-body{ padding:32px 28px 26px; overflow:auto; -webkit-overflow-scrolling:touch; }
  #rms-root h2{ color:#1a1a1a; font-size:26px; margin:0 0 8px; font-weight:700; font-family:'Playfair Display',Georgia,serif; }
  #rms-root .rms-sub{ color:#666; font-size:14px; margin:0 0 22px; }

  #rms-root .rms-option{
    background:#f8f8f6; border:2px solid transparent; border-radius:12px; padding:14px 16px;
    display:flex; gap:12px; align-items:center; cursor:pointer; transition:all .25s ease; margin-bottom:10px;
  }
  #rms-root .rms-option:hover{ background:#fdf6e6; border-color:#CB9515; transform:translateX(5px); }
  #rms-root .rms-option.rms-picked{ background:#fdf6e6; border-color:#CB9515; }
  #rms-root .rms-ico{ width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
  #rms-root .rms-opt-title{ font-weight:700; font-size:16px; color:#1a1a1a; margin-bottom:2px; }
  #rms-root .rms-opt-sub{ font-size:13px; color:#666; }

  /* icon chips — brand palette */
  #rms-root .rms-red{background:#fdecea;color:#c62828}
  #rms-root .rms-orange{background:#fdf1e3;color:#b26a00}
  #rms-root .rms-gold{background:#fdf6e6;color:#a87a10}
  #rms-root .rms-forest{background:#e9f2ee;color:#255F4B}
  #rms-root .rms-green{background:#e9f5ec;color:#2e7d32}
  #rms-root .rms-slate{background:#eef0f2;color:#4a5560}

  #rms-root .rms-row{ display:grid; grid-template-columns:1fr 1fr; gap:15px; }
  #rms-root .rms-field{ margin-bottom:16px; }
  #rms-root label{ display:block; color:#1a1a1a; font-weight:600; margin-bottom:8px; font-size:14px; }
  #rms-root input[type="text"],
  #rms-root input[type="email"],
  #rms-root input[type="tel"]{
    width:100%; padding:13px; border:2px solid #e2e2de; border-radius:10px; font-size:15px;
    color:#1a1a1a; background:#fff; transition:all .2s;
  }
  #rms-root input:focus{ outline:none; border-color:#CB9515; background:#fffdf5; }
  #rms-root .rms-err{ color:#c62828; font-size:12px; margin-top:6px; display:none; }
  #rms-root .rms-err.rms-show{ display:block; }

  #rms-root .rms-buttons{ display:flex; gap:15px; margin-top:22px; flex-wrap:wrap; }
  #rms-root .rms-btn{ flex:1; min-height:44px; padding:15px; border:0; border-radius:12px; font-size:16px; font-weight:700; cursor:pointer; transition:all .25s; }
  #rms-root .rms-back{ background:#f0f0ec; color:#333; }
  #rms-root .rms-back:hover{ background:#e4e4de; transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,.1); }
  #rms-root .rms-next{
    background:linear-gradient(135deg,#CB9515 0%,#e8b830 50%,#CB9515 100%);
    color:#0a0a0a; position:relative; overflow:hidden;
  }
  #rms-root .rms-next:after{
    content:''; position:absolute; top:50%; left:50%; width:0; height:0; border-radius:50%;
    background:rgba(255,255,255,.35); transform:translate(-50%,-50%); transition:width .6s,height .6s;
  }
  #rms-root .rms-next:hover:after{ width:320px; height:320px; }
  #rms-root .rms-next:hover{ transform:translateY(-2px); box-shadow:0 8px 20px rgba(203,149,21,.45); }
  #rms-root .rms-next:disabled{ opacity:.55; cursor:not-allowed; transform:none; box-shadow:none; }

  #rms-root .rms-consent{
    display:flex; gap:10px; align-items:flex-start; font-size:12px; line-height:1.5;
    color:#666; font-weight:400; margin-top:14px; text-align:left; cursor:pointer;
  }
  #rms-root .rms-consent input{ width:16px; height:16px; margin-top:2px; flex:none; accent-color:#CB9515; }
  #rms-root .rms-consent a{ color:#255F4B; text-decoration:underline; }

  #rms-root .rms-ok{ text-align:center; padding:40px 20px; }
  #rms-root .rms-spark{
    width:80px; height:80px; margin:0 auto 18px; border-radius:50%;
    background:linear-gradient(135deg,#CB9515 0%,#e8b830 100%);
    display:flex; align-items:center; justify-content:center; font-size:40px; animation:rmsPop .6s ease;
  }
  @keyframes rmsPop{ 0%{transform:scale(0)} 50%{transform:scale(1.1)} 100%{transform:scale(1)} }
  #rms-root .rms-ok h2{ color:#255F4B; margin-bottom:10px; }
  #rms-root .rms-ok p{ color:#666; font-size:16px; }

  @media (max-width:1024px){
    #rms-root h2{ font-size:24px; }
    #rms-root .rms-sub{ font-size:13px; }
    #rms-root .rms-card{ width:min(94vw,600px); }
    #rms-root .rms-body{ padding:28px 22px 22px; }
  }
  @media (max-width:768px){
    #rms-root .rms-card{ width:92vw; border-radius:16px; }
    #rms-root .rms-head{ padding:16px 16px 12px; border-radius:16px 16px 0 0; }
    #rms-root h2{ font-size:20px; margin-bottom:6px; }
  }
  @media (max-width:600px){
    #rms-root .rms-card{ width:95vw; }
    #rms-root .rms-row{ grid-template-columns:1fr; }
    #rms-root h2{ font-size:20px; }
    #rms-root .rms-body{ padding:24px 20px 20px; }
    #rms-root .rms-num{ width:38px; height:38px; font-size:16px; }
    #rms-root .rms-steps{ gap:8px; }
    #rms-root .rms-option{ padding:13px 14px; gap:11px; }
    #rms-root .rms-ico{ width:32px; height:32px; font-size:15px; }
    #rms-root .rms-opt-title{ font-size:15px; }
    #rms-root .rms-opt-sub{ font-size:12px; }
    #rms-root .rms-btn{ padding:13px 20px; font-size:14px; }
    #rms-root .rms-spark{ width:70px; height:70px; font-size:35px; }
    #rms-root .rms-ok p{ font-size:14px; }
  }

  @media (prefers-reduced-motion: reduce){
    #rms-root .rms-overlay, #rms-root .rms-card, #rms-root .rms-next:after, #rms-root .rms-spark{
      animation:none !important; transition:none !important;
    }
  }
</style>

<div id="rms-root">
  <div class="rms-overlay rms-hidden" id="rms-overlay">
    <div class="rms-card" role="dialog" aria-modal="true" aria-labelledby="rms-title">
      <div class="rms-head">
        <span class="rms-brand">Role Model Solutions</span>
        <div class="rms-numbers">
          <div class="rms-num rms-active" id="rms-num-1">1</div>
          <div class="rms-num" id="rms-num-2">2</div>
          <div class="rms-num" id="rms-num-3">3</div>
          <div class="rms-num" id="rms-num-4">4</div>
          <div class="rms-num" id="rms-num-5">5</div>
        </div>
        <div class="rms-steps">
          <div class="rms-step rms-active" id="rms-stepbar-1"></div>
          <div class="rms-step" id="rms-stepbar-2"></div>
          <div class="rms-step" id="rms-stepbar-3"></div>
          <div class="rms-step" id="rms-stepbar-4"></div>
          <div class="rms-step" id="rms-stepbar-5"></div>
        </div>
      </div>

      <div class="rms-body" id="rms-body">

        {{-- Step 1 --}}
        <div class="rms-stepview" id="rms-step-1">
          <h2 id="rms-title">What's your current credit score range?</h2>
          <p class="rms-sub">Answer 5 quick questions to unlock your free credit review.</p>

          <div class="rms-option" data-step="1" data-value="below_500">
            <div class="rms-ico rms-red">&#128308;</div>
            <div><div class="rms-opt-title">Below 500</div><div class="rms-opt-sub">Poor &ndash; needs immediate attention</div></div>
          </div>
          <div class="rms-option" data-step="1" data-value="500_579">
            <div class="rms-ico rms-orange">&#128992;</div>
            <div><div class="rms-opt-title">500 &ndash; 579</div><div class="rms-opt-sub">Significant improvement needed</div></div>
          </div>
          <div class="rms-option" data-step="1" data-value="580_669">
            <div class="rms-ico rms-gold">&#128993;</div>
            <div><div class="rms-opt-title">580 &ndash; 669</div><div class="rms-opt-sub">Fair &ndash; room to grow</div></div>
          </div>
          <div class="rms-option" data-step="1" data-value="670_739">
            <div class="rms-ico rms-green">&#128994;</div>
            <div><div class="rms-opt-title">670 &ndash; 739</div><div class="rms-opt-sub">Good &ndash; ready for optimization</div></div>
          </div>
          <div class="rms-option" data-step="1" data-value="740_plus">
            <div class="rms-ico rms-forest">&#11088;</div>
            <div><div class="rms-opt-title">740+</div><div class="rms-opt-sub">Excellent &ndash; ready for premium funding</div></div>
          </div>
          <div class="rms-option" data-step="1" data-value="unknown">
            <div class="rms-ico rms-slate">&#10067;</div>
            <div><div class="rms-opt-title">I don't know</div><div class="rms-opt-sub">We'll help you find out &ndash; free</div></div>
          </div>
        </div>

        {{-- Step 2 --}}
        <div class="rms-stepview" id="rms-step-2" style="display:none">
          <h2>How many negative items are on your report?</h2>
          <p class="rms-sub">Collections, late payments, charge-offs, inquiries.</p>

          <div class="rms-option" data-step="2" data-value="1-3"><div class="rms-ico rms-green">&#9989;</div><div><div class="rms-opt-title">1 &ndash; 3 items</div><div class="rms-opt-sub">Quick wins available</div></div></div>
          <div class="rms-option" data-step="2" data-value="4-9"><div class="rms-ico rms-orange">&#9888;&#65039;</div><div><div class="rms-opt-title">4 &ndash; 9 items</div><div class="rms-opt-sub">Moderate cleanup needed</div></div></div>
          <div class="rms-option" data-step="2" data-value="10_plus"><div class="rms-ico rms-red">&#128204;</div><div><div class="rms-opt-title">10+ items</div><div class="rms-opt-sub">Complex &ndash; our specialty</div></div></div>
          <div class="rms-option" data-step="2" data-value="bankruptcy"><div class="rms-ico rms-forest">&#9878;&#65039;</div><div><div class="rms-opt-title">Bankruptcy / judgments</div><div class="rms-opt-sub">Special strategies available</div></div></div>
          <div class="rms-option" data-step="2" data-value="unsure"><div class="rms-ico rms-slate">&#129300;</div><div><div class="rms-opt-title">Not sure</div><div class="rms-opt-sub">We'll pull and analyze your report</div></div></div>

          <div class="rms-buttons"><button type="button" class="rms-btn rms-back">&larr; Back</button></div>
        </div>

        {{-- Step 3 --}}
        <div class="rms-stepview" id="rms-step-3" style="display:none">
          <h2>What's your primary goal?</h2>
          <p class="rms-sub">Pick the one that matters most right now.</p>

          <div class="rms-option" data-step="3" data-value="buy_home"><div class="rms-ico rms-gold">&#127968;</div><div><div class="rms-opt-title">Buy a home</div></div></div>
          <div class="rms-option" data-step="3" data-value="car_loan"><div class="rms-ico rms-red">&#128663;</div><div><div class="rms-opt-title">Get a car loan</div></div></div>
          <div class="rms-option" data-step="3" data-value="business_funding"><div class="rms-ico rms-forest">&#128188;</div><div><div class="rms-opt-title">Business funding</div></div></div>
          <div class="rms-option" data-step="3" data-value="remove_negatives"><div class="rms-ico rms-orange">&#129529;</div><div><div class="rms-opt-title">Remove negative items</div></div></div>
          <div class="rms-option" data-step="3" data-value="raise_score"><div class="rms-ico rms-green">&#128200;</div><div><div class="rms-opt-title">Raise my score overall</div></div></div>

          <div class="rms-buttons"><button type="button" class="rms-btn rms-back">&larr; Back</button></div>
        </div>

        {{-- Step 4 --}}
        <div class="rms-stepview" id="rms-step-4" style="display:none">
          <h2>How quickly do you need results?</h2>
          <p class="rms-sub">We deliver expedited results in 10 &ndash; 45 days.</p>

          <div class="rms-option" data-step="4" data-value="asap"><div class="rms-ico rms-red">&#128293;</div><div><div class="rms-opt-title">ASAP (0 &ndash; 30 days)</div></div></div>
          <div class="rms-option" data-step="4" data-value="1-3_months"><div class="rms-ico rms-orange">&#9889;</div><div><div class="rms-opt-title">1 &ndash; 3 months</div></div></div>
          <div class="rms-option" data-step="4" data-value="3-6_months"><div class="rms-ico rms-forest">&#128197;</div><div><div class="rms-opt-title">3 &ndash; 6 months</div></div></div>
          <div class="rms-option" data-step="4" data-value="6_plus_months"><div class="rms-ico rms-slate">&#127919;</div><div><div class="rms-opt-title">6+ months &ndash; just planning</div></div></div>

          <div class="rms-buttons"><button type="button" class="rms-btn rms-back">&larr; Back</button></div>
        </div>

        {{-- Step 5 --}}
        <div class="rms-stepview" id="rms-step-5" style="display:none">
          <h2>Where should we send your credit roadmap?</h2>
          <p class="rms-sub">Free review, delivered within 24 hours.</p>

          <form id="rms-form" novalidate>
            @csrf
            <input type="hidden" name="credit_score_range" id="rms-credit_score">
            <input type="hidden" name="negative_items"     id="rms-negative_items">
            <input type="hidden" name="goal"               id="rms-goal">
            <input type="hidden" name="timeline"           id="rms-timeline">

            <div class="rms-row">
              <div class="rms-field"><label for="rms-first">First Name *</label><input type="text" name="first_name" id="rms-first" required placeholder="John" autocomplete="given-name"></div>
              <div class="rms-field"><label for="rms-last">Last Name *</label><input type="text" name="last_name" id="rms-last" required placeholder="Doe" autocomplete="family-name"></div>
            </div>
            <div class="rms-field"><label for="rms-email">Email *</label><input type="email" name="email" id="rms-email" required placeholder="john@example.com" autocomplete="email"></div>
            <div class="rms-field">
              <label for="rms-phone">Phone *</label>
              <input type="tel" name="phone" id="rms-phone" required placeholder="(555) 000-0000" maxlength="14" inputmode="numeric" autocomplete="tel">
              <p class="rms-err" id="rms-phone-err">Enter a valid 10-digit US number: (XXX) XXX-XXXX</p>
            </div>

            <label class="rms-consent" for="rms-consent">
              <input type="checkbox" id="rms-consent" name="sms_consent" value="1">
              <span>Optional: I agree that Role Model Solutions may call and text me at this number, including by automated means, about its services. Consent is not a condition of purchase. Msg &amp; data rates may apply; msg frequency varies. Reply STOP to cancel, HELP for help. See our <a href="/terms" target="_blank" rel="noopener">Terms &amp; Privacy Policy</a>.</span>
            </label>

            <div class="rms-buttons">
              <button type="button" class="rms-btn rms-back">&larr; Back</button>
              <button type="submit" class="rms-btn rms-next" id="rms-submit">Unlock My Free Review</button>
            </div>
          </form>
        </div>

        {{-- Success --}}
        <div class="rms-stepview" id="rms-step-ok" style="display:none">
          <div class="rms-ok">
            <div class="rms-spark">&#10024;</div>
            <h2>Thank You!</h2>
            <p>Your personalized credit roadmap is being prepared.<br>We'll reach out within 24 hours.</p>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
(function(){
  'use strict';

  /* ===== Config =====
     This is a gate: there is no close button, no click-outside and no
     Escape. Submitting the form is the only way through. */
  var GATE_TTL_MS  = 30 * 24 * 60 * 60 * 1000;  // stays unlocked 30 days after a submit
  var MAX_STEPS    = 5;
  var AUTO_ADVANCE = 300;
  var ENDPOINT     = '/popup/lead';
  var AFTER_SUBMIT = '/appointments';           // book the free consultation
  var REDIRECT_MS  = 2500;

  var current = 1;

  var hiddenMap = {
    1: '#rms-credit_score',
    2: '#rms-negative_items',
    3: '#rms-goal',
    4: '#rms-timeline'
  };

  function qs(s, root){ return (root || document).querySelector(s); }
  function qsa(s, root){ return Array.prototype.slice.call((root || document).querySelectorAll(s)); }

  /* localStorage can throw in private mode — never let it break the gate */
  function lsGet(k){ try { return localStorage.getItem(k); } catch(e){ return null; } }
  function lsSet(k, v){ try { localStorage.setItem(k, v); } catch(e){} }

  function updateProgress(){
    for (var i = 1; i <= MAX_STEPS; i++){
      var num = qs('#rms-num-' + i);
      var bar = qs('#rms-stepbar-' + i);
      if (num) num.classList.toggle('rms-active', i <= current);
      if (bar) bar.classList.toggle('rms-active', i <= current);
    }
  }

  function showStep(n){
    qsa('.rms-stepview', qs('#rms-root')).forEach(function(el){ el.style.display = 'none'; });
    var view = qs('#rms-step-' + n);
    if (view) view.style.display = 'block';
    var body = qs('#rms-body');
    if (body) body.scrollTop = 0;
    updateProgress();
  }

  function next(){ current = Math.min(current + 1, MAX_STEPS); showStep(current); }
  function back(){ current = Math.max(current - 1, 1); showStep(current); }

  function setOption(step, value, target){
    var view = qs('#rms-step-' + step);
    if (view) qsa('.rms-option', view).forEach(function(o){ o.classList.remove('rms-picked'); });
    if (target) target.classList.add('rms-picked');

    var input = qs(hiddenMap[step]);
    if (input) input.value = value;

    if (step >= 1 && step <= 4) setTimeout(next, AUTO_ADVANCE);
  }

  function lockScroll(on){
    document.documentElement.classList.toggle('rms-locked', on);
    document.body.classList.toggle('rms-locked', on);
  }

  function lock(){
    var o = qs('#rms-overlay');
    if (o) o.classList.remove('rms-hidden');
    lockScroll(true);
  }
  function unlock(){
    var o = qs('#rms-overlay');
    if (o) o.classList.add('rms-hidden');
    lockScroll(false);
  }

  /* Public handle — call window.rmsLock() to re-gate for testing */
  window.rmsLock = function(){ current = 1; showStep(1); lock(); };

  /* ===== US phone mask + validation ===== */
  function maskPhone(el){
    var d = el.value.replace(/\D/g, '').slice(0, 10);
    if (d.length > 6)      el.value = '(' + d.slice(0,3) + ') ' + d.slice(3,6) + '-' + d.slice(6);
    else if (d.length > 3) el.value = '(' + d.slice(0,3) + ') ' + d.slice(3);
    else if (d.length > 0) el.value = '(' + d;
    else                   el.value = '';
  }
  function phoneDigits(){
    var el = qs('#rms-phone');
    return el ? el.value.replace(/\D/g, '') : '';
  }

  function init(){
    var root = qs('#rms-root');
    if (!root) return;

    root.addEventListener('click', function(e){
      var opt = e.target.closest('.rms-option');
      if (opt){ setOption(parseInt(opt.dataset.step, 10), opt.dataset.value, opt); return; }
      if (e.target.closest('.rms-back')) { back(); return; }
    });

    /* Keep focus inside the card so the page behind stays unreachable by keyboard */
    document.addEventListener('focusin', function(ev){
      var overlay = qs('#rms-overlay');
      if (!overlay || overlay.classList.contains('rms-hidden')) return;
      if (!overlay.contains(ev.target)){
        var first = overlay.querySelector('.rms-option, input, button');
        if (first) first.focus();
      }
    });

    var phone = qs('#rms-phone');
    if (phone) phone.addEventListener('input', function(){
      maskPhone(phone);
      var err = qs('#rms-phone-err');
      if (err && phoneDigits().length === 10) err.classList.remove('rms-show');
    });

    var form = qs('#rms-form');
    if (form) form.addEventListener('submit', function(ev){
      ev.preventDefault();

      var err = qs('#rms-phone-err');
      if (phoneDigits().length !== 10){
        if (err) err.classList.add('rms-show');
        phone && phone.focus();
        return;
      }
      if (!form.checkValidity()){ form.reportValidity(); return; }

      var btn = qs('#rms-submit');
      if (btn){ btn.disabled = true; btn.textContent = 'Submitting...'; }

      var payload = {};
      new FormData(form).forEach(function(v, k){ payload[k] = v; });
      payload.sms_consent = qs('#rms-consent') && qs('#rms-consent').checked ? 1 : 0;

      var token = document.querySelector('meta[name="csrf-token"]');

      fetch(ENDPOINT, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': token ? token.content : ''
        },
        body: JSON.stringify(payload)
      })
      .catch(function(e){ console.error('[RMS gate] submit failed:', e); })
      .then(function(){
        lsSet('rmsUnlockedAt', String(Date.now()));   // the gate key
        showStep('ok');
        setTimeout(function(){ window.location.href = AFTER_SUBMIT; }, REDIRECT_MS);
      });
    });

    current = 1;
    showStep(1);

    /* ===== Gate check ===== */
    var unlockedAt = parseInt(lsGet('rmsUnlockedAt') || '0', 10);
    if (Date.now() - unlockedAt < GATE_TTL_MS) { unlock(); return; }

    lock();
  }

  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
</script>
{{-- ================== /CREDIT POPUP GATE (ISOLATED) ================== --}}
