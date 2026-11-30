# Garuda-Hub (Laravel)

Hasil refactoring prototipe PHP Native `garuda-hub-legacy` (folder `src/`) ke **Laravel** dengan arsitektur **MVC** dan **Eloquent ORM**. Kode lama dibiarkan di `src/` sebagai pembanding.

## Cara menjalankan

Syarat: PHP 8.3+, Composer, MySQL.

```bash
cd garuda-hub-laravel
composer install
cp .env.example .env
php artisan key:generate
# buat database kosong: garuda_hub_laravel, lalu sesuaikan DB_* di .env bila perlu
php artisan migrate:fresh --seed
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun demo

Semua data fiktif. Password sama dengan yang tertulis di README repo asli (bagian kredensial demo).

| Peran | Email |
|---|---|
| Admin | admin@example.com |
| Klien | budi@example.com |
| Developer | dewi@example.com |

## Skema database

```
users 1 ──< projects 1 ──< bids >── 1 users
(klien)                          (developer)
projects.winner_bid_id ──> bids.id   (maksimal satu pemenang)
```

Perbaikan terhadap skema lama:
- `is_winner` pada `bids` diganti `projects.winner_bid_id` (foreign key + unique), sehingga database sendiri menjamin satu pemenang per proyek.
- Semua tabel memiliki `created_at` dan `updated_at`.
- Harga dan budget `unsigned`, aturan `CHECK` dipertahankan.
- Nama kolom mengikuti konvensi Laravel.

## Pemetaan MVC

| Kode lama (`src/index.php`) | Laravel |
|---|---|
| Peta `ROUTES` | `routes/web.php` |
| `page_*()` | `app/Http/Controllers/*` |
| Query `mysqli` | `app/Models/*` (Eloquent) |
| HTML di dalam `echo` | `resources/views/*` (Blade) |
| Cek peran manual | `app/Policies/ProjectPolicy.php` |
| Token CSRF manual | `@csrf` |
| `bid_create`, `bid_pick` | `BidController` (transaksi + `lockForUpdate`) |

## Fitur

Daftar, masuk, dan keluar; daftar, cari, dan detail proyek; klien memasang, mengubah, dan menghapus proyek; developer mengajukan penawaran; klien memilih pemenang; dasbor per peran; panel admin untuk mengelola user dan proyek.

## Riwayat commit

Pengerjaan dilakukan bertahap dengan Git di branch `raditya-garuda`; lihat `git log`.

## Keamanan

- Password di-hash dengan bcrypt (cost 12); kebijakan password minimal 8 karakter dengan huruf dan angka.
- Session disimpan di database, dienkripsi, cookie `HttpOnly` dan `SameSite=Lax`, ID sesi diregenerasi saat login dan dihancurkan saat logout.
- Semua form POST dilindungi token CSRF (`@csrf`).
- Output di-encode otomatis oleh Blade (`{{ }}`), mencegah Stored XSS pada judul dan deskripsi proyek.
- Query memakai Eloquent (prepared statement), mencegah SQL Injection.
- Header keamanan (CSP, X-Frame-Options, X-Content-Type-Options, dan lainnya) dipasang lewat middleware `SecurityHeaders`.
- Hasil pemindaian OWASP ZAP: tidak ada temuan High/Critical.