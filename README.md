# KasPop

Pencatat keuangan pribadi bergaya pop. Catat uang masuk dan keluar, atur budget bulanan, lalu lihat rekapnya.

KasPop dibuat untuk satu pengguna dan berjalan di komputer sendiri. Aplikasi ini hanya mencatat: tidak menyimpan atau mentransfer uang sungguhan, dan tidak terhubung ke bank atau e-wallet.

![Dashboard KasPop](docs/screenshots/dashboard.webp)

## Fitur

- **Transaksi:** tambah, edit, hapus, cari, dan filter per bulan.
- **Dashboard:** selisih bulan ini, arus kas mingguan, kategori teratas, dan riwayat transaksi.
- **Budget bulanan:** pemakaian budget dengan status Aman, Waspada, atau Terlampaui.
- **Rekap bulanan:** rasio tabungan, rata-rata pengeluaran per hari, rincian per kategori, dan perbandingan dengan bulan lalu.
- **Export CSV:** semua transaksi di bulan yang dipilih.
- **Kategori:** nama dan ikon bisa diatur sendiri. Kategori yang sudah dipakai diarsipkan supaya riwayat tetap utuh.
- **Tampilan:** responsif untuk desktop dan mobile, dengan animasi yang bisa dimatikan.

## Tampilan

Semua data di gambar adalah data contoh.

### Catat transaksi

![Form catat transaksi](docs/screenshots/input-transaksi.webp)

### Rekap bulanan

![Halaman rekap bulanan](docs/screenshots/rekap.webp)

### Pengaturan

![Halaman pengaturan kategori dan animasi](docs/screenshots/pengaturan.webp)

### Mobile

| Dashboard | Catat transaksi | Rekap |
|---|---|---|
| ![Dashboard di mobile](docs/screenshots/dashboard-mobile.webp) | ![Form catat transaksi di mobile](docs/screenshots/input-transaksi-mobile.webp) | ![Rekap di mobile](docs/screenshots/rekap-mobile.webp) |

## Teknologi

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Blade, CSS, dan JavaScript tanpa framework, dibangun dengan Vite 7
- **Database:** MySQL atau MariaDB
- **Test:** PHPUnit

## Instalasi

Butuh PHP 8.2+, Composer, Node.js 20.19+ atau 22.12+, dan MySQL/MariaDB. Kalau memakai XAMPP, cukup nyalakan MySQL. Apache tidak diperlukan.

1. Clone repo:

   ```bash
   git clone https://github.com/amrullah-dev/kaspop.git
   cd kaspop
   ```

2. Buat database lewat phpMyAdmin atau terminal MySQL. `kaspop_test` hanya dipakai untuk test.

   ```sql
   CREATE DATABASE kaspop CHARACTER SET utf8mb4;
   CREATE DATABASE kaspop_test CHARACTER SET utf8mb4;
   ```

3. Kalau username atau password MySQL Anda bukan `root` tanpa password, salin `.env.example` menjadi `.env` dan sesuaikan `DB_USERNAME` dan `DB_PASSWORD`.

4. Pasang dependensi, buat tabel, dan isi kategori bawaan:

   ```bash
   composer setup
   php artisan db:seed
   ```

## Menjalankan

```bash
php artisan serve
```

Buka http://127.0.0.1:8000.

Saat mengubah CSS atau JavaScript, pakai `composer dev` supaya perubahan langsung terlihat. Setelah selesai, jalankan `npm run build`.

## Test

```bash
composer test
```

Test mengosongkan database `kaspop_test` setiap kali dijalankan. Database `kaspop` tidak tersentuh.

## Struktur kode

| Folder | Isi |
|---|---|
| `app/Services` | Perhitungan rekap, riwayat, dan CSV |
| `app/Http` | Controller dan validasi |
| `resources/views` | Blade, tanpa CSS atau JavaScript di dalamnya |
| `resources/css` | CSS per komponen dan halaman |
| `resources/js` | JavaScript, termasuk animasi |
| `tests` | Unit test dan feature test |

Aturan perhitungan dan skema database ada di [docs/spec.md](docs/spec.md).

## Keamanan

KasPop **tidak punya login**. Siapa pun yang bisa membuka alamatnya bisa melihat dan mengubah semua data. Jalankan hanya di komputer sendiri, dan jangan pasang di alamat publik tanpa pengaman seperti VPN atau proxy berpassword.
