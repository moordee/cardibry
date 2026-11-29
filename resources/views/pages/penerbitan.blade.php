@extends('layouts.app')

@section('title', 'Penerbitan Kartu')
@section('breadcrumb', 'Penerbitan kartu')

@section('content')
    {{-- English: This page is the browser-facing entry point for the card issuance POST route.
         Bahasa Indonesia: Halaman ini adalah antarmuka penerbitan yang mengirim data ke rute POST. --}}
    {{-- Petunjuk alur dan tautan ke pratinjau bukti penerbitan. --}}
    <div class="pagehead">
        <div class="pagehead__title">
            <h1>Penerbitan kartu anggota</h1>
            <p class="pagehead__sub">Cari siswa berdasarkan NIS atau nama, lalu periksa status kepemilikan kartunya.</p>
        </div>
        <div class="pagehead__actions">
            <a class="btn btn-outline-secondary" href="{{ route('bukti') }}">Lihat contoh bukti</a>
        </div>
    </div>

    {{-- English: Student rows come from the database; filtering and sorting run in the browser.
         Bahasa Indonesia: Baris siswa berasal dari basis data; pencarian dan pengurutan dijalankan browser. --}}
    <section class="panel panel--flush" data-reveal aria-labelledby="students-title">
        <div class="panel__head">
            <div>
                <h2 id="students-title">Pilih siswa</h2>
                <p class="sechead__meta">Siswa yang sudah memiliki kartu tidak dapat diterbitkan kartu kedua.</p>
            </div>
        </div>
        <div class="toolbar">
            <label class="toolbar__search">
                <span class="sr-only">Cari siswa berdasarkan NIS atau nama</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input class="form-control" type="search" placeholder="Cari berdasarkan NIS atau nama…" data-table-filter="#studentTable">
            </label>
            <span class="muted" style="font-size:var(--text-xs)">{{ $students->count() }} siswa</span>
        </div>
        <div class="tablewrap">
            {{-- data-* pada tombol menjadi sumber data untuk mengisi formulir di bawah,
                 tanpa permintaan server atau pembacaan basis data. --}}
            <table class="table" id="studentTable" data-sortable>
                <thead>
                    <tr>
                        <th class="sortable" data-type="text">NIS <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                        <th class="sortable" data-type="text">Nama siswa <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg></th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Status kartu</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="num">{{ $student->nis }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->class_name }}</td>
                            <td>{{ $student->major }}</td>
                            <td>
                                @if ($student->memberCard)
                                    <span class="badge {{ $student->memberCard->status === 'active' ? 'badge--ok' : 'badge--warn' }}">
                                        <span class="dot"></span>{{ $student->memberCard->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                @else
                                    <span class="badge badge--warn"><span class="dot"></span>Belum memiliki kartu</span>
                                @endif
                            </td>
                            <td><button class="btn btn-link btn-sm" type="button" data-select-student data-id="{{ $student->id }}" data-nis="{{ $student->nis }}" data-name="{{ $student->name }}" data-class="{{ $student->class_name }}" data-major="{{ $student->major }}" data-status="{{ $student->memberCard?->status ?: 'pending' }}" data-number="{{ $student->memberCard?->member_number ?: '' }}">Pilih</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Formulir hanya simulasi visual. cardibry.js mencegah kirim ke server dan
         menonaktifkan tombol jika siswa yang dipilih sudah memiliki kartu. --}}
    <section class="panel" data-reveal aria-labelledby="issue-form-title">
        <div class="sechead">
            <div>
                <h2 id="issue-form-title">Rincian penerbitan</h2>
                <p class="sechead__meta">Periksa data siswa sebelum menerbitkan kartu anggota.</p>
            </div>
            <span class="badge {{ $selectedStudent && $selectedStudent->memberCard ? 'badge--ok' : 'badge--warn' }}" data-student-status role="status" aria-live="polite"><span class="dot"></span>{{ $selectedStudent && $selectedStudent->memberCard ? 'Aktif' : 'Belum memiliki kartu' }}</span>
        </div>

        <form method="POST" action="{{ route('penerbitan.issue') }}">
            @csrf
            <input type="hidden" name="student_id" id="studentId" value="{{ $selectedStudent?->id }}">
            {{-- Identitas diisi otomatis dari tombol "Pilih"; nomor anggota contoh dibentuk
                 dari NIS. Tanggal dan status tetap ditampilkan sebagai rancangan kolom. --}}
            <div class="d-grid gap-4 grid--2">
                <div class="field">
                    <label for="studentNis">NIS</label>
                    <input class="form-control" id="studentNis" type="text" value="{{ $selectedStudent?->nis }}" readonly>
                </div>
                <div class="field">
                    <label for="studentName">Nama siswa</label>
                    <input class="form-control" id="studentName" type="text" value="{{ $selectedStudent?->name }}" readonly>
                </div>
                <div class="field">
                    <label for="studentClass">Kelas</label>
                    <input class="form-control" id="studentClass" type="text" value="{{ $selectedStudent?->class_name }}" readonly>
                </div>
                <div class="field">
                    <label for="studentMajor">Jurusan</label>
                    <input class="form-control" id="studentMajor" type="text" value="{{ $selectedStudent?->major }}" readonly>
                </div>
                <div class="field">
                    <label for="memberNumber">Nomor anggota</label>
                    <input class="form-control num" id="memberNumber" type="text" value="{{ $selectedStudent ? 'PUST-' . $selectedStudent->nis : '' }}" readonly>
                    <span class="hint">Nomor contoh dibuat dari NIS siswa.</span>
                </div>
                <div class="field">
                    <label for="issueDate">Tanggal terbit</label>
                    <input class="form-control" id="issueDate" name="issued_at" type="date" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="field">
                    <label for="memberStatus">Status kartu</label>
                    <select class="form-select" id="memberStatus" name="status">
                        <option value="active" selected>Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap" style="margin-top:var(--s-5)">
                <button class="btn btn-primary" type="submit" data-issue-submit @if ($selectedStudent?->memberCard) disabled @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Terbitkan kartu
                </button>
                <p class="muted" data-issue-message role="status" aria-live="polite" style="font-size:var(--text-xs)">@if ($errors->any()){{ $errors->first() }}@else{{ session('success') ?: 'Periksa data sebelum menerbitkan kartu.' }}@endif</p>
            </div>
        </form>
    </section>
@endsection
