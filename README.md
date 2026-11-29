# CARDIBRY

CARDIBRY is a Laravel 12 application for managing school library membership cards. It stores student and card records in MySQL and keeps the existing dashboard interface.

CARDIBRY adalah aplikasi Laravel 12 untuk mengelola kartu anggota perpustakaan sekolah. Aplikasi menyimpan data siswa dan kartu di MySQL dengan tetap mempertahankan tampilan dashboard yang ada.

## English

### Requirements

- PHP 8.2 or newer with the `pdo_mysql` extension
- Composer
- MySQL 8 (Laragon's MySQL is supported)
- Node.js and npm if you need to rebuild frontend assets

### Setup

1. Start MySQL and create a database named `cardibry` (or choose another name and update `.env`).
2. Copy the example environment file and set the MySQL password for your machine:

   ```powershell
   Copy-Item .env.example .env
   ```

   Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. Do not put local passwords in `.env.example`.
3. Install dependencies, generate the app key, and create the schema with sample data:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```
4. Start the application:

   ```powershell
   php artisan serve
   ```

   Open the URL printed by Artisan, usually `http://127.0.0.1:8000`.

To completely recreate the database and sample records, use `php artisan migrate:fresh --seed`. **This drops every table in the configured database.**

### How the application is connected

```text
Browser
  -> routes/web.php
  -> CardibryController
  -> Student / MemberCard Eloquent models
  -> MySQL tables
  -> Blade pages and shared layout
  -> JavaScript interactions in public/assets/js
```

- `routes/web.php` maps URLs to controller actions.
- `app/Http/Controllers/CardibryController.php` loads dashboard and issuance data, validates submissions, creates cards, and selects receipt data.
- `app/Models/Student.php` and `app/Models/MemberCard.php` define the student/card relationship.
- `database/migrations/2026_11_23_000001_create_cardibry_tables.php` creates the `students` and `member_cards` tables. A unique student ID on `member_cards` enforces at most one card per student.
- `database/seeders/DatabaseSeeder.php` inserts three sample students and two initial cards.
- `resources/views/pages` contains the dashboard, issuance form, and printable receipt. `resources/views/layouts/app.blade.php` provides shared navigation and layout.
- `public/assets/js/cardibry.js` fills the issuance form when a student is selected and invokes the browser print dialog.
- `public/assets/js/app.js` handles shared UI interactions such as the theme, navigation rail, command palette, and table filtering.
- `app/Providers/AppServiceProvider.php` shares live student and active-card totals with the shared layout.
- `public/assets/css/tokens.css` defines the dark and light palettes, including accessible muted/faint text colors. `public/assets/css/ui.css` maps Bootstrap table text, border, hover, striped, and active states to CARDIBRY's theme tokens, so every table column stays readable in both themes without changing the layout.

### Main routes

| Method | URL | Purpose |
|---|---|---|
| GET | `/` | Dashboard totals and student card statuses |
| GET | `/penerbitan-kartu` | Student list and card issuance form |
| POST | `/penerbitan-kartu` | Validate and issue a card |
| GET | `/cetak-bukti` | Show the most recently issued card receipt |
| GET | `/cetak-bukti/{card}` | Show a specific card receipt |

### Card issuance flow

1. The issuance page loads students and their current cards from MySQL.
2. Selecting a student fills the existing form; students who already have a card cannot be issued another.
3. The form posts the student ID, card status, and issue date to Laravel.
4. The controller validates the values, creates a `PUST-{NIS}` card number, and redirects to its receipt.
5. Dashboard and layout totals are read from MySQL on subsequent requests.

The **Cetak bukti** button calls the browser's print dialog. Print styles hide navigation and retain the receipt.

### Tests

```powershell
php artisan test
php artisan route:list
```

The automated tests use an isolated in-memory SQLite database configured in `phpunit.xml`. Its `force="true"` environment settings keep a developer's MySQL `.env` values from leaking into tests; the running application still uses MySQL from `.env`. Feature tests cover the dashboard and issuance/receipt flow.

### Theme and contrast

The interface defaults to dark mode. The theme toggle stores the preference in browser local storage. Shared color tokens control text contrast on the dashboard, issuance form, and receipt; table-specific Bootstrap variables are also explicitly tied to those tokens because Bootstrap otherwise supplies its own table-cell colors.

---

## Bahasa Indonesia

### Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`
- Composer
- MySQL 8 (MySQL Laragon dapat digunakan)
- Node.js dan npm jika perlu membangun ulang aset frontend

### Pengaturan

1. Jalankan MySQL dan buat basis data bernama `cardibry` (atau gunakan nama lain lalu sesuaikan `.env`).
2. Salin berkas konfigurasi contoh dan isi kata sandi MySQL untuk komputer Anda:

   ```powershell
   Copy-Item .env.example .env
   ```

   Atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`. Jangan menaruh kata sandi lokal di `.env.example`.
3. Pasang dependensi, buat kunci aplikasi, dan buat struktur basis data beserta data contoh:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```
4. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

   Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

Untuk membuat ulang seluruh basis data dan data contoh, jalankan `php artisan migrate:fresh --seed`. **Perintah ini menghapus semua tabel pada basis data yang dikonfigurasi.**

### Cara bagian-bagian aplikasi terhubung

```text
Browser
  -> routes/web.php
  -> CardibryController
  -> model Eloquent Student / MemberCard
  -> tabel MySQL
  -> halaman Blade dan layout bersama
  -> interaksi JavaScript di public/assets/js
```

- `routes/web.php` menghubungkan URL dengan aksi controller.
- `app/Http/Controllers/CardibryController.php` memuat data beranda dan penerbitan, memvalidasi formulir, membuat kartu, dan memilih data bukti.
- `app/Models/Student.php` dan `app/Models/MemberCard.php` mendefinisikan relasi siswa dan kartu.
- `database/migrations/2026_11_23_000001_create_cardibry_tables.php` membuat tabel `students` dan `member_cards`. ID siswa yang unik pada `member_cards` memastikan satu siswa maksimal memiliki satu kartu.
- `database/seeders/DatabaseSeeder.php` memasukkan tiga siswa contoh dan dua kartu awal.
- `resources/views/pages` berisi halaman beranda, formulir penerbitan, dan bukti yang dapat dicetak. `resources/views/layouts/app.blade.php` menyediakan navigasi dan layout bersama.
- `public/assets/js/cardibry.js` mengisi formulir setelah siswa dipilih dan membuka dialog cetak browser.
- `public/assets/js/app.js` menangani interaksi umum UI seperti tema, navigasi, palet perintah, dan filter tabel.
- `app/Providers/AppServiceProvider.php` membagikan jumlah siswa dan kartu aktif terkini ke layout bersama.
- `public/assets/css/tokens.css` mendefinisikan palet gelap/terang, termasuk warna teks sekunder yang mudah dibaca. `public/assets/css/ui.css` menghubungkan warna teks, garis, hover, baris selang-seling, dan status aktif tabel Bootstrap ke token tema CARDIBRY agar seluruh kolom tabel tetap terbaca di kedua tema tanpa mengubah layout.

### Rute utama

| Metode | URL | Fungsi |
|---|---|---|
| GET | `/` | Ringkasan beranda dan status kartu siswa |
| GET | `/penerbitan-kartu` | Daftar siswa dan formulir penerbitan kartu |
| POST | `/penerbitan-kartu` | Validasi dan penerbitan kartu |
| GET | `/cetak-bukti` | Menampilkan bukti kartu yang terbaru diterbitkan |
| GET | `/cetak-bukti/{card}` | Menampilkan bukti kartu tertentu |

### Alur penerbitan kartu

1. Halaman penerbitan memuat data siswa dan kartu yang sudah dimiliki dari MySQL.
2. Memilih siswa mengisi formulir yang tersedia; siswa yang sudah memiliki kartu tidak dapat diterbitkan kartu kedua.
3. Formulir mengirim ID siswa, status kartu, dan tanggal terbit ke Laravel.
4. Controller memvalidasi data, membuat nomor kartu `PUST-{NIS}`, lalu membuka halaman bukti.
5. Jumlah pada beranda dan layout dibaca dari MySQL pada permintaan berikutnya.

Tombol **Cetak bukti** membuka dialog cetak browser. Gaya cetak menyembunyikan navigasi dan mempertahankan tampilan bukti.

### Pengujian

```powershell
php artisan test
php artisan route:list
```

Pengujian otomatis menggunakan SQLite dalam memori yang terisolasi dan dikonfigurasi di `phpunit.xml`. Pengaturan `force="true"` mencegah nilai MySQL dari `.env` pengembang terbawa ke pengujian; aplikasi yang dijalankan tetap menggunakan MySQL dari `.env`. Pengujian fitur mencakup beranda serta alur penerbitan dan bukti kartu.

### Tema dan kontras

Antarmuka menggunakan tema gelap sebagai bawaan. Tombol tema menyimpan preferensi di local storage browser. Token warna bersama mengatur kontras teks pada beranda, formulir penerbitan, dan bukti; variabel khusus tabel Bootstrap juga secara eksplisit dihubungkan ke token tersebut karena Bootstrap dapat menetapkan warna sel tabelnya sendiri.
