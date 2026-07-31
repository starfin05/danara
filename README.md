# DANARA
### Sistem Informasi Pengelolaan Pinjaman Berbasis Laravel

## Deskripsi

DANARA merupakan aplikasi berbasis web yang digunakan untuk membantu proses pengelolaan pinjaman mulai dari pengajuan pinjaman, proses verifikasi, penugasan collector, pembayaran angsuran hingga pelaporan.

Aplikasi ini dikembangkan menggunakan Laravel Framework sebagai Proyek Akhir Semester (UAS) mata kuliah Pemrograman Web II.

---

# Fitur Utama

- Login Multi Role
- Dashboard Admin
- Dashboard Collector
- Dashboard Nasabah
- Pengajuan Pinjaman
- Approval / Reject Pinjaman
- Penugasan Collector
- Jadwal Penagihan
- Upload Bukti Pembayaran
- Verifikasi Pembayaran
- Riwayat Pembayaran
- Laporan Data Pinjaman
- Laporan Pembayaran

---

# Hak Akses

## Admin

Admin memiliki hak akses penuh terhadap sistem.

Fitur:

- Dashboard
- Kelola Nasabah
- Kelola Collector
- Approve / Reject Pengajuan Pinjaman
- Menentukan Collector
- Verifikasi Pembayaran
- Melihat Laporan
- Mengelola Profil

---

## Collector

Collector bertugas melakukan proses penagihan kepada nasabah.

Fitur:

- Dashboard Collector
- Jadwal Penagihan
- Detail Pinjaman
- Upload Bukti Pembayaran
- Riwayat Penagihan
- Profil

---

## Nasabah

Nasabah merupakan pengguna yang mengajukan pinjaman.

Fitur:

- Dashboard
- Pengajuan Pinjaman
- Melihat Status Pengajuan
- Melihat Jadwal Angsuran
- Riwayat Pembayaran
- Profil

---

# Teknologi

- Laravel
- PHP
- SQLite
- Blade Template
- Bootstrap
- Tailwind CSS
- Font Awesome

---

# Instalasi

Clone repository

```bash
git clone https://github.com/starfin05/danara.git
```

Masuk ke folder project

```bash
cd danara
```

Install dependency

```bash
composer install
```

Install dependency frontend

```bash
npm install
```

Copy file environment

```bash
cp .env.example .env
```

Generate key

```bash
php artisan key:generate
```

Migrasi database

```bash
php artisan migrate
```

Seeder database

```bash
php artisan db:seed
```

Jalankan server

```bash
php artisan serve
```

---

# Akun Demo

## Admin

Email

```
admin@gmail.com
```

Password

```
password
```

---

## Collector

Email

```
collector@gmail.com
```

Password

```
password
```

---

## Nasabah

Email

```
nasabah@gmail.com
```

Password

```
password
```

---

# Struktur Role

| Role | Hak Akses |
|------|------------|
| Admin | Mengelola seluruh sistem |
| Collector | Melakukan penagihan dan upload pembayaran |
| Nasabah | Mengajukan pinjaman dan melihat status |

---

# Kontributor

| Nama | Peran |
|------|-------|
| Starfin Juang Zalukhu | Admin Module |
| Greggorius Daeli | Collector Module |
| Bung Odoran Daeli | Nasabah Module |

---

# Repository

https://github.com/starfin05/danara

---

# Mata Kuliah

Pemrograman Web II

Universitas Utpadaka Swastika

Tahun Akademik 2026