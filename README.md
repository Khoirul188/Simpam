# SIMPAM — Sistem Informasi Pemeliharaan Mesin Pabrik

Aplikasi web untuk mengelola data mesin, jadwal perawatan, laporan kerusakan, dan riwayat perbaikan di pabrik.
Tugas UAS Pemrograman Web (Laravel), Sistem Informasi, Universitas Muria Kudus.

## Fitur

- Dua peran: **admin** (kelola semua data) dan **teknisi** (mengerjakan jadwal dan perbaikan miliknya).
- CRUD lengkap: Kategori Mesin, Mesin, Teknisi, Jadwal Perawatan, Laporan Kerusakan, Riwayat Perbaikan, Pengguna.
- Kode mesin (`M001`, ...) dan NIP teknisi (`TK001`, ...) dibuat otomatis.
- Aturan bisnis otomatis: laporan kerusakan mengubah mesin menjadi *rusak*; perbaikan *berhasil* menyelesaikan laporan dan memulihkan mesin; jadwal *proses* mengubah mesin menjadi *perawatan*.
- Dashboard: ringkasan kondisi mesin, grafik biaya perbaikan, status laporan, jadwal mendatang, tabel mesin.
- Penghapusan dilindungi (RESTRICT): data yang masih dipakai tidak bisa dihapus.
- Tampilan responsif (desktop, tablet, HP).

## Tampilan Aplikasi

### Halaman Login
![Halaman login](docs/screenshots/login.png)

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Kategori Mesin
![Kategori mesin](docs/screenshots/kategori-mesin.png)

### Data Mesin
![Data mesin](docs/screenshots/data-mesin.png)

### Data Teknisi
![Data teknisi](docs/screenshots/data-teknisi.png)

### Jadwal Perawatan
![Jadwal perawatan](docs/screenshots/jadwal-perawatan.png)

### Laporan Kerusakan
![Laporan kerusakan](docs/screenshots/laporan-kerusakan.png)

### Riwayat Perbaikan
![Riwayat perbaikan](docs/screenshots/riwayat-perbaikan.png)

### Pengguna
![Pengguna](docs/screenshots/pengguna.png)

## Teknologi

Laravel 12, PHP 8.2+, MySQL, Blade, Bootstrap 5, Bootstrap Icons.

## Struktur database (7 tabel)

| Tabel | Isi |
|---|---|
| users | Akun login (admin / teknisi) |
| kategoris | Kategori mesin |
| mesins | Data mesin (relasi ke kategoris) |
| teknisis | Profil teknisi (relasi opsional ke users) |
| jadwal_perawatans | Jadwal perawatan (mesin, teknisi, pembuat) |
| laporan_kerusakans | Laporan kerusakan (mesin, pelapor, teknisi) |
| riwayat_perbaikans | Catatan perbaikan (satu per laporan) |

## Cara menjalankan

Kebutuhan: PHP 8.2+, Composer, MySQL (misalnya XAMPP).

1. Ekstrak proyek, buka terminal di folder `simpam`.
2. Pasang dependensi:
   ```
   composer install
   ```
3. Salin pengaturan lingkungan dan buat kunci aplikasi:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Siapkan database, **pilih salah satu**:
   - **Impor berkas SQL:** buka phpMyAdmin, menu *Impor*, pilih `database/db_simpam.sql`.
   - **Lewat migrasi:** buat database kosong `db_simpam` di phpMyAdmin, lalu jalankan
     ```
     php artisan migrate --seed
     ```
5. Jalankan server:
   ```
   php artisan serve
   ```
   Buka http://127.0.0.1:8000

## Akun contoh

| Peran | Email | Password |
|---|---|---|
| Admin | admin@simpam.test | SimpamAdmin123! |
| Teknisi | teknisi@simpam.test | SimpamTeknisi123! |

## Pengujian

```
php artisan test
```

Menjalankan 20 tes otomatis (login, hak akses, kode otomatis, aturan bisnis, penghapusan, pengguna). Tes memakai database sementara, jadi data tidak berubah.