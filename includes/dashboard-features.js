(function () {
    function animateCount(el) {
        const target = parseInt(el.dataset.count, 10);
        if (Number.isNaN(target)) {
            return;
        }

        const duration = 900;
        const start = performance.now();

        function tick(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased).toLocaleString();

            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        }

        requestAnimationFrame(tick);
    }

    document.querySelectorAll('.count-up').forEach(function (el) {
        animateCount(el);
    });

    document.querySelectorAll('.impact-ring').forEach(function (ring) {
        const pct = parseInt(ring.dataset.pct, 10);
        if (Number.isNaN(pct)) {
            return;
        }

        ring.style.setProperty('--ring-pct', '0');
        requestAnimationFrame(function () {
            setTimeout(function () {
                ring.style.setProperty('--ring-pct', String(pct));
            }, 200);
        });
    });
})();
