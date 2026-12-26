# Panduan Skema Server Terdistribusi (5 Anggota, 1 Database Bersama)

Panduan langkah demi langkah untuk kelompok 5 orang: tiap orang punya server sendiri, satu orang menjadi wakil yang meng-host database, dan semua personal website memakai database yang sama melalui satu fitur bersama.

## 1. Gambaran Arsitektur

```mermaid
flowchart TB
    L[Laptop]
    S1[Server]
    S2[Server]
    S3[Server]
    DB[(DB)]
    L <--> S1
    L <--> S2
    L <--> S3
    S1 <--> S2
    S2 <--> S3
    S2 <--> DB
```

| Anggota | Tugas |
|---|---|
| A (wakil DB) | Server + website sendiri + host PostgreSQL |
| B, C, D, E | Server + website sendiri, terhubung ke DB di server A |

## 2. Persiapan Awal

Setiap anggota menyiapkan satu server sendiri dan mencatat IP publiknya sebelum langkah lain dimulai.

1. Siapkan satu server (VPS atau VM) dengan Ubuntu/Debian terbaru dan akses SSH, silahkan ikuti tutorial berikut https://www.youtube.com/watch?v=g2Il8cxNv18 unruk gcp. Atau gunakan server local XAMPP/WAMPSERVER
2. Perbarui paket sistem di server.
3. Pasang web server (Nginx atau sejenisnya) dan Git.
4. Pasang runtime sesuai teknologi website yang Anda pilih (Node.js, Python, PHP, dan seterusnya).
5. Aktifkan firewall (UFW) dan izinkan hanya akses SSH serta HTTP/HTTPS.

## 3. Setup Database di Server A

### 3.1 Pasang PostgreSQL

1. Pasang paket PostgreSQL/MySql dari repositori sistem.
2. Pastikan layanan PostgreSQL/MySql aktif dan otomatis berjalan saat server menyala.

### 3.2 Buat database, user, dan tabel

1. Masuk ke konsol PostgreSQL/MySql sebagai user administrator (postgres).
2. Buat user database khusus aplikasi dengan password yang kuat.
3. Buat database baru dan jadikan user tadi sebagai pemiliknya.
4. Beri user aplikasi hak membaca dan menulis pada tabel

### 3.3 Izinkan koneksi dari server anggota lain

1. Cari lokasi file konfigurasi utama PostgreSQL (`postgresql.conf`).
2. Ubah pengaturan alamat yang didengarkan agar menerima koneksi dari luar server.
3. Di firewall server A, buka port 5432 hanya untuk IP keempat anggota lain.

## 4. Buat Koneksi dari Server B, C, D, E

1. Pasang klien PostgreSQL di server anggota.
2. Hubungkan ke database di server A memakai IP server.

## 5. Buat Personal Website

Teknologi website bebas: Next.js, Laravel, Flask, HTML + PHP, atau yang lain. Yang wajib sama di semua website adalah fitur bersama dan cara terhubung ke database.

| Syarat | Keterangan |
|---|---|
| Halaman personal | Profil, pengalaman, riwayat, dan kontak sesuai selera masing-masing |
| Fitur bersama | Fitur yang sama yang ada di setiap website (contohnya seperti fitur komen) |
| Database | Semua website membaca dan menulis ke tabel yang sama di server A |
| Penanda asal | Tiap website punya `site_id` unik yang disimpan bersama setiap data |

## 6. Deploy ke Server Masing-masing

1. Gunakan git untuk menyalin repository ke server.
2. Tambahkan kredensial jika dibutuhkan.
3. Install package dan build website (jika diperlukan).
4. Jalankan website sebagai layanan yang tetap hidup walau terminal ditutup (PM2, systemd, atau sejenisnya).
5. Konfigurasi Nginx untuk website.
6. Buka IP server / domain di browser untuk memastikan website tampil.

## 7. Pengujian Integrasi

1. Buka website Anggota B, kirim data, lalu cek apakah tampil.
2. Buka website Anggota C, data dari B harus muncul di sana.
3. Di server A, lihat isi tabel dan pastikan kolom `site_id` berisi asal website yang berbeda-beda.
4. Uji ketahanan: matikan website di satu server, lalu pastikan website lain tetap berjalan. Ini menunjukkan sistem benar-benar terdistribusi.
