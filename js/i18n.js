(function () {
  'use strict';

  var LANGS = ['kk', 'ru', 'en', 'tr'];
  var FALLBACK = 'en';
  var DEFAULT = 'kk';
  var STORAGE_KEY = 'lang';
  var scriptEl = document.currentScript;
  var LANG_BASE = scriptEl && scriptEl.src
    ? scriptEl.src.replace(/js\/i18n\.js.*$/, 'lang/')
    : 'lang/';

  var page = document.body.getAttribute('data-page') || 'home';

  function normalise(code) {
    if (!code) return null;
    code = String(code).toLowerCase().split('-')[0];
    return LANGS.indexOf(code) !== -1 ? code : null;
  }

  function detectLang() {
    var fromUrl = normalise(new URLSearchParams(location.search).get('lang'));
    if (fromUrl) return fromUrl;

    try {
      var saved = normalise(localStorage.getItem(STORAGE_KEY));
      if (saved) return saved;
    } catch (e) { /* storage unavailable */ }

    var langs = navigator.languages || [navigator.language || ''];
    for (var i = 0; i < langs.length; i++) {
      var match = normalise(langs[i]);
      if (match) return match;
    }

    return DEFAULT;
  }

  function lookup(dict, key) {
    return Object.prototype.hasOwnProperty.call(dict, key) ? dict[key] : undefined;
  }

  function valueFor(dict, fallbackDict, key) {
    var v = dict ? lookup(dict, key) : undefined;
    if (v === undefined && fallbackDict) v = lookup(fallbackDict, key);
    return v;
  }

  function applyText(code, dict, fallbackDict) {
    document.querySelectorAll('[data-i18n]').forEach(function (el) {
      var v = valueFor(dict, fallbackDict, el.getAttribute('data-i18n'));
      if (typeof v === 'string') el.textContent = v;
    });

    document.querySelectorAll('[data-i18n-alt]').forEach(function (el) {
      var v = valueFor(dict, fallbackDict, el.getAttribute('data-i18n-alt'));
      if (typeof v === 'string') el.setAttribute('alt', v);
    });

    document.querySelectorAll('[data-i18n-aria]').forEach(function (el) {
      var v = valueFor(dict, fallbackDict, el.getAttribute('data-i18n-aria'));
      if (typeof v === 'string') el.setAttribute('aria-label', v);
    });

    var title = valueFor(dict, fallbackDict, 'title.' + page);
    if (typeof title === 'string') document.title = title;

    var meta = document.querySelector('meta[name="description"]');
    if (meta) {
      var desc = valueFor(dict, fallbackDict, 'meta.' + page);
      if (typeof desc === 'string') meta.setAttribute('content', desc);
    }

    document.documentElement.setAttribute('lang', code);

    document.querySelectorAll('.lang-switch button[data-lang]').forEach(function (btn) {
      btn.setAttribute('aria-pressed', btn.getAttribute('data-lang') === code ? 'true' : 'false');
    });
  }

  function save(code) {
    try {
      localStorage.setItem(STORAGE_KEY, code);
    } catch (e) { /* storage unavailable */ }
  }

  var cache = {};

  function load(code) {
    if (cache[code]) return Promise.resolve(cache[code]);
    return fetch(LANG_BASE + code + '.json')
      .then(function (res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
      })
      .then(function (json) {
        cache[code] = json;
        return json;
      });
  }

  function setLang(code, persist) {
    code = normalise(code) || DEFAULT;

    var jobs = [load(code)];
    if (code !== FALLBACK) jobs.push(load(FALLBACK).catch(function () { return null; }));

    return Promise.all(jobs).then(function (results) {
      applyText(code, results[0] || {}, code !== FALLBACK ? results[1] : null);
      if (persist) save(code);
    });
  }

  document.querySelectorAll('.lang-switch button[data-lang]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      setLang(btn.getAttribute('data-lang'), true);
    });
  });

  setLang(detectLang(), false);
})();
