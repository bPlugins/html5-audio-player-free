/* HTML5 Audio Player: dismiss the deal banner for good. */
(function () {
    var cfg = window.h5apPromoBanner;
    var btn = document.getElementById('h5ap-banner-close');
    if (!btn || !cfg) return;
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        var banner = document.getElementById('h5ap-promo-banner');
        if (banner) {
            banner.style.transition = 'opacity .25s ease, transform .25s ease';
            banner.style.opacity    = '0';
            banner.style.transform  = 'translateY(-6px)';
            setTimeout(function() { banner.remove(); }, 260);
        }
        var fd = new FormData();
        fd.append('action', 'h5ap_dismiss_promo_banner');
        fd.append('nonce',  cfg.nonce);
        fetch(cfg.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: fd
        });
    });
})();
