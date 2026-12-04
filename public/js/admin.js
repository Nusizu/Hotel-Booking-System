/* Hotel System - Dashboard Admin (Stage 3) */
document.addEventListener('DOMContentLoaded', function () {
    // ---------- DataTables ----------
    window.adminTables = {};
    if (window.jQuery && jQuery.fn.DataTable) {
        jQuery('table.datatable').each(function () {
            var $t = jQuery(this);
            var lastCol = $t.find('thead th').length - 1;
            window.adminTables[this.id || ('t' + Object.keys(window.adminTables).length)] = $t.DataTable({
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' },
                pageLength: 10,
                columnDefs: [{ orderable: false, targets: lastCol }]
            });
        });
    }

    // Filter kolom lewat <select class="js-dt-filter" data-table="#id" data-col="6">
    document.querySelectorAll('.js-dt-filter').forEach(function (sel) {
        sel.addEventListener('change', function () {
            var id = sel.dataset.table.replace('#', '');
            var table = window.adminTables[id];
            if (table) { table.column(parseInt(sel.dataset.col, 10)).search(sel.value, false, true).draw(); }
        });
    });

    // ---------- Konfirmasi hapus/arsip (modal) ----------
    var modalEl = document.getElementById('confirmModal');
    var pendingForm = null;
    if (modalEl && window.bootstrap) {
        var modal = new bootstrap.Modal(modalEl);
        document.querySelectorAll('form.js-confirm').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (form.dataset.confirmed === '1') { return; }
                e.preventDefault();
                pendingForm = form;
                document.getElementById('confirmMessage').textContent = form.dataset.message || 'Lanjutkan tindakan ini?';
                modal.show();
            });
        });
        document.getElementById('confirmYes').addEventListener('click', function () {
            if (pendingForm) { pendingForm.dataset.confirmed = '1'; modal.hide(); pendingForm.submit(); }
        });
    }

    // ---------- Validasi form sederhana ----------
    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.setAttribute('novalidate', 'novalidate');
        form.addEventListener('submit', function (e) {
            var firstBad = null;
            form.querySelectorAll('input, select, textarea').forEach(function (f) {
                if (!f.willValidate) { return; }
                var holder = f.closest('.mb-3, .col-md-6, .col-md-4') || f.parentNode;
                var fb = holder.querySelector('.js-fb');
                if (!f.checkValidity()) {
                    f.classList.add('is-invalid');
                    if (!fb) { fb = document.createElement('div'); fb.className = 'invalid-feedback js-fb'; f.insertAdjacentElement('afterend', fb); }
                    fb.textContent = f.validationMessage;
                    firstBad = firstBad || f;
                } else if (fb) { fb.remove(); f.classList.remove('is-invalid'); }
            });
            if (firstBad) { e.preventDefault(); e.stopImmediatePropagation(); firstBad.focus(); return; }
            if (form.classList.contains('js-once')) {
                var btn = form.querySelector('button[type="submit"], button:not([type])');
                if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...'; }
            }
        });
        form.addEventListener('input', function (e) {
            if (e.target.classList && e.target.classList.contains('is-invalid') && e.target.checkValidity()) { e.target.classList.remove('is-invalid'); }
        });
    });

    // ---------- Upload gambar: validasi + preview ----------
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var err = input.parentNode.querySelector('.file-error');
            var img = document.querySelector(input.dataset.preview);
            var file = input.files[0];
            var maxMb = parseFloat(input.dataset.maxMb || '2');
            if (err) { err.style.display = 'none'; }
            if (!file) { return; }
            var okType = /^image\/(jpeg|png|webp)$/.test(file.type);
            if (!okType || file.size > maxMb * 1024 * 1024) {
                input.value = '';
                if (err) { err.textContent = !okType ? 'File harus berupa gambar JPG, PNG, atau WEBP.' : 'Ukuran gambar maksimal ' + maxMb + ' MB.'; err.style.display = 'block'; }
                return;
            }
            if (img) { img.src = URL.createObjectURL(file); }
        });
    });

    // ---------- Alert otomatis tertutup ----------
    document.querySelectorAll('.alert-dismissible').forEach(function (el) {
        setTimeout(function () { if (window.bootstrap) { bootstrap.Alert.getOrCreateInstance(el).close(); } }, 6000);
    });
});
