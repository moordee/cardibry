<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    {{-- Metadata dasar dan judul yang diisi oleh tiap halaman melalui @section. --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — CARDIBRY</title>
    <meta name="description" content="CARDIBRY — sistem penerbitan kartu anggota perpustakaan sekolah.">

    {{-- Tema dipasang sebelum halaman digambar agar pilihan tersimpan tidak berkedip.
         Kunci penyimpanan ini harus sama dengan yang dipakai oleh app.js. --}}
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('cardibry-theme');
                if (theme) document.documentElement.dataset.theme = theme;
            } catch (error) {}
        })();
    </script>

    {{-- Font, Bootstrap, lalu tiga lapisan CSS template: token, kerangka, dan komponen. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@500;600;700;800&family=Schibsted+Grotesk:wght@400;500;600;700&family=Azeret+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/shell.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ui.css') }}">
    @stack('styles')

    {{-- Saat mencetak, sisakan dokumen bukti dan sembunyikan elemen navigasi layar. --}}
    <style>
        @media print {
            @page { margin: 16mm; }
            :root {
                --canvas: #fff;
                --surface: #fff;
                --surface-2: #fff;
                --surface-3: #f4f4f4;
                --hairline: #d7dce2;
                --fg: #111827;
                --fg-soft: #374151;
                --fg-mute: #4b5563;
                color-scheme: light;
            }
            .app { display: block; min-height: 0; }
            .rail, .cmdbar, .pagehead, .toasts, .palette, .scrim, .railscrim,
            .print-actions { display: none !important; }
            .main, .page { display: block; width: 100%; max-width: none; padding: 0; }
            .receipt { border-color: #d7dce2; }
        }
    </style>
</head>
<body>
{{-- English: Shared layout receives live rail totals from AppServiceProvider.
     Bahasa Indonesia: Layout bersama menerima total kartu langsung dari AppServiceProvider. --}}
{{-- Kerangka bersama: rel kiri tetap, bilah perintah di atas, dan isi halaman di tengah. --}}
<div class="app" data-rail="expanded" data-mobilenav="closed">
    <aside class="rail">
        {{-- Merek dan tautan navigasi; routeIs memberi penanda halaman yang sedang aktif. --}}
        <div class="rail__head">
            <a class="brand" href="{{ route('beranda') }}" aria-label="CARDIBRY — ke beranda">
                <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="brand__word">CARDIBRY</span>
            </a>
        </div>

        <nav class="rail__scroll" aria-label="Navigasi utama">
            <div class="navgroup">
                <p class="navgroup__title">Pantau</p>
                <a class="navlink" href="{{ route('beranda') }}" @if(request()->routeIs('beranda')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                    <span>Beranda</span>
                </a>
            </div>

            <div class="navgroup">
                <p class="navgroup__title">Kelola</p>
                <a class="navlink" href="{{ route('penerbitan') }}" @if(request()->routeIs('penerbitan')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.2"/><path d="M22 20v-2a4 4 0 0 0-3-3.8"/><path d="M16 3.2A4 4 0 0 1 16 11"/></svg>
                    <span>Penerbitan kartu</span>
                </a>
                <a class="navlink" href="{{ route('bukti') }}" @if(request()->routeIs('bukti')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                    <span>Cetak bukti</span>
                </a>
            </div>
        </nav>

        {{-- Contoh meter dan identitas petugas, mengikuti bagian bawah rail Brynvel. --}}
        <div class="rail__foot">
            <div class="usage">
                <div class="usage__row">
                    <span class="label">Kartu terbit</span>
                    <span class="num soft">{{ $railActiveCards }} / {{ $railTotalStudents }}</span>
                </div>
                <div class="usage__bar"><div class="usage__fill" style="width: {{ $railTotalStudents > 0 ? round(($railActiveCards / $railTotalStudents) * 100) : 0 }}%"></div></div>
            </div>
            <div class="userchip" aria-label="Pengguna: Petugas perpustakaan">
                <span class="avatar avatar--sm" aria-hidden="true" style="display:grid;place-items:center;font-family:var(--font-mono);font-size:var(--text-xs);color:var(--accent)">P</span>
                <span class="userchip__meta">
                    <span class="userchip__name">Petugas Perpustakaan</span>
                    <span class="userchip__sub">Pengelola CARDIBRY</span>
                </span>
            </div>
        </div>
    </aside>

    {{-- Lapisan penutup rail pada navigasi seluler; app.js menutup menu saat diklik. --}}
    <div class="railscrim" aria-hidden="true"></div>

    <div class="main">
        {{-- Bilah perintah bersama: buka/tutup rail, lokasi, pencarian menu, dan tema. --}}
        <header class="cmdbar">
            <button class="btn btn-icon railtoggle" type="button" data-action="toggle-rail" aria-label="Buka atau ciutkan navigasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M9 4v16"/><path d="m14 10-2 2 2 2"/></svg>
            </button>

            <nav class="crumbs" aria-label="Lokasi halaman">
                <span>CARDIBRY</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                <b>@yield('breadcrumb')</b>
            </nav>

            <span class="cmdbar__spacer"></span>

            <button class="searchtrigger" type="button" data-action="open-palette" aria-label="Cari atau buka menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span>Cari atau buka menu…</span>
                <kbd class="kbd">Ctrl K</kbd>
            </button>

            <button class="btn btn-icon" type="button" data-action="toggle-theme" aria-label="Beralih ke tema terang">
                <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/></svg>
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg>
            </button>
        </header>

        {{-- Setiap halaman mengisi bagian ini lewat @section('content'). --}}
        <main class="page">
            @yield('content')
        </main>
    </div>
</div>

{{-- Palet navigasi dipakai oleh tombol pencarian dan pintasan Ctrl+K. --}}
<div class="scrim" id="paletteScrim" data-open="false" aria-hidden="true"></div>
<div class="palette" data-open="false" role="dialog" aria-modal="true" aria-label="Pencarian menu">
    <input class="palette__input form-control" type="text" placeholder="Cari halaman…" aria-label="Cari halaman">
    <div class="palette__list">
        <p class="palette__group label">Navigasi</p>
        <a class="palette__item" href="{{ route('beranda') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
            Beranda
        </a>
        <a class="palette__item" href="{{ route('penerbitan') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.2"/><path d="M22 20v-2a4 4 0 0 0-3-3.8"/></svg>
            Penerbitan kartu
        </a>
        <a class="palette__item" href="{{ route('bukti') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
            Cetak bukti
        </a>
        <p class="palette__group label">Tampilan</p>
        <button class="palette__item" type="button" data-action="toggle-theme">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg>
            Ganti tema terang atau gelap
        </button>
        <p class="palette__empty" hidden>Menu tidak ditemukan.</p>
    </div>
</div>

{{-- app.js menambahkan pesan sementara ke wadah ini; aria-live membacakannya. --}}
<div class="toasts" aria-live="polite"></div>

{{-- Skrip grafik dan perilaku template, lalu perilaku khusus CARDIBRY. defer menjaga urutan
     pemuatan tanpa menghalangi parser HTML; semua skrip memasang handler setelah DOM siap. --}}
<script src="{{ asset('assets/js/charts.js') }}" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="{{ asset('assets/js/app.js') }}" defer></script>
<script src="{{ asset('assets/js/cardibry.js') }}" defer></script>
</body>
</html>
