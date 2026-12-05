
# Sistem Informasi Inventaris Barang Laboratorium Komputer

Aplikasi berbasis web untuk membantu pengelolaan inventaris barang pada laboratorium komputer.

## 1. Deskripsi Proyek

Sistem ini dikembangkan untuk membantu proses pencatatan dan pengelolaan barang inventaris laboratorium komputer secara terstruktur.

Aplikasi dibangun menggunakan framework Laravel dan database MySQL-compatible pada lingkungan XAMPP.

## 2. Fitur Aplikasi

1. **Data Barang** – Mengelola data inventaris barang.
2. **Lokasi Barang** – Mengelola lokasi penyimpanan barang.
3. **Kondisi Barang** – Mengelola kondisi barang.
4. **Mutasi Barang** – Mencatat perpindahan lokasi barang.
5. **Peminjaman Barang** – Mencatat peminjaman dan pengembalian.
6. **Laporan Inventaris** – Menampilkan rekapitulasi data inventaris.

Aplikasi memiliki dua jenis pengguna:
- Admin
- Laboran

## 3. Teknologi yang Digunakan

- PHP 8.2
- Laravel 12
- XAMPP
- MariaDB/MySQL-compatible database
- HTML
- CSS
- Bootstrap 5.3
- JavaScript

## 4. Persyaratan Instalasi

Pastikan komputer sudah memiliki:
- XAMPP
- PHP 8.2 atau versi yang kompatibel
- Composer
- Git
- Web browser

## 5. Instalasi Proyek

### A. Clone Repository

```bash
git clone https://github.com/adityatangmar/sistem-inventaris-lab.git
```

Masuk ke folder proyek:

```bash
cd sistem-inventaris-lab
```

### B. Instalasi Dependency

```bash
composer install
```

### C. Membuat File Environment

Salin file contoh:

```powershell
Copy-Item .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### D. Konfigurasi Database

Buka file `.env`, kemudian sesuaikan konfigurasi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_lab
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password berdasarkan konfigurasi database XAMPP.

### E. Membuat Database

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin.
3. Buat database dengan nama `inventaris_lab`.

### F. Menyiapkan Database

**Pilihan 1 – Menggunakan file SQL**

Import file:

`database/exports/inventaris_lab.sql`

melalui phpMyAdmin. File tersebut berisi struktur tabel dan data yang diekspor dari database proyek.

**Pilihan 2 – Menggunakan Migration dan Seeder**

Apabila tidak menggunakan file SQL, jalankan:

```bash
php artisan migrate --seed
```

Gunakan salah satu cara untuk menyiapkan database awal, bukan mengimpor SQL lalu menjalankan ulang migration yang sama secara tidak perlu.

### G. Menjalankan Aplikasi

```bash
php artisan optimize:clear
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

## 6. Akun Pengujian

Akun berikut dibuat melalui Seeder untuk pengembangan lokal:

| Role | Email | Password |
|---|---|---|
| Admin | admin@inventaris.test | Admin123! |
| Laboran | laboran@inventaris.test | Laboran123! |

Ganti password contoh sebelum penggunaan di lingkungan publik.

## 7. Struktur Database

Database `inventaris_lab` terdiri dari tabel utama:

- users
- lokasis
- kondisi_barangs
- barangs
- mutasis
- peminjamans

Laporan inventaris dihasilkan melalui pengolahan data dari tabel-tabel tersebut dan tidak menggunakan tabel laporan terpisah.

## 8. Hak Akses Pengguna

| Fitur | Admin | Laboran |
|---|---|---|
| Data Barang | Kelola | Kelola |
| Lokasi Barang | Kelola | Lihat |
| Kondisi Barang | Kelola | Lihat |
| Mutasi Barang | Kelola | Kelola |
| Peminjaman Barang | Kelola | Kelola |
| Laporan Inventaris | Akses | Akses |

## 9. Repository

GitHub:

https://github.com/adityatangmar/sistem-inventaris-lab

## 10. Catatan

Proyek ini dikembangkan sebagai proyek akhir mata kuliah Pemrograman Web 2 pada Program Studi Teknik Informatika.
