# KasPop

Pencatat keuangan pribadi untuk satu pengguna. Aturan lengkapnya ada di [docs/spec.md](docs/spec.md).

## Setup

Butuh PHP 8.2+, Composer, Node.js, dan MySQL/MariaDB yang sedang berjalan.

1. Buat database `kaspop` dan `kaspop_test`.
2. Jalankan `composer setup`, lalu `php artisan db:seed`.

## Menjalankan

- `composer dev`, lalu buka http://127.0.0.1:8000
- `composer test` untuk test, yang memakai database `kaspop_test`

Aplikasi ini tidak punya login. Jangan jalankan di alamat yang bisa diakses orang lain.
