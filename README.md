# Portfolio Project (Frontend Personal Page)

## Overview
Folder `personal/` berisi **frontend personal page** Faizul Afiat dan **frontend aplikasi Q&A** miliknya. Backend Q&A bersama berada di folder `app/` (repo kelompok) dan seluruh data disimpan di database PostgreSQL bersama (`kelompok05_db`).

Pembagian tanggung jawab:

- `personal/` (folder ini): personal page, UI Q&A, aset, `identity.php`, dan `config/db.php`. Tidak di-share ke repo kelompok.
- `personal/app/`: backend Q&A bersama (service, library, skema, test). Diperbarui lewat `git pull`.

## Prerequisites
- XAMPP (Apache, PHP 8.2+, ekstensi `pdo_pgsql` dan `pgsql` aktif)
- PostgreSQL (lokal atau server terpusat)
- Git

## Struktur file

```
personal/
├── index.php                 personal page
├── portfolio_data.php        data profil, proyek, skill, pengalaman
├── contact.php               handler form kontak (JSON)
├── qna.php                   frontend daftar Q&A
├── qna-tanya.php             frontend form tanya
├── qna-jawab.php             frontend detail, jawab, moderasi
├── identity.php              identitas + route anggota (lokal)
├── assets/portfolio.css|js   aset personal page
├── assets/qna.css            aset frontend Q&A
├── config/db.php             kredensial database (lokal)
└── app/                      backend Q&A bersama (repo kelompok)
```

## Setup

1. Clone repo backend ke `personal/app`:
   ```
   cd C:\xampp\htdocs\personal
   git clone https://github.com/FaizulAfiat/KomputasiAwanTerdistribusiKelompok5.git app
   ```
2. Pastikan database `kelompok05_db` sudah ada dan skema `app/sql/schema.sql` sudah diimpor.
3. Isi `config/db.php` dengan kredensial database (lokal atau IP server ketua):
   ```php
   <?php
   return [
     'host' => '127.0.0.1',
     'port' => '5432',
     'name' => 'kelompok05_db',
     'user' => 'app_local',
     'pass' => 'password_lokal',
   ];
   ```
4. Isi `identity.php` dengan route dan identitas anggota.
5. Aktifkan Apache di XAMPP dan pastikan PostgreSQL berjalan.

## Running

- Personal page: `http://localhost/personal/`
- Frontend Q&A: `http://localhost/personal/qna.php`
- `http://localhost/personal/app/` akan redirect ke `qna.php` (jika ada).

## Important Notes
- CSRF protection is implemented (`csrf_token` pada form Q&A dan form kontak).
- Semua query memakai PDO prepared statement dan output di-escape dengan `htmlspecialchars()`.
- `config/db.php` dan `identity.php` tidak boleh di-commit.
- Form kontak menyimpan ke tabel `contact_messages` bila tersedia dan mencoba mengirim email lewat `mail()`.
