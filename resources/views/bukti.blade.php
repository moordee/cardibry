<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Bukti — CARDIBRY</title>
    <meta name="description" content="Pratinjau bukti penerbitan kartu anggota perpustakaan CARDIBRY.">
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
        <div class="rail__head"><a class="brand" href="/beranda" aria-label="CARDIBRY — ke beranda"><span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span><span class="brand__word">CARDIBRY</span></a></div>
        <nav class="rail__scroll" aria-label="Navigasi utama">
            <div class="navgroup"><p class="navgroup__title">Pantau</p><a class="navlink" href="index.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg><span>Beranda</span></a></div>
            <div class="navgroup">
                <p class="navgroup__title">Kelola</p>
                <a class="navlink" href="/penerbitan-kartu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.2"/><path d="M22 20v-2a4 4 0 0 0-3-3.8"/><path d="M16 3.2A4 4 0 0 1 16 11"/></svg><span>Penerbitan kartu</span></a>
                <a class="navlink" href="/bukti-penerbitan" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2_2h-2"/><path d="M6 14h12v8H6z"/></svg><span>Cetak bukti</span></a>
            </div>
        </nav>
        <div class="rail__foot"><div class="usage"><div class="usage__row"><span class="label">Kartu terbit</span><span class="num soft">2 / 3</span></div><div class="usage__bar"><div class="usage__fill" style="width:67%"></div></div></div><div class="userchip" aria-label="Pengguna: Petugas perpustakaan"><span class="avatar avatar--sm" aria-hidden="true" style="display:grid;place-items:center;font-family:var(--font-mono);font-size:var(--text-xs);color:var(--accent)">P</span><span class="userchip__meta"><span class="userchip__name">Petugas Perpustakaan</span><span class="userchip__sub">Pengelola CARDIBRY</span></span></div></div>
    </aside>
    <div class="railscrim" aria-hidden="true"></div>
    <div class="main">
        <header class="cmdbar">
            <button class="btn btn-icon railtoggle" type="button" data-action="toggle-rail" aria-label="Buka atau ciutkan navigasi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M9 4v16"/><path d="m14 10-2 2 2 2"/></svg></button>
            <nav class="crumbs" aria-label="Lokasi halaman"><span>CARDIBRY</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg><b>Cetak bukti</b></nav>
            <span class="cmdbar__spacer"></span>
            <button class="searchtrigger" type="button" data-action="open-palette" aria-label="Cari atau buka menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><span>Cari atau buka menu…</span><kbd class="kbd">Ctrl K</kbd></button>
            <button class="btn btn-icon" type="button" data-action="toggle-theme" aria-label="Beralih ke tema terang"><svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/></svg><svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg></button>
        </header>
        <main class="page">
            <div class="pagehead">
                <div class="pagehead__title"><h1>Bukti penerbitan kartu anggota</h1><p class="pagehead__sub">Tinjau rincian penerbitan, lalu cetak bukti untuk dokumentasi.</p></div>
                <div class="pagehead__actions print-actions"><a class="btn btn-outline-secondary" href="/penerbitan-kartu">Kembali ke penerbitan</a><button class="btn btn-primary" type="button" data-action="print"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>Cetak bukti</button></div>
            </div>
            <article class="panel receipt" data-reveal aria-labelledby="receipt-title">
                <div class="d-flex align-items-center gap-3" style="padding-bottom:var(--s-5);border-bottom:1px solid var(--hairline)">
                    <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span>
                    <div><p class="label">CARDIBRY</p><p class="soft" style="font-size:var(--text-sm)">Perpustakaan Sekolah</p></div>
                </div>
                <div style="padding:var(--s-5) 0">
                    <p class="label">Dokumen penerbitan</p>
                    <h2 id="receipt-title" style="margin-top:var(--s-2)">Bukti Penerbitan Kartu Anggota</h2>
                    <p class="muted" style="margin-top:var(--s-2);font-size:var(--text-sm)">Dokumen ini menyatakan bahwa siswa berikut telah terdaftar sebagai anggota perpustakaan.</p>
                </div>
                <div class="tablewrap">
                    <table class="table"><tbody>
                        <tr><th scope="row">Nomor anggota</th><td class="num">PUST-2024001</td></tr>
                        <tr><th scope="row">NIS</th><td class="num">2024001</td></tr>
                        <tr><th scope="row">Nama</th><td>Ahmad</td></tr>
                        <tr><th scope="row">Kelas</th><td>XII</td></tr>
                        <tr><th scope="row">Jurusan</th><td>Rekayasa Perangkat Lunak</td></tr>
                        <tr><th scope="row">Tanggal terbit</th><td>1 Juli 2024</td></tr>
                        <tr><th scope="row">Status</th><td><span class="badge badge--ok"><span class="dot"></span>Aktif</span></td></tr>
                    </tbody></table>
                </div>
                <div class="d-flex justify-content-between align-items-end gap-4 flex-wrap" style="margin-top:var(--s-7)">
                    <p class="muted" style="max-width:46ch;font-size:var(--text-xs)">Bukti contoh untuk pratinjau. Data ini tidak berasal dari basis data CARDIBRY.</p>
                    <div style="min-width:190px;text-align:center"><p class="muted" style="font-size:var(--text-xs)">Petugas perpustakaan</p><p style="margin-top:var(--s-7);padding-top:var(--s-2);border-top:1px solid var(--hairline);font-size:var(--text-sm)">CARDIBRY</p></div>
                </div>
            </article>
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
        <a class="palette__item" href="/bukti-penerbitan"><svg viewBox="0 0 24 24" fill="none" stroke("M6 9V2h12v7"/><path d("M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2  
</div>
<div class="toasts" aria-live="polite"></div>
<script src="js/charts.js" defer></script>
<script src="js/app.js" defer></script>
<script src="js/cardibry.js" defer></script>
</body>
</html>
