<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda — CARDIBRY</title>
    <meta name="description" content="CARDIBRY — sistem penerbitan kartu anggota perpustakaan sekolah.">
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
    <style>
        @media print {
            @page { margin: 16mm; }
            :root { --canvas:#fff; --surface:#fff; --surface-2:#fff; --surface-3:#f4f4f4; --hairline:#d7dce2; --fg:#111827; --fg-soft:#374151; --fg-mute:#4b5563; color-scheme:light; }
            .app { display:block; min-height:0; }
            .rail,.cmdbar,.pagehead,.toasts,.palette,.scrim,.railscrim,.print-actions { display:none!important; }
            .main,.page { display:block; width:100%; max-width:none; padding:0; }
            .receipt { border-color:#d7dce2; }
        }
    </style>
</head>
<body>
<div class="app" data-rail="expanded" data-mobilenav="closed">
    <aside class="rail">
        <div class="rail__head">
            <a class="brand" href="/beranda" aria-label="CARDIBRY — ke beranda">
                <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="brand__word">CARDIBRY</span>
            </a>
        </div>
        <nav class="rail__scroll" aria-label="Navigasi utama">
            <div class="navgroup">
                <p class="navgroup__title">Pantau</p>
                <a class="navlink" href="/beranda" aria-current="page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                    <span>Beranda</span>
                </a>
            </div>
            <div class="navgroup">
                <p class="navgroup__title">Kelola</p>
                <a class="navlink" href="/penerbitan-kartu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.2"/><path d="M22 20v-2a4 4 0 0 0-3-3.8"/><path d="M16 3.2A4 4 0 0 1 16 11"/></svg>
                    <span>Penerbitan kartu</span>
                </a>
                <a class="navlink" href="/bukti-penerbitan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                    <span>Cetak bukti</span>
                </a>
            </div>
        </nav>
        <div class="rail__foot">
            <div class="usage">
                <div class="usage__row"><span class="label">Kartu terbit</span><span class="num soft">2 / 3</span></div>
                <div class="usage__bar"><div class="usage__fill" style="width:67%"></div></div>
            </div>
            <div class="userchip" aria-label="Pengguna: Petugas perpustakaan">
                <span class="avatar avatar--sm" aria-hidden="true" style="display:grid;place-items:center;font-family:var(--font-mono);font-size:var(--text-xs);color:var(--accent)">P</span>
                <span class="userchip__meta"><span class="userchip__name">Petugas Perpustakaan</span><span class="userchip__sub">Pengelola CARDIBRY</span></span>
            </div>
        </div>
    </aside>
    <div class="railscrim" aria-hidden="true"></div>
    <div class="main">
        <header class="cmdbar">
            <button class="btn btn-icon railtoggle" type="button" data-action="toggle-rail" aria-label="Buka atau ciutkan navigasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M9 4v16"/><path d="m14 10-2 2 2 2"/></svg>
            </button>
            <nav class="crumbs" aria-label="Lokasi halaman"><span>CARDIBRY</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg><b>Beranda</b></nav>
            <span class="cmdbar__spacer"></span>
            <button class="searchtrigger" type="button" data-action="open-palette" aria-label="Cari atau buka menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span>Cari atau buka menu…</span><kbd class="kbd">Ctrl K</kbd>
            </button>
            <button class="btn btn-icon" type="button" data-action="toggle-theme" aria-label="Beralih ke tema terang">
                <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/></svg>
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg>
            </button>
        </header>
        <main class="page">
            <div class="pagehead">
                <div class="pagehead__title">
                    <h1>Sistem Kartu Anggota Perpustakaan</h1>
                    <p class="pagehead__sub">Ringkasan data siswa dan status penerbitan kartu anggota.</p>
                </div>
                <div class="pagehead__actions">
                    <a class="btn btn-primary" href="/penerbitan-kartu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Penerbitan kartu anggota</a>
                </div>
            </div>
            <section class="northstar" data-reveal aria-labelledby="student-count-title">
                <div class="northstar__lead">
                    <p class="label" id="student-count-title">Total siswa</p>
                    <div class="northstar__value"><span class="num">3</span></div>
                    <p class="soft" style="font-size:var(--text-sm);max-width:46ch">Data siswa sekolah yang menjadi acuan penerbitan kartu anggota perpustakaan.</p>
                </div>
                <div class="substats" aria-label="Ringkasan kartu anggota">
                    <div class="substats__row"><span class="substats__label">Anggota terdaftar</span><span class="substats__value"><span class="num">2</span></span></div>
                    <div class="substats__row"><span class="substats__label">Belum memiliki kartu</span><span class="substats__value"><span class="num">1</span></span></div>
                    <div class="substats__row"><span class="substats__label">Kartu berstatus aktif</span><span class="substats__value"><span class="num">1</span></span></div>
                </div>
            </section>
            <section class="panel panel--flush" data-reveal aria-labelledby="student-list-title">
                <div class="panel__head">
                    <div><h2 id="student-list-title">Status kartu anggota</h2><p class="sechead__meta">Contoh data siswa dan keanggotaan perpustakaan.</p></div>
                    <a class="btn btn-outline-secondary" href="/penerbitan-kartu">Lihat penerbitan</a>
                </div>
                <div class="tablewrap">
                    <table class="table" data-sortable>
                        <thead><tr>
                            <th class="sortable" data-type="text">NIS <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                            <th class="sortable" data-type="text">Nama siswa <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                            <th>Kelas dan jurusan</th>
                            <th class="sortable" data-type="text">Status kartu <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                            <th>Nomor anggota</th>
                        </tr></thead>
                        <tbody>
                            <tr><td class="num">2024001</td><td><span class="person__name">Ahmad</span></td><td><span class="soft">XII</span><span class="muted"> · Rekayasa Perangkat Lunak</span></td><td><span class="badge badge--ok"><span class="dot"></span>Aktif</span></td><td class="num">PUST-2024001</td></tr>
                            <tr><td class="num">2024002</td><td><span class="person__name">Budi</span></td><td><span class="soft">XI</span><span class="muted"> · Desain Komunikasi Visual</span></td><td><span class="badge badge--warn"><span class="dot"></span>Tidak Aktif</span></td><td class="num">PUST-2024002</td></tr>
                            <tr><td class="num">2024003</td><td><span class="person__name">Citra</span></td><td><span class="soft">X</span><span class="muted"> · Akuntansi</span></td><td><span class="badge badge--warn"><span class="dot"></span>Belum memiliki kartu</span></td><td class="num">—</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <p class="muted" style="font-size:var(--text-xs)">Data contoh untuk pratinjau. Perubahan tidak disimpan ke basis data.</p>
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
        <a class="palette__item" href="/bukti-penerbitan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width("M6 9V2h12v7"/><path d("M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d("M6 14h12v8H6z"/></svg>Cetak bukti</a>
        <p class="palette__group label">Tampilan</p>
        <button class="palette__item" type="button" data-action="toggle-theme"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg>Ganti tema terang atau gelap</button>
        <p class="palette__empty" hidden>Menu tidak ditemukan.</p>
    </div>
</div>
<div class="toasts" aria-live="polite"></div>
<script src="js/charts.js" defer></script>
<script src="js/app.js" defer></script>
<script src="js/cardibry.js" defer></script>
</body>
</html>
