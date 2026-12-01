// js/tanggal.js - kolom tanggal berformat dd/mm/yyyy dengan tombol pilih dari kalender.
// Struktur HTML yang didukung:
//   <div class="tanggal-grup"> <input type="text"> <button class="btn-kalender"> <input type="date"> </div>
(function () {
    function keIso(teks) {
        var m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(teks);
        return m ? m[3] + '-' + m[2] + '-' + m[1] : '';
    }
    function keTampilan(iso) {
        var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso);
        return m ? m[3] + '/' + m[2] + '/' + m[1] : '';
    }
    function hariIniIso() {
        var d = new Date();
        var bln = ('0' + (d.getMonth() + 1)).slice(-2);
        var tgl = ('0' + d.getDate()).slice(-2);
        return d.getFullYear() + '-' + bln + '-' + tgl;
    }

    var grup = document.querySelectorAll('.tanggal-grup');
    Array.prototype.forEach.call(grup, function (g) {
        var teks   = g.querySelector('input[type="text"]');
        var kal    = g.querySelector('input[type="date"]');
        var tombol = g.querySelector('.btn-kalender');
        if (!teks || !kal || !tombol) { return; }

        if (g.getAttribute('data-max') === 'hari-ini') { kal.max = hariIniIso(); }

        // Pilih tanggal di kalender -> tulis ke kolom teks dd/mm/yyyy
        kal.addEventListener('change', function () {
            var t = keTampilan(kal.value);
            if (t) {
                teks.value = t;
                teks.dispatchEvent(new Event('input', { bubbles: true }));
                teks.focus();
            }
        });

        // Klik tombol -> buka kalender (di tanggal yang sudah diketik, bila valid)
        tombol.addEventListener('click', function () {
            kal.value = keIso(teks.value);
            if (typeof kal.showPicker === 'function') {
                try { kal.showPicker(); return; } catch (e) { /* lanjut ke cadangan */ }
            }
            kal.focus();
            kal.click();
        });
    });
})();
