# Spec KasPop v1

Stack: Laravel 12 (PHP 8.2), Blade, CSS dan JavaScript biasa lewat Vite, MySQL/MariaDB bawaan XAMPP.

KasPop adalah pencatat keuangan pribadi untuk satu pengguna, tanpa login. Aplikasi ini tidak menyimpan, menerima, atau mentransfer uang sungguhan, dan tidak terhubung ke bank atau e-wallet.

## Ruang lingkup

**Masuk v1**
- Tambah, edit, hapus, cari, dan filter transaksi.
- Dashboard dan Rekap Bulanan.
- Pengaturan budget bulanan dan kategori.
- Export rekap ke CSV.

**Tidak dibuat**
- Login, logout, dan akun pengguna.

**Ditunda**
- Kantong (beberapa dompet) dan transfer antar kantong.
- Budget per kategori.
- Transaksi berulang.
- Export PDF.

## Akses

Tanpa login, siapa pun yang bisa membuka alamat aplikasi bisa melihat dan mengubah semua data. Karena itu:
- Aplikasi dijalankan dengan `php artisan serve`, yang hanya mendengarkan di `127.0.0.1`, jadi hanya bisa dibuka dari komputer ini.
- `.htaccess` di root proyek menolak semua akses lewat Apache, karena folder ini berada di dalam `htdocs`.
- Aplikasi tidak boleh dipasang di alamat publik tanpa pengaman di depannya, misalnya VPN pribadi atau proxy berpassword.

## Aturan bisnis

### Transaksi
- Jenis: `income` (Uang Masuk) atau `expense` (Uang Keluar).
- Field: jenis, nama (wajib, maks. 80 karakter), nominal, kategori, tanggal, catatan (opsional, maks. 200 karakter).
- Nominal adalah bilangan bulat rupiah, antara 1 dan 999.999.999.999. Tandanya ditentukan oleh jenis, bukan disimpan sebagai angka negatif.
- Tanggal disimpan tanpa jam. "Hari ini" mengikuti zona waktu Asia/Jakarta. Tanggal masa depan ditolak.
- Riwayat diurutkan dari tanggal terbaru. Filter "Terbesar" mengurutkan berdasarkan nominal.
- Pencarian mencocokkan nama transaksi dan kategori di bulan yang dipilih.
- Hapus bersifat permanen dan harus dikonfirmasi.

### Kategori
Form hanya menampilkan kategori yang sesuai dengan jenis transaksi. Kategori bawaan diisi lewat seed:

| Uang Masuk | Uang Keluar |
|---|---|
| Gaji | Makan & Kopi |
| Freelance | Transport |
| Lainnya | Belanja |
| | Hiburan |
| | Tagihan |
| | Lainnya |

- Kategori yang sudah dipakai diarsipkan, bukan dihapus, supaya riwayat tetap utuh. Arsip bisa dipulihkan.
- Kategori arsip tidak muncul untuk transaksi baru, tetapi transaksi lama yang memakainya tetap bisa diedit.
- Setiap jenis harus punya minimal satu kategori aktif.
- Nama kategori unik per jenis, termasuk yang diarsipkan.
- Jenis kategori tidak bisa diubah setelah dibuat.

### Perhitungan bulanan

| Angka | Rumus |
|---|---|
| Selisih Bulan Ini | uang masuk - uang keluar |
| Rasio Tabungan | selisih / uang masuk |
| Rata-rata Pengeluaran/Hari | uang keluar / jumlah hari |
| Persentase kategori | pengeluaran kategori / total uang keluar |
| Perubahan vs bulan lalu | (bulan ini - bulan lalu) / bulan lalu |

- Label "Total Saldo Bulan Ini" dan "Saldo Bersih" diganti menjadi **Selisih Bulan Ini**.
- Jumlah hari: untuk bulan berjalan, hari yang sudah lewat termasuk hari ini; untuk bulan lampau, jumlah hari sebenarnya di bulan itu.
- Jika pembaginya nol, tampilkan `-`. Badge perubahan juga disembunyikan jika nilai bulan lalu nol atau negatif.
- Status Rasio Tabungan: SEHAT (>= 20%), WASPADA (0% sampai < 20%), DEFISIT (< 0%).
- Bulan berjalan dibandingkan dengan bulan lalu yang utuh, jadi Rekap memberi keterangan bahwa bulannya belum selesai.

### Grafik mingguan
- Minggu 1: tanggal 1-7. Minggu 2: 8-14. Minggu 3: 15-21. Minggu 4: 22 sampai akhir bulan.
- Nilai nol tidak menampilkan batang. Skala sumbu Y mengikuti nilai terbesar.

### Budget
- Satu budget total per bulan. Bulan tanpa budget sendiri memakai budget terakhir sebelumnya.
- Jika belum pernah diatur, tampilkan ajakan mengatur budget.
- Budget diatur lewat modal di kartu budget pada Dashboard.

| Terpakai | Status | Maskot |
|---|---|---|
| < 80% | Aman | senang |
| 80-100% | Waspada | cemas |
| > 100% | Terlampaui | panik lihat struk |

Status terlampaui memakai warna `error` (`#BA1A1A`), dan bar berhenti di 100%.

## Skema database

MySQL/MariaDB, database `kaspop`. Test memakai database terpisah, `kaspop_test`.

| Tabel | Kolom |
|---|---|
| `categories` | `id`, `type`, `name` (40), `icon` (40), `archived_at`, timestamps |
| `transactions` | `id`, `category_id`, `type`, `title` (80), `amount`, `date`, `note` (200), timestamps |
| `budgets` | `id`, `month`, `amount`, timestamps |

- `categories` unik pada (`type`, `name`), dan `budgets` unik pada `month`.
- Foreign key gabungan (`category_id`, `type`) di `transactions` membuat database menolak kategori yang jenisnya berbeda dari transaksinya. Kategori yang sudah dipakai juga tidak bisa dihapus atau diubah jenisnya.
- `CHECK` menjaga nominal 1 sampai 999.999.999.999, `type` hanya `income` atau `expense`, dan `budgets.month` selalu tanggal 1.
- Semua angka rekap dihitung dari transaksi, tidak disimpan, supaya tidak pernah selisih.

## Struktur kode

- Perhitungan berada di `app/Services`, bukan di controller, Blade, atau JavaScript.
- CSS di `resources/css` dan JavaScript di `resources/js`, terpisah dari Blade.
- Blade tidak berisi `<style>`, `style=""`, isi `<script>`, atau `onclick`. Data untuk JavaScript dikirim lewat atribut `data-*`.

## Halaman

| Route | Isi |
|---|---|
| `/` | Dashboard |
| `/transactions` | Semua transaksi (perlu desain) |
| `/recap` | Rekap Bulanan |
| `/settings` | Kategori |

- Input Transaksi adalah modal, dipakai untuk tambah dan edit.
- Bulan yang dipilih disimpan di URL (`?month=2026-12`), sehingga sama antara Dashboard dan Rekap.
- Header mendapat navigasi Dashboard, Transaksi, Rekap, dan Pengaturan.
- Animasi aktif secara bawaan dan bisa dimatikan di Pengaturan. Pilihannya disimpan di browser, tidak mengikuti `prefers-reduced-motion`.
- Satu halaman responsif untuk desktop dan mobile.
- Card "Kantong & Kategori Teratas" menjadi "Kategori Teratas" selama kantong ditunda.
- Tombol "Download Rekap (PDF / CSV)" menjadi "Download CSV" di v1. Isinya semua transaksi di bulan yang dipilih, dengan pemisah koma.
