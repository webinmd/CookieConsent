/* ============================================================
Five Stars — Cookie Consent v1.0 (Закон РМ №195/2024)
Без зависимостей. Подключение перед </body>:
<script src="cookie-banner.js"></script>

Что делает:
1. Показывает баннер, пока нет валидного согласия (кука fs_consent).
2. Блокирует скрипты <script type="text/plain" data-cc="категория">
и активирует их только после согласия на категорию.
3. Шлёт сигналы Google Consent Mode v2 (default ставится в <head>, см. index.html).
4. Пишет согласие в куку на 365 дней + опционально логирует на сервер.
5. Отзыв: любой элемент с атрибутом data-cc-open открывает настройки;
при отзыве категории её first-party куки удаляются.

Интеграция в MODX:
- язык берётся из <html lang="ru|ro"> — контексты Babel подхватятся сами;
- при изменении текстов баннера поднять CFG.version — согласие
будет запрошено заново (требование доказуемости, ст. 7);
- после создания эндпоинта логирования указать CFG.logEndpoint.
============================================================ */

(function () {
    'use strict';
    
    /* ---------------- Конфигурация ---------------- */
    
    var CFG = {
        cookieName: 'fs_consent',
        version: '1.0',                 // менять при изменении текстов баннера
        ttlDays: 365,                   // срок действия выбора
        logEndpoint: null,              // напр. '/api/consent' — включить после создания сниппета в MODX
        policyUrl: {
            ru: '/politika-cookie',       // TODO: заменить на реальные URL страниц политики
            ro: '/ro/politica-cookie'
        },
        lang: (document.documentElement.getAttribute('lang') || 'ru').slice(0, 2).toLowerCase()
    };
    if (CFG.lang !== 'ro') { CFG.lang = 'ru'; }
    
    /* ---------------- Тексты RU / RO ---------------- */
    
    var I18N = {
        ru: {
            bannerAria: 'Согласие на использование cookie',
            title: 'Мы используем файлы cookie',
            desc1: 'Строго необходимые — для работы сайта, аналитические и маркетинговые — только с вашего согласия. Подробнее — в ',
            policy: 'Политике cookie',
            desc2: '. Оператор: Five Stars Agency SRL.',
            acceptAll: 'Принять все',
            rejectAll: 'Отклонить все',
            settings: 'Настроить',
            modalTitle: 'Настройки cookie',
            modalIntro: 'Выбор можно изменить в любой момент через «Настройки cookie» в подвале сайта.',
            necessary: 'Строго необходимые',
            necessaryDesc: 'Сессия, язык, безопасность. Работают без согласия.',
            alwaysOn: 'Всегда активны',
            analytics: 'Аналитика',
            analyticsDesc: 'Google Analytics 4 — статистика посещений и поведение на сайте',
            marketing: 'Маркетинг',
            marketingDesc: 'Google Ads, Meta, TikTok — ремаркетинг и измерение рекламы',
            functional: 'Функциональные',
            functionalDesc: 'Онлайн-чат Битрикс24, встроенные видео YouTube',
            save: 'Сохранить выбор',
            close: 'Закрыть'
        },
        ro: {
            bannerAria: 'Consimțământ privind cookie-urile',
            title: 'Folosim fișiere cookie',
            desc1: 'Cele strict necesare — pentru funcționarea site-ului, cele de analiză și marketing — doar cu acordul dvs. Detalii — în ',
            policy: 'Politica de cookie-uri',
            desc2: '. Operator: Five Stars Agency SRL.',
            acceptAll: 'Accept tot',
            rejectAll: 'Refuz tot',
            settings: 'Setări',
            modalTitle: 'Setări cookie',
            modalIntro: 'Puteți modifica alegerea oricând prin «Setări cookie» din subsolul site-ului.',
            necessary: 'Strict necesare',
            necessaryDesc: 'Sesiune, limbă, securitate. Funcționează fără consimțământ.',
            alwaysOn: 'Întotdeauna active',
            analytics: 'Analiză',
            analyticsDesc: 'Google Analytics 4 — statistici de vizitare și comportament pe site',
            marketing: 'Marketing',
            marketingDesc: 'Google Ads, Meta, TikTok — remarketing și măsurarea reclamei',
            functional: 'Funcționale',
            functionalDesc: 'Chat online Bitrix24, videoclipuri YouTube încorporate',
            save: 'Salvează alegerea',
            close: 'Închide'
        }
    };
    var T = I18N[CFG.lang];
    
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
        setCookie(CFG.cookieName, JSON.stringify(s), CFG.ttlDays);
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
    
    var elBanner, elOverlay, elModal;
    
    function buildUI() {
        var root = document.createElement('div');
        root.id = 'cc-root';
        root.innerHTML =
        '<div class="cc-banner" id="cc-banner" role="region" aria-label="' + T.bannerAria + '" hidden>' +
        '<div class="cc-banner__text">' +
        '<p class="cc-banner__title">' + T.title + '</p>' +
        '<p class="cc-banner__desc">' + T.desc1 +
        '<a class="cc-link" href="' + CFG.policyUrl[CFG.lang] + '">' + T.policy + '</a>' +
        T.desc2 + '</p>' +
        '</div>' +
        '<div class="cc-banner__actions">' +
        '<button type="button" class="cc-btn cc-btn--dark" id="cc-accept">' + T.acceptAll + '</button>' +
        '<button type="button" class="cc-btn cc-btn--ghost" id="cc-reject">' + T.rejectAll + '</button>' +
        '<button type="button" class="cc-btn cc-btn--ghost cc-btn--settings" id="cc-settings">' + T.settings + '</button>' +
        '</div>' +
        '</div>' +
        '<div class="cc-overlay" id="cc-overlay" hidden>' +
        '<div class="cc-modal" role="dialog" aria-modal="true" aria-labelledby="cc-modal-title" tabindex="-1">' +
        '<div class="cc-modal__head">' +
        '<h2 class="cc-modal__title" id="cc-modal-title">' + T.modalTitle + '</h2>' +
        '<button type="button" class="cc-close" id="cc-close" aria-label="' + T.close + '">&times;</button>' +
        '</div>' +
        '<p class="cc-modal__intro">' + T.modalIntro + '</p>' +
        catRow(T.necessary, T.necessaryDesc, null) +
        catRow(T.analytics, T.analyticsDesc, 'analytics') +
        catRow(T.marketing, T.marketingDesc, 'marketing') +
        catRow(T.functional, T.functionalDesc, 'functional') +
        '<div class="cc-modal__actions">' +
        '<button type="button" class="cc-btn cc-btn--dark cc-btn--save" id="cc-save">' + T.save + '</button>' +
        '<button type="button" class="cc-btn cc-btn--ghost" id="cc-accept2">' + T.acceptAll + '</button>' +
        '<button type="button" class="cc-btn cc-btn--ghost" id="cc-reject2">' + T.rejectAll + '</button>' +
        '</div>' +
        '</div>' +
        '</div>';
        document.body.appendChild(root);
        
        elBanner = document.getElementById('cc-banner');
        elOverlay = document.getElementById('cc-overlay');
        elModal = elOverlay.querySelector('.cc-modal');
    }
    
    function catRow(name, desc, cat) {
        var control = cat
        ? '<button type="button" class="cc-toggle" role="switch" aria-checked="false" data-cat="' + cat + '" aria-label="' + name + '"></button>'
        : '<span class="cc-always">' + T.alwaysOn + '</span>';
        return '<div class="cc-cat">' +
        '<div class="cc-cat__info">' +
        '<p class="cc-cat__name">' + name + '</p>' +
        '<p class="cc-cat__desc">' + desc + '</p>' +
        '</div>' + control + '</div>';
    }
    
    function showBanner() { elBanner.hidden = false; }
    function hideBanner() { elBanner.hidden = true; }
    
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
        buildUI();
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
