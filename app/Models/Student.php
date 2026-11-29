<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    use HasFactory;

    // English: Allow these fields to be filled through Eloquent mass assignment.
    // Bahasa Indonesia: Izinkan kolom berikut diisi melalui Eloquent mass assignment.
    protected $fillable = [
        'nis',
        'name',
        'class_name',
        'major',
    ];

    public function memberCard(): HasOne
    {
        // English: Each student may own zero or one member card.
        // Bahasa Indonesia: Setiap siswa dapat memiliki nol atau satu kartu anggota.
        return $this->hasOne(MemberCard::class);
    }
}
