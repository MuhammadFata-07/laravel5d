# Ruang Kelas

Aplikasi e-learning ala Google Classroom berbasis Laravel.

**Nama:** Muhammad Fata Al Madani
**NPM:** 2410010543
**Kelas:** 5C TI REG BJB

## Fitur
- Tiga peran: admin, pengajar, siswa
- Kategori, kursus, modul, dan kelas dengan kode gabung
- Tugas, penilaian, poin, dan kuis adaptif dengan remedial
- Badge, sertifikat, pengumuman, dan diskusi
- Analitik, rekap nilai CSV, dan laporan PDF

## Instalasi
1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu atur database
3. `php artisan key:generate`
4. `php artisan migrate:fresh --seed` (menghapus isi database)
5. `php artisan serve`

## Akun Demo (kata sandi: `password`)
| Peran | Email |
|---|---|
| Admin | admin@ruangkelas.test |
| Pengajar | aristoteles@ruangkelas.test |
| Siswa | alexander@ruangkelas.test |

## Tes
Aktifkan ekstensi `pdo_sqlite`, lalu jalankan `php artisan test`.

## ERD
Lihat [docs/database/erd.md](docs/database/erd.md).