/*
 * Efek miring 3D halus mengikuti kursor.
 * Pasang atribut data-tilt="derajat" pada elemen (contoh: data-tilt="6").
 * Otomatis nonaktif di layar sentuh dan bila pengguna memilih "kurangi gerakan".
 */
(function () {
    var halus = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var kursorHalus = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (halus || !kursorHalus) return;

    document.querySelectorAll('[data-tilt]').forEach(function (el) {
        var maks = parseFloat(el.getAttribute('data-tilt')) || 5;
        var rafId = null;

        function gerak(e) {
            var r = el.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            if (rafId) cancelAnimationFrame(rafId);
            rafId = requestAnimationFrame(function () {
                el.style.transition = 'transform .08s linear, box-shadow .35s';
                el.style.transform = 'perspective(1000px) rotateX(' + (-y * maks).toFixed(2) + 'deg) rotateY(' + (x * maks).toFixed(2) + 'deg) translateZ(0)';
                el.style.setProperty('--kilau-x', ((x + 0.5) * 100).toFixed(1) + '%');
                el.style.setProperty('--kilau-y', ((y + 0.5) * 100).toFixed(1) + '%');
            });
        }
        function lepas() {
            if (rafId) cancelAnimationFrame(rafId);
            el.style.transition = 'transform .6s cubic-bezier(.2,.8,.2,1), box-shadow .35s';
            el.style.transform = '';
        }
        el.addEventListener('mousemove', gerak);
        el.addEventListener('mouseleave', lepas);
    });
})();