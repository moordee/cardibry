<?php

namespace Database\Seeders;

use App\Models\MemberCard;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // English: Create the initial three-student demonstration data set.
    // Bahasa Indonesia: Buat data awal untuk tiga siswa yang digunakan dalam demonstrasi.
    public function run(): void
    {
        $ahmad = Student::create([
            'nis' => '25001',
            'name' => 'Ahmad Fauzan',
            'class_name' => 'X RPL 1',
            'major' => 'Rekayasa Perangkat Lunak',
        ]);
        $budi = Student::create([
            'nis' => '25002',
            'name' => 'Budi Santoso',
            'class_name' => 'X RPL 1',
            'major' => 'Rekayasa Perangkat Lunak',
        ]);
        Student::create([
            'nis' => '25003',
            'name' => 'Citra Lestari',
            'class_name' => 'X RPL 2',
            'major' => 'Rekayasa Perangkat Lunak',
        ]);

        foreach ([$ahmad, $budi] as $student) {
            MemberCard::create([
                'student_id' => $student->id,
                'member_number' => 'PUST-' . $student->nis,
                'status' => 'active',
                'issued_at' => '2026-11-09',
            ]);
        }
    }
}
