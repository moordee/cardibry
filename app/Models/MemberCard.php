<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberCard extends Model
{
    use HasFactory;

    // English: These fields are accepted when a card is created or updated.
    // Bahasa Indonesia: Kolom berikut diterima saat kartu dibuat atau diperbarui.
    protected $fillable = [
        'student_id',
        'member_number',
        'status',
        'issued_at',
    ];

    protected function casts(): array
    {
        // English: Convert issued_at from database text into a Carbon date object.
        // Bahasa Indonesia: Ubah issued_at dari teks basis data menjadi objek tanggal Carbon.
        return [
            'issued_at' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        // English: One card belongs to exactly one student.
        // Bahasa Indonesia: Satu kartu dimiliki tepat oleh satu siswa.
        return $this->belongsTo(Student::class);
    }
}
