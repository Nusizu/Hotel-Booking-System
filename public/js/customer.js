/* Hotel System - Customer Website (Stage 2) */
document.addEventListener('DOMContentLoaded', function () {
    // Bayangan navbar saat halaman di-scroll
    var nav = document.querySelector('.site-nav');
    if (nav) {
        var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 8); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Alert menutup otomatis setelah 6 detik
    document.querySelectorAll('.alert-dismissible').forEach(function (el) {
        setTimeout(function () {
            if (window.bootstrap) { bootstrap.Alert.getOrCreateInstance(el).close(); }
        }, 6000);
    });

    // Sinkron tanggal: check-out minimal 1 hari setelah check-in
    document.querySelectorAll('[data-date-range]').forEach(function (scope) {
        var din = scope.querySelector('[data-role="in"]');
        var dout = scope.querySelector('[data-role="out"]');
        if (!din || !dout) { return; }
        var addDay = function (v) { var d = new Date(v + 'T00:00:00'); d.setDate(d.getDate() + 1); return d.toISOString().slice(0, 10); };
        var sync = function () {
            if (!din.value) { return; }
            var minOut = addDay(din.value);
            dout.min = minOut;
            if (dout.value && dout.value < minOut) { dout.value = minOut; dout.dispatchEvent(new Event('change')); }
        };
        din.addEventListener('change', sync);
        sync();
    });

    // Filter tipe kamar di halaman detail hotel
    var chips = document.querySelectorAll('.js-room-filter');
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(function (c) { c.classList.remove('active'); });
            chip.classList.add('active');
            var type = chip.dataset.type;
            document.querySelectorAll('.room-item').forEach(function (item) {
                item.style.display = (type === 'all' || item.dataset.type === type) ? '' : 'none';
            });
        });
    });

    // Auto submit (mis. urutan hasil pencarian)
    document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
        el.addEventListener('change', function () { el.form.submit(); });
    });

    // Tampilkan / sembunyikan password
    document.querySelectorAll('.js-toggle-pass').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.dataset.target);
            if (!input) { return; }
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    });

    // Cegah submit ganda
    document.querySelectorAll('form.js-once').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"], button:not([type])');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';
            }
        });
    });
});
