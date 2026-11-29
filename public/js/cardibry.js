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

        var issueForm = document.getElementById('issueForm');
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
        var date = document.getElementById('issueDate');
        var memberStatus = document.getElementById('memberStatus');
        var today = new Date();
        date.value = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, '0'),
            String(today.getDate()).padStart(2, '0')
        ].join('-');

        document.querySelectorAll('[data-select-student]').forEach(function (button) {
            button.addEventListener('click', function () {
                fields.id.value = button.dataset.id;
                fields.nis.value = button.dataset.nis;
                fields.name.value = button.dataset.name;
                fields.studentClass.value = button.dataset.class;
                fields.major.value = button.dataset.major;
                fields.number.value = button.dataset.number || 'PUST-' + button.dataset.nis;

                var studentStatus = button.dataset.status;
                var alreadyRegistered = studentStatus !== 'pending';
                var label = studentStatus === 'inactive' ? 'Tidak Aktif'
                    : studentStatus === 'active' ? 'Aktif' : 'Belum memiliki kartu';
                status.className = 'badge ' + (studentStatus === 'active' ? 'badge--ok' : 'badge--warn');
                status.innerHTML = '<span class="dot"></span>' + label;
                submit.disabled = alreadyRegistered;
                message.textContent = alreadyRegistered
                    ? 'Siswa ini sudah memiliki kartu anggota. Penerbitan ulang tidak dapat dilakukan.'
                    : 'Siswa belum memiliki kartu. Simulasi penerbitan siap dijalankan.';
            });
        });

        issueForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!fields.id.value) {
                message.textContent = 'Pilih siswa sebelum menjalankan simulasi.';
                return;
            }
            if (!date.reportValidity()) return;

            var button = document.querySelector('[data-select-student][data-id="' + fields.id.value + '"]');
            if (!button || button.dataset.status !== 'pending') {
                message.textContent = 'Siswa ini sudah memiliki kartu anggota.';
                return;
            }

            var newStatus = memberStatus.value;
            var newLabel = newStatus === 'active' ? 'Aktif' : 'Tidak Aktif';
            var rowBadge = button.closest('tr').querySelector('.badge');
            rowBadge.className = 'badge ' + (newStatus === 'active' ? 'badge--ok' : 'badge--warn');
            rowBadge.innerHTML = '<span class="dot"></span>' + newLabel;
            fields.number.value = 'PUST-' + fields.nis.value;
            button.dataset.status = newStatus;
            button.dataset.number = fields.number.value;
            status.className = 'badge ' + (newStatus === 'active' ? 'badge--ok' : 'badge--warn');
            status.innerHTML = '<span class="dot"></span>' + newLabel;
            submit.disabled = true;
            message.textContent = 'Simulasi berhasil. Perubahan ini hanya berlaku di halaman ini dan tidak disimpan.';
        });
    });
})();
