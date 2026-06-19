---

## LANGKAH 2 — Konfigurasi SQLite

- Edit `.env`: set `DB_CONNECTION=sqlite`, hapus atau komentari baris DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD
- Tambahkan `DB_DATABASE=` dengan path absolut ke `database/database.sqlite`
- Buat file: `database/database.sqlite`
- Edit `config/database.php` pastikan default sqlite terkonfigurasi benar

---

## LANGKAH 3 — Migrations

Buat dan jalankan migration untuk tabel berikut:

### events
- id, name, date, location, description (nullable), timestamps

### divisions
- id, event_id (FK), name, timestamps

### categories
- id, event_id (FK), name, timestamps

### athletes
- id, event_id (FK), name, club, bib_number, division_id (FK), category_id (FK), gender (nullable), birth_date (nullable), timestamps

### targets
- id, event_id (FK), target_number, timestamps

### target_athlete (pivot)
- id, target_id (FK), athlete_id (FK), position (1-4), timestamps

### ends
- id, target_id (FK), end_number, timestamps

### scores
- id, end_id (FK), athlete_id (FK), arrow_number, score (string: 0-10 atau 'M'), timestamps

### users
- id, name, email, password, role (enum: admin, scorer, viewer), timestamps

---

## LANGKAH 4 — Models & Relationships

Buat model dengan relasi lengkap:
- Event → hasMany: Division, Category, Athlete, Target
- Division → belongsTo: Event; hasMany: Athlete
- Category → belongsTo: Event; hasMany: Athlete
- Athlete → belongsTo: Event, Division, Category; belongsToMany: Target (via target_athlete)
- Target → belongsTo: Event; belongsToMany: Athlete (via target_athlete); hasMany: End
- End → belongsTo: Target; hasMany: Score
- Score → belongsTo: End, Athlete

---

## LANGKAH 5 — Seeder & User Roles

Buat seeder untuk user default:
- Admin: admin@miniseo.local / password
- Scorer: scorer@miniseo.local / password
- Viewer: viewer@miniseo.local / password

Tambahkan kolom `role` ke users migration jika belum ada.

---

## LANGKAH 6 — Authentication & Role Middleware

- Gunakan Laravel Breeze (jika belum ada) ATAU buat auth manual sederhana (login/logout)
- Buat middleware `CheckRole` untuk membatasi akses berdasarkan role: admin, scorer, viewer
- Daftarkan middleware di bootstrap/app.php atau Kernel.php

---

## LANGKAH 7 — Layout & Views

Buat layout utama `resources/views/layouts/app.blade.php`:
- Navbar dengan nama event aktif
- Livewire scripts & styles
- Slot konten utama
- Desain sederhana, mobile-friendly menggunakan Tailwind CSS

Buat layout terpisah `layouts/viewer.blade.php` untuk mode fullscreen Live Display.

---

## LANGKAH 8 — Modul Admin (Livewire Components)

Buat Livewire component untuk setiap fitur berikut:

### Event Management (`Admin/EventManager`)
- List semua event
- Form tambah/edit event (nama, tanggal, lokasi, deskripsi)
- Hapus event

### Division & Category (`Admin/DivisionManager`, `Admin/CategoryManager`)
- CRUD divisi per event
- CRUD kategori per event

### Athlete Management (`Admin/AthleteManager`)
- CRUD atlet (nama, klub, bib, divisi, kategori, gender opsional, tgl lahir opsional)
- Filter berdasarkan divisi & kategori

### Target Placement (`Admin/TargetManager`)
- Input jumlah target
- Generate penempatan atlet otomatis (round-robin ke target, maks 4 atlet per target)
- Edit penempatan manual
- Cetak daftar target (route ke halaman print-friendly)

### QR Target Generator
- Setiap target memiliki QR Code unik
- QR Code mengarah ke URL: `/score/target/{target_number}`
- Gunakan library `simplesoftwareio/simple-qrcode` untuk generate QR
- Tampilkan QR per target di halaman admin, bisa dicetak

---

## LANGKAH 9 — Modul Scoring (Livewire)

Buat component `Scoring/TargetScoring`:

- Diakses via URL: `/score/target/{target_number}`
- Tampilkan daftar atlet di target tersebut
- Untuk setiap atlet, tampilkan tombol skor: [10][9][8][7][6][5][4][3][2][1][M]
- Skor per end (default 6 panah per end)
- Autosave ke database saat tombol ditekan
- Tampilkan riwayat skor per end
- Hitung total skor otomatis
- Accessible via smartphone (tampilan responsif)

---

## LANGKAH 10 — Leaderboard Realtime (Livewire)

Buat component `Leaderboard/RealtimeLeaderboard`:

- URL: `/ranking`
- Tampilkan ranking: No, Nama Atlet, Klub, Total Skor
- Update otomatis setiap 5 detik (gunakan Livewire polling: `wire:poll.5s`)
- Filter berdasarkan divisi
- Filter berdasarkan kategori
- Urutkan berdasarkan total skor tertinggi

---

## LANGKAH 11 — Live Display (Viewer Mode)

Buat component `Viewer/LiveDisplay`:

- URL: `/live`
- Gunakan layout fullscreen (layouts/viewer.blade.php)
- Tampilkan: Nama Event, Divisi/Kategori aktif, Ranking realtime, Total Skor
- Update otomatis tanpa refresh (`wire:poll.5s`)
- Desain besar dan jelas untuk TV/monitor/proyektor

---

## LANGKAH 12 — Export Hasil

Buat fitur export di panel admin:

### Export PDF
- Gunakan `barryvdh/laravel-dompdf`
- Install: `composer require barryvdh/laravel-dompdf`
- Isi: Ranking akhir, Informasi event, Data atlet

### Export Excel
- Gunakan `maatwebsite/excel`
- Install: `composer require maatwebsite/excel`
- Isi: Ranking akhir, data skor lengkap per atlet

---

## LANGKAH 13 — Routes

Definisikan semua routes di `routes/web.php`:

```php
// Public / Auth
Route::get('/login', ...)
Route::post('/login', ...)
Route::post('/logout', ...)

// Admin (middleware: auth, role:admin)
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/events', ...)
    Route::get('/divisions', ...)
    Route::get('/categories', ...)
    Route::get('/athletes', ...)
    Route::get('/targets', ...)
    Route::get('/export/pdf/{event}', ...)
    Route::get('/export/excel/{event}', ...)
});

// Scorer (middleware: auth, role:scorer,admin)
Route::get('/score/target/{target_number}', ...)->middleware('auth');

// Viewer / Public
Route::get('/ranking', ...)
Route::get('/live', ...)
```

---

## LANGKAH 14 — PWA Setup

- Buat `public/manifest.json` dengan nama "MiniSEO", icon default, display standalone
- Buat `public/sw.js` service worker sederhana (cache shell app)
- Tambahkan link manifest di layout blade

---

## LANGKAH 15 — Jalankan & Verifikasi

Setelah semua selesai, jalankan:

php artisan migrate --seed
php artisan serve --host=0.0.0.0 --port=8000

Pastikan tidak ada error. Tampilkan summary semua file yang dibuat beserta fungsinya.

---

## CATATAN PENTING

- Semua UI harus mobile-friendly
- Tidak ada fitur registrasi publik — user hanya bisa dibuat oleh admin
- Tidak perlu internet sama sekali (semua aset lokal atau CDN Tailwind via tag di blade)
- Scoring harus sangat responsif di smartphone
- Prioritaskan kesederhanaan dan kemudahan penggunaan
- Jika ada pilihan antara solusi sederhana vs kompleks, pilih yang sederhana