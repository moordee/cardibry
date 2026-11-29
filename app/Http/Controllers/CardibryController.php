<?php

namespace App\Http\Controllers;

use App\Models\MemberCard;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardibryController extends Controller
{
    // English: Build dashboard metrics from the student and card tables.
    // Bahasa Indonesia: Susun ringkasan beranda dari tabel siswa dan kartu.
    public function beranda(): View
    {
        $students = Student::with('memberCard')->orderBy('nis')->get();

        return view('pages.beranda', [
            'students' => $students,
            'totalStudents' => $students->count(),
            'registeredCards' => $students->filter(fn (Student $student) => $student->memberCard)->count(),
            'activeCards' => $students->filter(
                fn (Student $student) => $student->memberCard?->status === 'active'
            )->count(),
        ]);
    }

    public function penerbitan(): View
    {
        $students = Student::with('memberCard')->orderBy('nis')->get();

        return view('pages.penerbitan', [
            'students' => $students,
            'selectedStudent' => $students->first(fn (Student $student) => ! $student->memberCard)
                ?: $students->first(),
        ]);
    }

    public function issue(Request $request): RedirectResponse
    {
        // English: Validate untrusted form input before querying or creating records.
        // Bahasa Indonesia: Validasi input formulir sebelum menjalankan kueri atau membuat data.
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'status' => ['required', 'in:active,inactive'],
            'issued_at' => ['required', 'date'],
        ]);

        $student = Student::findOrFail($validated['student_id']);

        // English: The unique card relationship prevents issuing a second card.
        // Bahasa Indonesia: Relasi kartu yang unik mencegah penerbitan kartu kedua.
        if ($student->memberCard) {
            return back()->withErrors([
                'student_id' => 'Siswa ini sudah memiliki kartu anggota.',
            ]);
        }

        $card = MemberCard::create([
            'student_id' => $student->id,
            'member_number' => 'PUST-' . $student->nis,
            'status' => $validated['status'],
            'issued_at' => $validated['issued_at'],
        ]);

        return redirect()
            ->route('bukti.card', $card)
            ->with('success', 'Kartu anggota berhasil diterbitkan.');
    }

    public function bukti(?MemberCard $card = null): View
    {
        // English: Prefer the requested card; otherwise show the latest issued card.
        // Bahasa Indonesia: Prioritaskan kartu yang dipilih; jika tidak ada, tampilkan kartu terbaru.
        $card ??= MemberCard::with('student')
            ->latest('issued_at')
            ->latest('id')
            ->first();

        if ($card) {
            $card->loadMissing('student');
        }

        return view('pages.bukti', ['card' => $card]);
    }
}
