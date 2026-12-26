/* Aviso de cookies: o Google Analytics só é carregado depois de «Aceitar». */
(function () {
    var box = document.getElementById('atlas-consent');
    if (!box) { return; }
    var KEY = 'atlas_consent';
    var id = box.getAttribute('data-ga');

    function read() { try { return window.localStorage.getItem(KEY); } catch (e) { return null; } }
    function write(v) { try { window.localStorage.setItem(KEY, v); } catch (e) {} }

    function loadAnalytics() {
        if (!id || window.atlasAnalyticsLoaded) { return; }
        window.atlasAnalyticsLoaded = true;
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', id);
        var s = document.createElement('script');
        s.async = true;
        s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
        document.head.appendChild(s);
    }

    function dropAnalyticsCookies() {
        var host = location.hostname.replace(/^www\./, '');
        document.cookie.split(';').forEach(function (c) {
            var name = c.split('=')[0].trim();
            if (/^_ga/.test(name) || name === '_gid') {
                document.cookie = name + '=; Max-Age=0; path=/';
                document.cookie = name + '=; Max-Age=0; path=/; domain=.' + host;
            }
        });
    }

    var choice = read();
    if (choice === 'yes') { loadAnalytics(); } else if (choice !== 'no') { box.hidden = false; }

    box.addEventListener('click', function (e) {
        var b = e.target.closest ? e.target.closest('[data-consent]') : null;
        if (!b) { return; }
        var v = b.getAttribute('data-consent');
        write(v);
        box.hidden = true;
        if (v === 'yes') { loadAnalytics(); } else { dropAnalyticsCookies(); if (window.atlasAnalyticsLoaded) { location.reload(); } }
    });

    document.addEventListener('click', function (e) {
        var o = e.target.closest ? e.target.closest('[data-consent-open]') : null;
        if (o) { box.hidden = false; }
    });
})();
