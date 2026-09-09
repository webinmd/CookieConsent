(function () {
    'use strict';
    
    /* ---------------- Конфигурация ---------------- */
    
    var CFG = {
        cookieName: 'fs_consent',
        version: cookieconsent.version || '1.0',             
        ttlDays: 365,   // если согласился на всё
        ttlDaysPartial: 5,  // если отклонил всё или согласился частично
        logEndpoint: '/assets/components/cookieconsent/action.php',
        lang: (document.documentElement.getAttribute('lang') || 'ru').slice(0, 2).toLowerCase()
    };
    if (CFG.lang !== 'ro') { CFG.lang = 'ru'; }

    
    /* ---------------- Утилиты: куки ---------------- */
    
    function setCookie(name, value, days) {
        var d = new Date();
        d.setTime(d.getTime() + days * 864e5);
        document.cookie = name + '=' + encodeURIComponent(value) +
        '; expires=' + d.toUTCString() + '; path=/; SameSite=Lax' +
        (location.protocol === 'https:' ? '; Secure' : '');
    }
    
    function getCookie(name) {
        var m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
        return m ? decodeURIComponent(m[1]) : null;
    }
    
    function deleteCookie(name) {
        var host = location.hostname;
        var domains = ['', host, '.' + host];
        var parts = host.split('.');
        if (parts.length > 2) {
            var root = parts.slice(-2).join('.');
            domains.push(root, '.' + root);
        }
        domains.forEach(function (dm) {
            document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/' +
            (dm ? '; domain=' + dm : '');
        });
    }
    
    function uuid() {
        if (window.crypto && crypto.randomUUID) { return crypto.randomUUID(); }
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
            var r = Math.random() * 16 | 0;
            return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
        });
    }
    
    /* ---------------- Состояние согласия ---------------- */
    
    function readState() {
        var raw = getCookie(CFG.cookieName);
        if (!raw) { return null; }
        try {
            var s = JSON.parse(raw);
            if (s.v !== CFG.version) { return null; } // тексты менялись — переспросить
            return s;
        } catch (e) { return null; }
    }
    
    function writeState(analytics, marketing, functional) {
        var prev = readState();
        var s = {
            v: CFG.version,
            ts: new Date().toISOString(),
            id: (prev && prev.id) || uuid(),
            analytics: !!analytics,
            marketing: !!marketing,
            functional: !!functional
        };

        var isFullConsent = s.analytics && s.marketing && s.functional;
        var ttl = isFullConsent ? CFG.ttlDaysFull : CFG.ttlDaysPartial;

        ttl = CFG.ttlDaysFull; // убрать строку если надо включить разные сроки для хранения кук

        setCookie(CFG.cookieName, JSON.stringify(s), ttl);
        return s;
    }
    
    /* ---------------- Consent Mode v2 + активация скриптов ---------------- */
    
    function gtagSafe() {
        window.dataLayer = window.dataLayer || [];
        if (typeof window.gtag === 'function') {
            window.gtag.apply(null, arguments);
        } else {
            window.dataLayer.push(arguments);
        }
    }
    
    var activated = {};
    
    function activateScripts(cat) {
        if (activated[cat]) { return; }
        activated[cat] = true;
        var nodes = document.querySelectorAll('script[type="text/plain"][data-cc="' + cat + '"]');
        Array.prototype.forEach.call(nodes, function (old) {
            var sc = document.createElement('script');
            var src = old.getAttribute('data-src');
            if (src) { sc.src = src; sc.async = true; }
            else { sc.text = old.text || old.textContent || ''; }
            old.parentNode.insertBefore(sc, old);
            old.parentNode.removeChild(old);
        });
    }
    
    function applyConsent(s) {
        gtagSafe('consent', 'update', {
            analytics_storage: s.analytics ? 'granted' : 'denied',
            ad_storage: s.marketing ? 'granted' : 'denied',
            ad_user_data: s.marketing ? 'granted' : 'denied',
            ad_personalization: s.marketing ? 'granted' : 'denied',
            functionality_storage: s.functional ? 'granted' : 'denied'
        });
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'cc_consent_update',
            cc_analytics: s.analytics,
            cc_marketing: s.marketing,
            cc_functional: s.functional
        });
        ['analytics', 'marketing', 'functional'].forEach(function (cat) {
            if (s[cat]) { activateScripts(cat); }
        });
    }
    
    /* Удаление first-party кук отключённых категорий (при отзыве) */
    var ANALYTICS_RE = /^(_ga|_gid|_ym_|_hj)/;
    var MARKETING_RE = /^(_fbp|_fbc|_gcl_|_ttp|_tt_|__gads|_gads)/;
    
    function cleanupCookies(s) {
        document.cookie.split(';').forEach(function (c) {
            var n = c.split('=')[0].trim();
            if (!n || n === CFG.cookieName) { return; }
            if ((!s.analytics && ANALYTICS_RE.test(n)) ||
            (!s.marketing && MARKETING_RE.test(n))) {
                deleteCookie(n);
            }
        });
    }
    
    /* ---------------- Лог согласий (доказуемость, ст. 7) ---------------- */
    
    function logConsent(s) {
        if (!CFG.logEndpoint) { return; }
        var payload = JSON.stringify({
            id: s.id,
            ts: s.ts,
            version: CFG.version,
            analytics: s.analytics,
            marketing: s.marketing,
            functional: s.functional,
            lang: CFG.lang,
            url: location.pathname
        });
        if (navigator.sendBeacon) {
            navigator.sendBeacon(CFG.logEndpoint, new Blob([payload], { type: 'application/json' }));
        } else {
            var x = new XMLHttpRequest();
            x.open('POST', CFG.logEndpoint, true);
            x.setRequestHeader('Content-Type', 'application/json');
            x.send(payload);
        }
    }
    
    /* ---------------- UI ---------------- */
    
    var elBanner, elOverlay, elModal, body;
        
    elBanner = document.getElementById('cc-banner');
    elOverlay = document.getElementById('cc-overlay');
    elModal = elOverlay.querySelector('.cc-modal'); 
    
    
    function showBanner() { elBanner.hidden = false; document.body.classList.add('show-consent')}
    function hideBanner() { elBanner.hidden = true; document.body.classList.remove('show-consent')}
    
    function setToggles(s) {
        Array.prototype.forEach.call(elModal.querySelectorAll('.cc-toggle'), function (t) {
            t.setAttribute('aria-checked', s[t.getAttribute('data-cat')] ? 'true' : 'false');
        });
    }
    
    function getToggles() {
        var out = {};
        Array.prototype.forEach.call(elModal.querySelectorAll('.cc-toggle'), function (t) {
            out[t.getAttribute('data-cat')] = t.getAttribute('aria-checked') === 'true';
        });
        return out;
    }
    
    function openModal() {
        var s = readState() || { analytics: false, marketing: false, functional: false };
        setToggles(s);
        elOverlay.hidden = false;
        elModal.focus();
        document.addEventListener('keydown', onEsc);
    }
    
    function closeModal() {
        elOverlay.hidden = true;
        document.removeEventListener('keydown', onEsc);
    }
    
    function onEsc(e) {
        if (e.key === 'Escape') { closeModal(); }
    }
    
    /* Единая точка принятия решения */
    function decide(analytics, marketing, functional) {
        var s = writeState(analytics, marketing, functional);
        applyConsent(s);
        cleanupCookies(s);
        logConsent(s);
        hideBanner();
        closeModal();
    }
    
    /* ---------------- Инициализация ---------------- */
    
    function bind() {
        document.getElementById('cc-accept').addEventListener('click', function () { decide(true, true, true); });
        document.getElementById('cc-reject').addEventListener('click', function () { decide(false, false, false); });
        document.getElementById('cc-settings').addEventListener('click', openModal);
        
        document.getElementById('cc-accept2').addEventListener('click', function () { decide(true, true, true); });
        document.getElementById('cc-reject2').addEventListener('click', function () { decide(false, false, false); });
        document.getElementById('cc-save').addEventListener('click', function () {
            var t = getToggles();
            decide(t.analytics, t.marketing, t.functional);
        });
        document.getElementById('cc-close').addEventListener('click', closeModal);
        
        elOverlay.addEventListener('click', function (e) {
            if (e.target === elOverlay) { closeModal(); }
        });
        
        Array.prototype.forEach.call(elModal.querySelectorAll('.cc-toggle'), function (t) {
            t.addEventListener('click', function () {
                t.setAttribute('aria-checked', t.getAttribute('aria-checked') === 'true' ? 'false' : 'true');
            });
        });
        
        /* Отзыв согласия: любой элемент с data-cc-open (ссылка в подвале) */
        document.addEventListener('click', function (e) {
            var t = e.target && e.target.closest ? e.target.closest('[data-cc-open]') : null;
            if (t) { e.preventDefault(); openModal(); }
        });
    }
    
    function init() { 
        bind();
        var s = readState();
        if (s) {
            applyConsent(s); // молча применяем сохранённый выбор
        } else {
            showBanner();    // согласия нет или версия текста изменилась
        }
    }
    
    if (document.readyState !== 'loading') { init(); }
    else { document.addEventListener('DOMContentLoaded', init); }
    
    /* Публичный API: fsConsent.open() / .state() / .reset() */
    window.fsConsent = {
        open: function () { openModal(); },
        state: readState,
        reset: function () { deleteCookie(CFG.cookieName); location.reload(); }
    };
})();
