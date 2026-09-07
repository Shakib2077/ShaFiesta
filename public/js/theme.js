/**
 * SHAFIESTA — Theme (dark/light) & Locale (en/bn) engine.
 * Reads cookies set by the server-side controller.
 * Sets <html data-bs-theme> and <body data-locale> before paint.
 */
(function () {
    function readCookie(name) {
        var v = document.cookie.match('(?:^|; )' + name + '=([^;]*)');
        return v ? decodeURIComponent(v[1]) : null;
    }
    function setCookie(name, val, days) {
        var d = new Date();
        d.setTime(d.getTime() + days * 86400000);
        document.cookie = name + '=' + encodeURIComponent(val) + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
    }

    // Theme
    var theme = readCookie('sf_theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', theme);

    // Locale
    var locale = readCookie('sf_locale') || 'en';
    document.body.setAttribute('data-locale', locale);
    document.documentElement.setAttribute('lang', locale === 'bn' ? 'bn' : 'en');

    // Bangla font preconnect
    if (locale === 'bn') {
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap';
        document.head.appendChild(link);
    }

    // Toggle handlers (bound after DOM ready)
    document.addEventListener('DOMContentLoaded', function () {
        // Theme toggle
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var cur = document.documentElement.getAttribute('data-bs-theme') || 'light';
                var next = cur === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', next);
                setCookie('sf_theme', next, 365);
            });
        });
    });
})();
