(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        // English: Keep browser printing as a native print dialog.
        // Bahasa Indonesia: Tetap gunakan dialog cetak bawaan browser.
        document.querySelectorAll('[data-action="print"]').forEach(function (button) {
            button.addEventListener('click', function () {
                window.print();
            });
        });

        // English: Locate the real issuance form; it submits to the Laravel POST route.
        // Bahasa Indonesia: Temukan formulir penerbitan nyata yang dikirim ke rute POST Laravel.
        var issueForm = document.querySelector('form[action]');
        if (!issueForm) return;

        var fields = {
            id: document.getElementById('studentId'),
            nis: document.getElementById('studentNis'),
            name: document.getElementById('studentName'),
            studentClass: document.getElementById('studentClass'),
            major: document.getElementById('studentMajor'),
            number: document.getElementById('memberNumber')
        };
        var status = document.querySelector('[data-student-status]');
        var message = document.querySelector('[data-issue-message]');
        var submit = document.querySelector('[data-issue-submit]');

        document.querySelectorAll('[data-select-student]').forEach(function (button) {
            button.addEventListener('click', function () {
                // English: Copy the selected database record into the existing form fields.
                // Bahasa Indonesia: Salin data basis data yang dipilih ke kolom formulir yang ada.
                fields.id.value = button.dataset.id;
                fields.nis.value = button.dataset.nis;
                fields.name.value = button.dataset.name;
                fields.studentClass.value = button.dataset.class;
                fields.major.value = button.dataset.major;
                fields.number.value = button.dataset.number || 'PUST-' + button.dataset.nis;

                var alreadyRegistered = button.dataset.status !== 'pending';
                status.className = 'badge ' + (alreadyRegistered ? 'badge--ok' : 'badge--warn');
                status.innerHTML = '<span class="dot"></span>' + (alreadyRegistered ? 'Aktif' : 'Belum memiliki kartu');
                submit.disabled = alreadyRegistered;
                message.textContent = alreadyRegistered
                    ? 'Siswa ini sudah memiliki kartu anggota. Penerbitan ulang tidak dapat dilakukan.'
                    : 'Siswa belum memiliki kartu. Periksa data lalu terbitkan kartu.';
            });
        });
    });
})();
