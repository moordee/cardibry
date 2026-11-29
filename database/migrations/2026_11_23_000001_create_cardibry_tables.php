<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // English: Store identity and class information for each school student.
        // Bahasa Indonesia: Simpan identitas dan informasi kelas setiap siswa sekolah.
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 20)->unique();
            $table->string('name');
            $table->string('class_name', 50);
            $table->string('major');
            $table->timestamps();
        });

        Schema::create('member_cards', function (Blueprint $table) {
            // English: Link each card to one student; each student can have only one card.
            // Bahasa Indonesia: Hubungkan satu kartu dengan satu siswa; setiap siswa hanya boleh memiliki satu kartu.
            $table->id();
            $table->foreignId('student_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('member_number', 30)->unique();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('issued_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_cards');
        Schema::dropIfExists('students');
    }
};
