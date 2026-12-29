# Load Balancer Kelompok 05

VM ketua menjadi reverse proxy Nginx (port 80) untuk 5 website anggota.
Setiap kali `http://IP_KETUA/personal/` dibuka atau di-refresh dari address bar,
Nginx memilih salah satu VM anggota (acak, peluang 20% masing-masing) lalu
mengalihkan ke `/personal/`. Cookie `lb_node` membuat request CSS/JS/gambar/form
dari halaman yang sama tetap menuju VM tersebut, sehingga tampilan tidak tercampur.

## Topologi

| Node | Server | Port backend | URL melalui LB |
|---|---|---|---|
| m0 | VM ketua (Apache + PostgreSQL) | 8080 | `/personal/` |
| m1 | VM anggota 1 | 80 | `/personal/` |
| m2 | VM anggota 2 | 80 | `/personal/` |
| m3 | VM anggota 3 | 80 | `/personal/` |
| m4 | VM anggota 4 | 80 | `/personal/` |

## 1. Di VM ketua

Pindahkan Apache ke port 8080 (agar port 80 dipakai Nginx):

```bash
sudo sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf
sudo sed -i 's/:80>/:8080>/' /etc/apache2/sites-available/000-default.conf
sudo systemctl restart apache2
curl -I http://127.0.0.1:8080/personal/   # pastikan 200
```

Pasang Nginx dan konfigurasi LB:

```bash
sudo apt update && sudo apt install -y nginx
sudo cp /var/www/html/personal/deploy/load-balancer/nginx-lb.conf /etc/nginx/sites-available/personal-lb
sudo ln -sf /etc/nginx/sites-available/personal-lb /etc/nginx/sites-enabled/personal-lb
sudo rm -f /etc/nginx/sites-enabled/default
# sesuaikan IP m1..m4 di file tersebut terlebih dahulu
sudo nginx -t
sudo systemctl reload nginx
```

Pastikan firewall GCP mengizinkan `tcp:80` dari internet, dan VM anggota
mengizinkan akses `tcp:80` dari IP VM ketua.

## 2. Di tiap VM anggota

```bash
cd /var/www/html
# pastikan folder personal dan app sudah ada
# config/db.php -> host IP database VM ketua
# identity.php -> MEMBER_ROUTE sesuai anggota
sudo systemctl status apache2
curl -I http://localhost/personal/   # 200
```

## 3. Uji

```bash
# dari laptop
curl -s -o /dev/null -w "%{http_code} %{redirect_url}\n" http://IP_KETUA/
for i in 1 2 3 4 5; do curl -sI http://IP_KETUA/personal/ | grep -i '^set-cookie'; done
```

Di browser: buka `http://IP_KETUA/` beberapa kali / refresh — halaman profil
berganti antar anggota. Di tab Network, pastikan CSS/JS/gambar dari satu halaman
semuanya dilayani node cookie yang sama (header `Set-Cookie: lb_node=mX`).

## Algoritma

`split_clients` memakai MurmurHash dari `$request_id` sehingga setiap request
mendapat node acak dengan probabilitas sama (20% per anggota). Untuk memilih
ulang node hanya pada navigasi/refresh halaman profil, `Sec-Fetch-Site` dan
cookie `lb_node` dipakai; sub-request (CSS, JS, gambar, POST form) mengikuti
cookie tersebut.

## Domain + SSL (frankcloud.web.id)

1. Arahkan DNS A record `frankcloud.web.id` ke IP publik VM ketua (`34.101.103.138`), lalu cek `dig +short frankcloud.web.id`.
2. Buka firewall GCP `tcp:443` dari `0.0.0.0/0` (port 80 sudah).
3. Pastikan config HTTP sementara (`nginx-lb.conf`) sudah punya blok `location ^~ /.well-known/acme-challenge/` dan folder webroot:
   ```bash
   sudo mkdir -p /var/www/certbot
   sudo cp /var/www/html/personal/deploy/load-balancer/nginx-lb.conf /etc/nginx/sites-available/personal-lb
   sudo nginx -t && sudo systemctl reload nginx
   ```
4. Terbitkan sertifikat:
   ```bash
   sudo apt update && sudo apt install -y certbot
   sudo certbot certonly --webroot -w /var/www/certbot \
     -d frankcloud.web.id --email faizulafwork@gmail.com \
     --agree-tos --no-eff-email --deploy-hook "systemctl reload nginx"
   ```
5. Ganti dengan config HTTPS:
   ```bash
   sudo cp /var/www/html/personal/deploy/load-balancer/nginx-lb-ssl.conf /etc/nginx/sites-available/personal-lb
   sudo nginx -t && sudo systemctl reload nginx
   ```
6. Uji:
   ```bash
   curl -I http://frankcloud.web.id/          # 301 -> https://
   curl -I https://frankcloud.web.id/         # 302 -> /personal/
   curl -I https://frankcloud.web.id/personal/ # 200 dari salah satu backend
   sudo certbot renew --dry-run               # pastikan auto-renew berjalan
   ```

## Catatan

Sesi PHP (`$_SESSION`) kini disimpan di tabel PostgreSQL bersama `php_sessions` melalui `app/lib/session.php`, sehingga token CSRF, daftar upvote, dan Mode Pemilik tetap stabil saat request berpindah VM. Jalankan ulang `app/sql/schema.sql` sebagai admin database agar tabel tersebut dibuat.
