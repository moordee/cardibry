<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Database\Seeders\DatabaseSeeder;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    // English: Confirm that the database-backed dashboard returns successfully.
    // Bahasa Indonesia: Pastikan beranda yang memakai basis data berhasil ditampilkan.
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_card_can_be_issued_and_printed(): void
    {
        // English: Start with the known seed data, issue Citra's card, and verify the result.
        // Bahasa Indonesia: Mulai dengan data awal, terbitkan kartu Citra, lalu verifikasi hasilnya.
        $this->assertSame('sqlite', config('database.default'));
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->seed(DatabaseSeeder::class);

        $this->get('/penerbitan-kartu')->assertOk();

        $response = $this->post('/penerbitan-kartu', [
            'student_id' => 3,
            'status' => 'active',
            'issued_at' => '2026-11-23',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('member_cards', [
            'student_id' => 3,
            'member_number' => 'PUST-25003',
            'status' => 'active',
        ]);

        $this->get('/cetak-bukti')->assertOk();
    }
}
