<?php
/**
 * Website translator: header language button + Google Translate (in the browser).
 *
 * Loaded once from footer.php on every public page. The button is built into every
 * element with [data-gt-slot] in the header (_navbar.php: desktop and mobile).
 * The translation happens in the visitor's browser only: search engines always see
 * the English page, and URLs do not change. Choice is kept in the "googtrans" cookie
 * and localStorage. Elements with class "notranslate" or translate="no" are skipped.
 */
?>
<div id="google_translate_element" class="notranslate" aria-hidden="true"></div>

<style>
  /* Hide Google's own widget, banner, tooltips and highlight */
  #google_translate_element { position: fixed !important; left: -9999px !important; top: -9999px !important; width: 1px !important; height: 1px !important; overflow: hidden !important; opacity: 0 !important; pointer-events: none !important; }
  .goog-te-banner-frame, .goog-te-banner-frame.skiptranslate, iframe.goog-te-banner-frame, iframe.skiptranslate,
  .VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf, .VIpgJd-yAWNEb-L7lbkb, #goog-gt-tt,
  .goog-te-balloon-frame, .goog-tooltip, .goog-tooltip:hover { display: none !important; visibility: hidden !important; height: 0 !important; opacity: 0 !important; }
  body { top: 0 !important; position: static !important; }
  .goog-text-highlight { background-color: transparent !important; box-shadow: none !important; }

  /* Header language button */
  .ins-gt-slot { display: inline-flex; align-items: center; }
  .insuraa-lang-switcher { position: relative; display: inline-flex; align-items: center; flex-shrink: 0; z-index: 10001; font-family: inherit; }
  .insuraa-lang-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 40px; padding: 0 12px; background-color: var(--primary-color, #2b439b); border: 1.5px solid var(--primary-color, #2b439b); border-radius: 9999px; color: #ffffff; font-size: 14px; font-weight: 700; line-height: 1; letter-spacing: .3px; cursor: pointer; white-space: nowrap; box-shadow: 0 12px 28px -12px rgba(43, 67, 155, 0.65); transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
  .insuraa-lang-btn:hover, .insuraa-lang-switcher.open .insuraa-lang-btn { background-color: var(--primary-hover, #21347a); border-color: var(--primary-hover, #21347a); color: #ffffff; box-shadow: 0 14px 30px -12px rgba(43, 67, 155, 0.72); transform: translateY(-2px); }
  .insuraa-lang-btn:focus-visible { outline: 2px solid var(--primary-color, #2b439b); outline-offset: 2px; }
  .insuraa-lang-icon { width: 16px; height: 16px; flex-shrink: 0; }
  .insuraa-lang-code { display: inline-block; min-width: 22px; text-align: center; }
  .insuraa-lang-caret { width: 10px; height: 10px; flex-shrink: 0; transition: transform .2s ease; }
  .insuraa-lang-switcher.open .insuraa-lang-caret { transform: rotate(180deg); }
  .insuraa-lang-menu { position: absolute; top: calc(100% + 10px); right: 0; width: 235px; max-height: 75vh; overflow-y: auto; background: #fff; border: 1px solid rgba(15, 23, 42, .08); border-radius: 16px; box-shadow: 0 16px 40px rgba(15, 23, 42, .14), 0 2px 8px rgba(15, 23, 42, .06); padding: 8px; list-style: none; margin: 0; opacity: 0; visibility: hidden; transform: translateY(-6px); transition: opacity .18s ease, transform .18s ease, visibility .18s ease; z-index: 99999; }
  .insuraa-lang-switcher.open .insuraa-lang-menu { opacity: 1; visibility: visible; transform: translateY(0); }
  .insuraa-lang-option { display: flex; align-items: center; width: 100%; min-height: 40px; padding: 10px 12px; border: 0; background: transparent; border-radius: 10px; text-align: left; cursor: pointer; color: #1e293b; font: inherit; }
  .insuraa-lang-option:hover, .insuraa-lang-option.active { background: #e7f6ee; }
  .insuraa-lang-label { font-size: 14.5px; font-weight: 500; line-height: 1.35; }
  .insuraa-lang-option.active .insuraa-lang-label, .insuraa-lang-option:hover .insuraa-lang-label { color: #0b7a5a; }
  .insuraa-lang-option.active .insuraa-lang-label { font-weight: 700; }
  @media (max-width: 480px) {
    .insuraa-lang-btn { height: 38px; padding: 0 9px; gap: 4px; }
    .insuraa-lang-caret { display: none; }
    .insuraa-lang-menu { width: 210px; }
  }
</style>

<script>
  (function () {
    var LANGUAGES = [
      { code: 'en', short: 'EN', label: 'English' },
      { code: 'hi', short: 'HI', label: 'हिन्दी (Hindi)' },
      { code: 'gu', short: 'GU', label: 'ગુજરાતી (Gujarati)' },
      { code: 'mr', short: 'MR', label: 'मराठी (Marathi)' },
      { code: 'bn', short: 'BN', label: 'বাংলা (Bengali)' },
      { code: 'pa', short: 'PA', label: 'ਪੰਜਾਬੀ (Punjabi)' },
      { code: 'ta', short: 'TA', label: 'தமிழ் (Tamil)' },
      { code: 'te', short: 'TE', label: 'తెలుగు (Telugu)' },
      { code: 'ml', short: 'ML', label: 'മലയാളം (Malayalam)' },
      { code: 'kn', short: 'KN', label: 'ಕನ್ನಡ (Kannada)' }
    ];
    var STORAGE_KEY = 'insuraa_selected_lang';
    var includedCodes = LANGUAGES.map(function (l) { return l.code; });
    var switchers = [];

    function getCookie(name) {
      var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
      return match ? decodeURIComponent(match[1]) : '';
    }
    function isIpOrLocal(h) { return !h || h === 'localhost' || /^[\d.]+$/.test(h); }
    function getRootDomain(h) {
      if (isIpOrLocal(h)) return '';
      var parts = h.split('.');
      return parts.length >= 2 ? '.' + parts.slice(-2).join('.') : '';
    }
    function setGoogTransCookie(lang) {
      var val = '/en/' + lang, maxAge = 60 * 60 * 24 * 365, h = window.location.hostname, root = getRootDomain(h);
      document.cookie = 'googtrans=' + val + '; path=/; max-age=' + maxAge + '; SameSite=Lax';
      if (h.indexOf('.') !== -1 && !isIpOrLocal(h)) {
        document.cookie = 'googtrans=' + val + '; path=/; domain=.' + h + '; max-age=' + maxAge + '; SameSite=Lax';
        if (root && root !== '.' + h) document.cookie = 'googtrans=' + val + '; path=/; domain=' + root + '; max-age=' + maxAge + '; SameSite=Lax';
      }
    }
    function clearGoogTransCookie() {
      var expire = 'expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/', h = window.location.hostname, root = getRootDomain(h);
      document.cookie = 'googtrans=; ' + expire;
      if (h.indexOf('.') !== -1 && !isIpOrLocal(h)) {
        document.cookie = 'googtrans=; ' + expire + '; domain=' + h;
        document.cookie = 'googtrans=; ' + expire + '; domain=.' + h;
        if (root) document.cookie = 'googtrans=; ' + expire + '; domain=' + root;
      }
    }
    function getCurrentLang() {
      var c = getCookie('googtrans');
      if (c) { var p = c.split('/'), l = p[p.length - 1]; if (includedCodes.indexOf(l) !== -1) return l; }
      try { var s = localStorage.getItem(STORAGE_KEY); if (s && includedCodes.indexOf(s) !== -1) return s; } catch (e) {}
      return 'en';
    }
    function findLang(code) {
      for (var i = 0; i < LANGUAGES.length; i++) if (LANGUAGES[i].code === code) return LANGUAGES[i];
      return LANGUAGES[0];
    }
    function updateUI(lang) {
      var obj = findLang(lang);
      switchers.forEach(function (w) {
        w.querySelector('.insuraa-lang-code').textContent = obj.short;
        var opts = w.querySelectorAll('.insuraa-lang-option');
        for (var i = 0; i < opts.length; i++) {
          var on = opts[i].getAttribute('data-lang') === obj.code;
          opts[i].classList.toggle('active', on);
          opts[i].setAttribute('aria-selected', on ? 'true' : 'false');
        }
      });
    }
    function triggerGoogleCombo(lang, attempt) {
      attempt = attempt || 0;
      var combo = document.querySelector('select.goog-te-combo');
      if (combo) {
        combo.value = lang;
        var ev;
        try { ev = new Event('change', { bubbles: true }); } catch (e) { ev = document.createEvent('HTMLEvents'); ev.initEvent('change', true, true); }
        combo.dispatchEvent(ev);
        return true;
      }
      if (attempt < 30) setTimeout(function () { triggerGoogleCombo(lang, attempt + 1); }, 200);
      return false;
    }
    /* No blink: the page is hidden (html.gt-pending, set early by _gt_head.php on page load, or here
       when switching) and faded back in once Google has finished replacing text: the page carries
       Google's "translated" class and the text has stopped changing for 250 ms. Never hidden > 2.5 s. */
    var revealTimer = null, revealCap = null, revealObs = null;
    function reveal() {
      var de = document.documentElement;
      clearTimeout(revealTimer); clearTimeout(revealCap); clearTimeout(window.__gtSafety);
      if (revealObs) { revealObs.disconnect(); revealObs = null; }
      de.classList.add('gt-reveal');
      de.classList.remove('gt-pending');
    }
    function revealWhenDone(wantTranslated) {
      var de = document.documentElement;
      if (revealObs) revealObs.disconnect();
      clearTimeout(revealCap);
      revealCap = setTimeout(reveal, 2500);
      var settle = function () {
        clearTimeout(revealTimer);
        revealTimer = setTimeout(function () {
          var translated = de.classList.contains('translated-ltr') || de.classList.contains('translated-rtl');
          if (translated === wantTranslated) reveal(); else settle();
        }, 250);
      };
      if (window.MutationObserver) {
        revealObs = new MutationObserver(settle);
        revealObs.observe(document.body, { childList: true, characterData: true, subtree: true });
        revealObs.observe(de, { attributes: true, attributeFilter: ['class'] });
      }
      settle();
    }
    function hideForSwitch() {
      var de = document.documentElement;
      de.classList.add('gt-reveal');
      de.classList.add('gt-pending');
    }
    function restoreEnglish() {
      // Google's own hidden "Show original" button restores the English text in place (no reload).
      var frames = document.querySelectorAll('iframe');
      for (var i = 0; i < frames.length; i++) {
        var doc = null;
        try { doc = frames[i].contentDocument; } catch (e) {}
        var btn = doc && doc.querySelector('[id$=".restore"]');
        if (btn) { btn.click(); return true; }
      }
      return false;
    }
    function applyLanguage(lang) {
      var prev = getCurrentLang();
      if (lang === prev) return;
      try { localStorage.setItem(STORAGE_KEY, lang); } catch (e) {}
      updateUI(lang);
      if (lang === 'en') {
        clearGoogTransCookie();
        var de = document.documentElement;
        if (!de.classList.contains('translated-ltr') && !de.classList.contains('translated-rtl')) return;
        hideForSwitch();
        setTimeout(function () {
          if (restoreEnglish()) revealWhenDone(false);
          else window.location.reload();
        }, 200);
        return;
      }
      setGoogTransCookie(lang);
      hideForSwitch();
      setTimeout(function () {
        triggerGoogleCombo(lang, 0);
        revealWhenDone(true);
      }, 200);
    }
    function closeAll(except) {
      switchers.forEach(function (w) {
        if (w === except) return;
        w.classList.remove('open');
        w.querySelector('.insuraa-lang-btn').setAttribute('aria-expanded', 'false');
      });
    }
    function buildSwitcher(initialLang, idSuffix) {
      var obj = findLang(initialLang);
      var w = document.createElement('div');
      w.className = 'insuraa-lang-switcher notranslate';
      w.setAttribute('translate', 'no');
      var menuId = 'insuraaLangMenu-' + idSuffix;
      var html =
        '<button type="button" class="insuraa-lang-btn" aria-haspopup="listbox" aria-expanded="false" aria-controls="' + menuId + '" aria-label="Change language">' +
          '<svg class="insuraa-lang-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/></svg>' +
          '<span class="insuraa-lang-code">' + obj.short + '</span>' +
          '<svg class="insuraa-lang-caret" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 4.25 6 7.75l3.5-3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
        '</button><ul class="insuraa-lang-menu" id="' + menuId + '" role="listbox" aria-label="Languages">';
      for (var i = 0; i < LANGUAGES.length; i++) {
        var it = LANGUAGES[i], on = it.code === obj.code;
        html += '<li><button type="button" class="insuraa-lang-option' + (on ? ' active' : '') + '" data-lang="' + it.code + '" role="option" aria-selected="' + (on ? 'true' : 'false') + '"><span class="insuraa-lang-label">' + it.label + '</span></button></li>';
      }
      w.innerHTML = html + '</ul>';

      var btn = w.querySelector('.insuraa-lang-btn');
      btn.addEventListener('click', function (e) {
        e.preventDefault(); e.stopPropagation();
        closeAll(w);
        var open = w.classList.toggle('open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      var opts = w.querySelectorAll('.insuraa-lang-option');
      for (var j = 0; j < opts.length; j++) {
        opts[j].addEventListener('click', function (e) {
          e.preventDefault(); e.stopPropagation();
          closeAll(null);
          applyLanguage(this.getAttribute('data-lang'));
        });
      }
      return w;
    }
    function injectSwitchers() {
      var slots = document.querySelectorAll('[data-gt-slot]');
      if (!slots.length) return;
      var initial = getCurrentLang();
      if (initial !== 'en' && !getCookie('googtrans')) setGoogTransCookie(initial);
      for (var i = 0; i < slots.length; i++) {
        if (slots[i].firstElementChild) continue;
        var w = buildSwitcher(initial, slots[i].getAttribute('data-gt-slot') || i);
        slots[i].appendChild(w);
        switchers.push(w);
      }
      document.addEventListener('click', function (e) {
        switchers.forEach(function (w) { if (!w.contains(e.target)) { w.classList.remove('open'); w.querySelector('.insuraa-lang-btn').setAttribute('aria-expanded', 'false'); } });
      });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(null); });
    }

    // Keep the page from being pushed down if Google Translate sets body.style.top
    if (window.MutationObserver && document.body) {
      new MutationObserver(function () {
        if (document.body.style.top && document.body.style.top !== '0px') document.body.style.top = '0px';
      }).observe(document.body, { attributes: true, attributeFilter: ['style'] });
    }

    window.googleTranslateElementInit = function () {
      if (!(window.google && google.translate && google.translate.TranslateElement)) return;
      new google.translate.TranslateElement({ pageLanguage: 'en', includedLanguages: includedCodes.join(','), autoDisplay: false }, 'google_translate_element');
      var active = getCurrentLang();
      if (active !== 'en') {
        setTimeout(function () {
          var combo = document.querySelector('select.goog-te-combo');
          if (!combo || combo.value !== active) triggerGoogleCombo(active, 0);
        }, 400);
      }
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', injectSwitchers);
    else injectSwitchers();

    // Page opened with a language already chosen: it starts hidden (_gt_head.php); show it once translated.
    if (document.documentElement.classList.contains('gt-pending')) revealWhenDone(true);
  })();
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
