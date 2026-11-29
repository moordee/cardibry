@extends('layouts.app')

@section('title', 'Beranda')
@section('breadcrumb', 'Beranda')

@section('content')
    {{-- English: Values in this section come from CardibryController::beranda().
         Bahasa Indonesia: Nilai pada bagian ini berasal dari CardibryController::beranda(). --}}
    {{-- Judul dan CTA utama mengarahkan petugas langsung ke alur penerbitan. --}}
    <div class="pagehead">
        <div class="pagehead__title">
            <h1>Sistem Kartu Anggota Perpustakaan</h1>
            <p class="pagehead__sub">Ringkasan data siswa dan status penerbitan kartu anggota.</p>
        </div>
        <div class="pagehead__actions">
            <a class="btn btn-primary" href="{{ route('penerbitan') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Penerbitan kartu anggota
            </a>
        </div>
    </div>

    {{-- Pola north-star Brynvel: satu angka utama besar, metrik lain sebagai baris halus. --}}
    <section class="northstar" data-reveal aria-labelledby="student-count-title">
        <div class="northstar__lead">
            <p class="label" id="student-count-title">Total siswa</p>
            <div class="northstar__value">
                <span class="num">{{ $totalStudents }}</span>
            </div>
            <p class="soft" style="font-size:var(--text-sm);max-width:46ch">
                Data siswa sekolah yang menjadi acuan penerbitan kartu anggota perpustakaan.
            </p>
        </div>
        <div class="substats" aria-label="Ringkasan kartu anggota">
            <div class="substats__row">
                <span class="substats__label">Anggota terdaftar</span>
                <span class="substats__value"><span class="num">{{ $registeredCards }}</span></span>
            </div>
            <div class="substats__row">
                <span class="substats__label">Belum memiliki kartu</span>
                <span class="substats__value"><span class="num">{{ $totalStudents - $registeredCards }}</span></span>
            </div>
            <div class="substats__row">
                <span class="substats__label">Kartu berstatus aktif</span>
                <span class="substats__value"><span class="num">{{ $activeCards }}</span></span>
            </div>
        </div>
    </section>

    {{-- English: Ahmad and Budi have cards; Citra becomes registered after card issuance.
         Bahasa Indonesia: Ahmad dan Budi memiliki kartu; Citra terdaftar setelah kartu diterbitkan. --}}
    <section class="panel panel--flush" data-reveal aria-labelledby="student-list-title">
        <div class="panel__head">
            <div>
                <h2 id="student-list-title">Status kartu anggota</h2>
                <p class="sechead__meta">Contoh data siswa dan keanggotaan perpustakaan.</p>
            </div>
            <a class="btn btn-outline-secondary" href="{{ route('penerbitan') }}">Lihat penerbitan</a>
        </div>
        <div class="tablewrap">
            {{-- data-sortable mengaktifkan pengurutan sisi klien pada kolom bertanda sortable. --}}
            <table class="table" data-sortable>
                <thead>
                    <tr>
                        <th class="sortable" data-type="text">NIS <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                        <th class="sortable" data-type="text">Nama siswa <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                        <th>Kelas dan jurusan</th>
                        <th class="sortable" data-type="text">Status kartu <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                        <th>Nomor anggota</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="num">{{ $student->nis }}</td>
                            <td><span class="person__name">{{ $student->name }}</span></td>
                            <td><span class="soft">{{ $student->class_name }}</span><span class="muted"> · {{ $student->major }}</span></td>
                            <td>
                                @if ($student->memberCard)
                                    <span class="badge {{ $student->memberCard->status === 'active' ? 'badge--ok' : 'badge--warn' }}">
                                        <span class="dot"></span>{{ $student->memberCard->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                @else
                                    <span class="badge badge--warn"><span class="dot"></span>Belum memiliki kartu</span>
                                @endif
                            </td>
                            <td class="num">{{ $student->memberCard?->member_number ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- English: Live data is read from the database and may change after issuance.
         Bahasa Indonesia: Data langsung dibaca dari basis data dan dapat berubah setelah penerbitan. --}}
    <p class="muted" style="font-size:var(--text-xs)">Data diambil dari basis data CARDIBRY.</p>
@endsection
