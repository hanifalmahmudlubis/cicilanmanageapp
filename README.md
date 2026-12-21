# Cicilan Manager

Web untuk mencatat cicilan, pembayaran, dan **foto bukti bayar**, lalu mengunduh laporan **Excel** dan **PDF** lengkap dengan buktinya.

- Dokumen produk: [docs/PRD.md](docs/PRD.md)
- Spesifikasi teknis (arsitektur, ERD, routes, keamanan): [docs/TECH-SPEC.md](docs/TECH-SPEC.md)

## Fitur

- Daftar/masuk; setiap akun hanya melihat datanya sendiri.
- Tambah cicilan: nama, kreditur, nominal per bulan, tenor, dan jatuh tempo pertama. Total tagihan dihitung otomatis.
- Catat pembayaran beserta foto bukti (JPG/PNG, maks 5 MB).
- Ringkasan: total, sudah dibayar, sisa, jatuh tempo berikutnya, serta kartu angsuran per bulan.
- Unduh laporan Excel (gambar bukti di dalam sel) dan PDF (bukti sebagai lampiran).

## Menjalankan secara lokal

Butuh PHP 8.3+ dengan ekstensi `pdo_sqlite`, `gd`, `zip`, `mbstring`, `xml`, serta Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Buka http://127.0.0.1:8000, lalu daftar akun.

Untuk memakai MySQL, ubah `DB_CONNECTION=mysql` beserta kredensial `DB_*` di `.env`, lalu jalankan `php artisan migrate`.

## Test

```bash
php artisan test
```

## Catatan

- File bukti disimpan di `storage/app/private/proofs` (tidak publik) dan hanya bisa dibuka pemiliknya lewat aplikasi. Backup folder ini bersama database.
- Nominal disimpan sebagai integer rupiah.
