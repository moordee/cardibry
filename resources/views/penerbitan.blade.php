<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penerbitan Kartu — CARDIBRY</title>
    <meta name="description" content="Pratinjau penerbitan kartu anggota perpustakaan CARDIBRY.">
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('cardibry-theme');
                if (theme) document.documentElement.dataset.theme = theme;
            } catch (error) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@500;600;700;800&family=Schibsted+Grotesk:wght@400;500;600;700&family=Azeret+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/tokens.css">
    <link rel="stylesheet" href="css/shell.css">
    <link rel="stylesheet" href="css/ui.css">
</head>
<body>
<div class="app" data-rail="expanded" data-mobilenav="closed">
    <aside class="rail">
        <div class="rail__head"><a class="brand" href="/beranda" aria-label="CARDIBRY — ke beranda"><span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span><span class="brand__word">CARDIBRY</span></a></div>
        <nav class="rail__scroll" aria-label="Navigasi utama">
            <div class="navgroup"><p class="navgroup__title">Pantau</p><a class="navlink" href="/beranda"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg><span>Beranda</span></a></div>
            <div class="navgroup">
                <p class="navgroup__title">Kelola</p>
                <a class="navlink" href="/penerbitan-kartu" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.2"/><path d="M22 20v-2a4 4 0 0 0-3-3.8"/><path d="M16 3.2A4 4 0 0 1 16 11"/></svg><span>Penerbitan kartu</span></a>
                <a class="navlink" href="/bukti-penerbitan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2  
    <div class="main">
        <header class="cmdbar">
            <button class="btn btn-icon railtoggle" type="button" data-action="toggle-rail" aria-label="Buka atau ciutkan navigasi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M9 4v16"/><path d="m14 10-2 2 2 2"/></svg></button>
            <nav class="crumbs" aria-label="Lokasi halaman"><span>CARDIBRY</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg><b>Penerbitan kartu</b></nav>
            <span class="cmdbar__spacer"></span>
            <button class="searchtrigger" type="button" data-action="open-palette" aria-label="Cari atau buka menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><span>Cari atau buka menu…</span><kbd class="kbd">Ctrl K</kbd></button>
            <button class="btn btn-icon" type="button" data-action="toggle-theme" aria-label="Beralih ke tema terang"><svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/></svg><svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg></button>
        </header>
        <main class="page">
            <div class="pagehead">
                <div class="pagehead__title"><h1>Penerbitan kartu anggota</h1><p class="pagehead__sub">Cari siswa berdasarkan NIS atau nama, lalu periksa status kepemilikan kartunya.</p></div>
                <div class="pagehead__actions"><a class="btn btn-outline-secondary" href="/bukti-penerbitan">Lihat contoh bukti</a></div>
            </div>
            <section class="panel panel--flush" data-reveal aria-labelledby="students-title">
                <div class="panel__head"><div><h2 id="students-title">Pilih siswa</h2><p class="sechead__meta">Siswa yang sudah memiliki kartu tidak dapat diterbitkan kartu kedua.</p></div></div>
                <div class="toolbar">
                    <label class="toolbar__search"><span class="sr-only">Cari siswa berdasarkan NIS atau nama</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input class="form-control" type="search" placeholder="Cari berdasarkan NIS atau nama…" data-table-filter="#studentTable"></label>
                    <span class="muted" style="font-size:var(--text-xs)">3 siswa contoh</span>
                </div>
                <div class="tablewrap">
                    <table class="table" id="studentTable" data-sortable>
                        <thead><tr>
                            <th class="sortable" data-type="text">NIS <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                            <th class="sortable" data-type="text">Nama siswa <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                            <th>Kelas</th><th>Jurusan</th><th>Status kartu</th><th><span class="sr-only">Aksi</span></th>
                        </tr></thead>
                        <tbody>
                            <tr><td class="num">2024001</td><td>Ahmad</td><td>XII</td><td>Rekayasa Perangkat Lunak</td><td><span class="badge badge--ok"><span class="dot"></span>Aktif</span></td><td><button class="btn btn-link btn-sm" type="button" data-select-student data-id="1" data-nis="2024001" data-name="Ahmad" data-class="XII" data-major="Rekayasa Perangkat Lunak" data-status="active" data-number="PUST-2024001">Pilih</button></td></tr>
                            <tr><td class="num">2024002</td><td>Budi</td><td>XI</td><td>Desain Komunikasi Visual</td><td><span class="badge badge--warn"><span class="dot"></span>Tidak Aktif</span></td><td><button class="btn btn-link btn-sm" type="button" data-select-student data-id="2" data-nis="2024002" data-name="Budi" data-class="XI" data-major="Desain Komunikasi Visual" data-status="inactive" data-number="PUST-2024002">Pilih</button></td></tr>
                            <tr><td class="num">2024003</td><td>Citra</td><td>X</td><td>Akuntansi</td><td><span class="badge badge--warn"><span class="dot"></span>Belum memiliki kartu</span></td><td><button class="btn btn-link btn-sm" type="button" data-select-student data-id="3" data-nis="2024003" data-name="Citra" data-class="X" data-major="Akuntansi" data-status="pending" data-number="">Pilih</button></td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="panel" data-reveal aria-labelledby="issue-form-title">
                <div class="sechead">
                    <div><h2 id="issue-form-title">Rincian penerbitan</h2><p class="sechead__meta">Periksa data siswa sebelum menerbitkan kartu anggota.</p></div>
                    <span class="badge badge--warn" data-student-status role="status" aria-live="polite"><span class="dot"></span>Belum dipilih</span>
                </div>
                <form id="issueForm">
                    <input type="hidden" id="studentId">
                    <div class="d-grid gap-4 grid--2">
                        <div class="field"><label for="studentNis">NIS</label><input class="form-control" id="studentNis" type="text" readonly></div>
                        <div class="field"><label for="studentName">Nama siswa</label><input class="form-control" id="studentName" type="text" readonly></div>
                        <div class="field"><label for="studentClass">Kelas</label><input class="form-control" id="studentClass" type="text" readonly></div>
                        <div class="field"><label for="studentMajor">Jurusan</label><input class="form-control" id="studentMajor" type="text" readonly></div>
                        <div class="field"><label for="memberNumber">Nomor anggota</label><input class="form-control num" id="memberNumber" type="text" readonly><span class="hint">Nomor contoh dibuat dari NIS siswa.</span></div>
                        <div class="field"><label for="issueDate">Tanggal terbit</label><input class="form-control" id="issueDate" type="date" required></div>
                        <div class="field"><label for="memberStatus">Status kartu</label><select class="form-select" id="memberStatus"><option value="active" selected>Aktif</option><option value="inactive">Tidak Aktif</option></select></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap" style="margin-top:var(--s-5)">
                        <button class="btn btn-primary" type="submit" data-issue-submit disabled><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Simulasikan penerbitan</button>
                        <p class="muted" data-issue-message role="status" aria-live="polite" style="font-size:var(--text-xs)">Pilih siswa yang belum memiliki kartu untuk melihat simulasi.</p>
                    </div>
                </form>
            </section>
            <p class="muted" style="font-size:var(--text-xs)">Mode pratinjau: penerbitan hanya simulasi dan tidak menyimpan atau mengirim data.</p>
        </main>
    </div>
</div>
<div class="scrim" id="paletteScrim" data-open="false" aria-hidden="true"></div>
<div class="palette" data-open="false" role="dialog" aria-modal="true" aria-label="Pencarian menu">
    <input class="palette__input form-control" type="text" placeholder="Cari halaman…" aria-label="Cari halaman">
    <div class="palette__list">
        <p class="palette__group label">Navigasi</p>
        <a class="palette__item" href="/beranda"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>Beranda</a>
        <a class="palette__item" href="/penerbitan-kartu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.2"/><path d="M22 20v-2a4 4 0 0 0-3-3.8"/></svg>Penerbitan kartu</a>
        <a class="palette__item" href="/bukti-penerbitan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>Cetak bukti</a>
        <p class="palette__group label">Tampilan</p><button class="palette__item" type="button" data-action="toggle-theme"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg>Ganti tema terang atau gelap</button>
        <p class="palette__empty" hidden>Menu tidak ditemukan.</p>
    </div>
</div>
<div class="toasts" aria-live="polite"></div>
<script src="js/charts.js" defer></script>
<script src="js/app.js" defer></script>
<script src="js/cardibry.js" defer></script>
</body>
</html>
