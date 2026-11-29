@extends('layouts.app')

@section('title', 'Cetak Bukti')
@section('breadcrumb', 'Cetak bukti')

@section('content')
    {{-- English: The card object comes from the selected route parameter or latest database record.
         Bahasa Indonesia: Objek kartu berasal dari parameter rute yang dipilih atau data terbaru basis data. --}}
    {{-- Tombol cetak memanggil dialog cetak browser. Gaya print pada layout
         menyembunyikan navigasi dan hanya menyisakan isi bukti. --}}
    <div class="pagehead">
        <div class="pagehead__title">
            <h1>Bukti penerbitan kartu anggota</h1>
            <p class="pagehead__sub">Tinjau rincian penerbitan, lalu cetak bukti untuk dokumentasi.</p>
        </div>
        <div class="pagehead__actions print-actions">
            <a class="btn btn-outline-secondary" href="{{ route('penerbitan') }}">Kembali ke penerbitan</a>
            <button class="btn btn-primary" type="button" data-action="print">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                Cetak bukti
            </button>
        </div>
    </div>

    {{-- Pratinjau bukti berdasarkan kartu anggota yang dipilih atau terbaru. --}}
    <article class="panel receipt" data-reveal aria-labelledby="receipt-title">
        <div class="d-flex align-items-center gap-3" style="padding-bottom:var(--s-5);border-bottom:1px solid var(--hairline)">
            <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span>
            <div>
                <p class="label">CARDIBRY</p>
                <p class="soft" style="font-size:var(--text-sm)">Perpustakaan Sekolah</p>
            </div>
        </div>

        <div style="padding:var(--s-5) 0">
            <p class="label">Dokumen penerbitan</p>
            <h2 id="receipt-title" style="margin-top:var(--s-2)">Bukti Penerbitan Kartu Anggota</h2>
            <p class="muted" style="margin-top:var(--s-2);font-size:var(--text-sm)">Dokumen ini menyatakan bahwa siswa berikut telah terdaftar sebagai anggota perpustakaan.</p>
        </div>

        {{-- Pasangan label/nilai menggunakan tabel agar tetap mudah dibaca di layar
             dan hasil cetak, termasuk oleh teknologi bantu. --}}
        <div class="tablewrap">
            <table class="table">
                <tbody>
                    @if ($card)
                        <tr><th scope="row">Nomor anggota</th><td class="num">{{ $card->member_number }}</td></tr>
                        <tr><th scope="row">NIS</th><td class="num">{{ $card->student->nis }}</td></tr>
                        <tr><th scope="row">Nama</th><td>{{ $card->student->name }}</td></tr>
                        <tr><th scope="row">Kelas</th><td>{{ $card->student->class_name }}</td></tr>
                        <tr><th scope="row">Jurusan</th><td>{{ $card->student->major }}</td></tr>
                        <tr><th scope="row">Tanggal terbit</th><td>{{ $card->issued_at->locale('id')->translatedFormat('d F Y') }}</td></tr>
                        <tr><th scope="row">Status</th><td><span class="badge {{ $card->status === 'active' ? 'badge--ok' : 'badge--warn' }}"><span class="dot"></span>{{ $card->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}</span></td></tr>
                    @else
                        <tr><th scope="row">Status</th><td>Belum ada kartu anggota yang diterbitkan.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-end gap-4 flex-wrap" style="margin-top:var(--s-7)">
            <p class="muted" style="max-width:46ch;font-size:var(--text-xs)">Bukti penerbitan kartu anggota yang tersimpan pada sistem CARDIBRY.</p>
            <div style="min-width:190px;text-align:center">
                <p class="muted" style="font-size:var(--text-xs)">Petugas perpustakaan</p>
                <p style="margin-top:var(--s-7);padding-top:var(--s-2);border-top:1px solid var(--hairline);font-size:var(--text-sm)">CARDIBRY</p>
            </div>
        </div>
    </article>
@endsection
