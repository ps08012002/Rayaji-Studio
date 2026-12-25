# Rayaji Studio

Aplikasi web *company profile* dan portal konsultasi proyek untuk **Rayaji Studio** — penyedia solusi IT terpadu bagi mahasiswa, UMKM, dan bisnis lokal, mulai dari pembuatan website, AI bot & otomasi, pendampingan tugas kuliah/proyek TI, hingga instalasi CCTV & jaringan Access Point (AP).

Dibangun menggunakan **Laravel 13**, **Vue 3**, **Tailwind CSS v4**, **Vite 8**, dan **SQLite** (default).

---

## Fungsi & Fitur Program

### 1. Profil Perusahaan & Katalog Interaktif (`GET /`)
- **Navigasi Responsif (`Navbar.vue`)**: *Sticky header* dengan logo adaptif, navigasi ke seksi utama (*Layanan, Portofolio, Testimoni, Alur Kerja*), tombol cepat **Konsultasi Gratis**, tombol ganti tema, serta menu *drawer* mobile yang dapat ditutup dengan tombol `Esc`.
- **Hero Section (`HeroWorkspace.vue`)**: Menampilkan proposisi nilai utama, tombol aksi (*Konsultasi Sekarang* & *Lihat Layanan*), poin keunggulan (*Pengerjaan Tepat Waktu*, *Kode Bersih & Dokumentasi*, *Harga Bersahabat*), serta ilustrasi isometrik yang menyesuaikan mode terang dan gelap.
- **Layanan Utama (`ServicesSection.vue`)**: Menampilkan 4 kategori layanan utama:
  1. **Website & Portofolio** — Company Profile, Landing Page, Portofolio Digital
  2. **AI Bot & Otomasi** — Chatbot WhatsApp/Telegram, Python automation
  3. **Tugas Kuliah & Proyek TI** — C, Python, Java, DSA, Basis Data, Laravel
  4. **CCTV & Jaringan AP** — Instalasi CCTV, Setting Access Point, Kabel LAN
  - Mengklik salah satu kartu layanan akan langsung membuka formulir konsultasi dengan layanan tersebut sudah otomatis terpilih.
- **Portofolio Proyek dengan Filter (`PortfolioSection.vue`)**: Menampilkan daftar proyek unggulan dengan filter kategori (*Semua*, *Web & Bot*, *Tugas/Sistem*, *CCTV & AP*). Setiap proyek dilengkapi tombol **Tanya proyek serupa** yang mengisi draf pesan konsultasi secara otomatis.
- **Testimoni & Alur Kerja (`TestimonialsSection.vue`, `WorkflowSection.vue`)**: Menampilkan ulasan klien/mahasiswa beserta rating bintang serta 4 tahap pengerjaan (*Brief & Diskusi → Scope & Estimasi → Pengerjaan & Update → Serah Terima*).

### 2. Formulir Konsultasi & Integrasi WhatsApp (`ConsultationModal.vue`, `POST /consultations`)
- **Modal Konsultasi Aksesibel**: Menggunakan elemen native `<dialog>` dengan *scroll lock*, validasi klien dan server, dukungan aksesibilitas (`aria-invalid`, `aria-live`), serta pilihan layanan berbentuk *radio chips* (termasuk opsi *Lainnya*).
- **Penyimpanan Briefing ke Database**: Permintaan konsultasi divalidasi dan disimpan ke tabel `consultations` dengan status awal `new`.
- **Proteksi Spam Dasar**: Dilengkapi *honeypot field* (`website_url`) untuk menyaring pengiriman otomatis dari bot.
- **Tautan WhatsApp Dinamis**: Menyediakan tombol salin nomor WhatsApp dan tombol **Chat di WhatsApp / Lanjut di WhatsApp** yang otomatis merangkai isi pesan sesuai layanan, nama, target waktu, dan detail kebutuhan yang diisi pengguna.

### 3. Mode Terang & Gelap Adaptif (`useTheme.js`)
- Mengikuti preferensi tema sistem operasi (`prefers-color-scheme`) secara default.
- Pengguna dapat beralih antara mode terang dan gelap lewat tombol di navbar; pilihan tersimpan di `localStorage` (`color-scheme`) dan sinkron antar tab.
- Menggunakan token warna CSS `light-dark()` serta mengganti logo dan ilustrasi hero secara otomatis sesuai tema aktif.

### 4. Penyajian Logo Privat (`GET /brand/logo/{variant}`)
- Menyajikan berkas logo PNG (`clean_logo`, `full_logo`, `text_logo`, `clean_logo_light`) dari `storage/app/private/logo/` dengan header `Content-Type: image/png` dan cache publik (`max-age=604800`), serta fallback otomatis ke `clean_logo.png` jika `clean_logo_light.png` tidak tersedia.

---

## Teknologi yang Digunakan

- **Backend**: PHP `^8.3`, Laravel Framework `^13.17`
- **Frontend**: Vue `^3.5`, Tailwind CSS `^4.0`, Lucide Icons (`lucide-vue-next`), Vite `^8.0`
- **Tipografi**: Plus Jakarta Sans & JetBrains Mono (via `laravel-vite-plugin/fonts`)
- **Database**: SQLite (default), mendukung MySQL/PostgreSQL melalui konfigurasi `.env`
- **Pengujian**: PHPUnit `^12.5`

---

## Prasyarat

Pastikan perangkat Anda sudah terpasang:
- **PHP** `>= 8.3` (beserta ekstensi PDO/SQLite)
- **Composer**
- **Node.js** & **npm**

---

## Cara Instalasi & Menjalankan Program (Lokal / Development)

### Opsi 1: Setup Cepat (Rekomendasi)
Jalankan skrip setup bawaan Composer dari direktori root proyek:

```bash
composer run setup
```

Perintah tersebut akan menjalankan `composer install`, menyalin `.env.example` menjadi `.env` (jika belum ada), membuat `APP_KEY`, menjalankan migrasi database, menginstal dependensi npm, dan membangun aset frontend.

### Opsi 2: Setup Manual

1. **Instal dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi environment**
   Salin `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows PowerShell, gunakan `Copy-Item .env.example .env`)*

3. **Siapkan database & jalankan migrasi**
   Secara default aplikasi menggunakan SQLite (`database/database.sqlite`). Jalankan migrasi untuk membuat tabel termasuk `consultations`:
   ```bash
   php artisan migrate
   ```

4. **Build aset frontend (untuk produksi)**
   ```bash
   npm run build
   ```

### Menjalankan Mode Pengembangan (Development)

- **Menggunakan perintah terpadu:**
  ```bash
  composer run dev
  ```
- **Atau secara terpisah di dua terminal:**
  ```bash
  # Terminal 1 — Backend Laravel
  php artisan serve

  # Terminal 2 — Vite HMR (Vue & Tailwind)
  npm run dev
  ```

Setelah server berjalan, buka aplikasi di browser pada alamat:
`http://localhost:8000` (atau domain lokal Laragon jika menggunakan virtual host).

---

## Panduan Instalasi di VPS dari Awal (Ubuntu 22.04 / 24.04 LTS)

Panduan ini disusun untuk VPS baru (*fresh install*) yang belum terpasang web server, PHP, Node.js, maupun Composer. Ganti `domain-anda.com` dengan domain asli Anda (atau gunakan IP VPS bila belum memakai domain).

### 1. Login SSH & Update Sistem

Masuk ke VPS melalui SSH dari komputer lokal:

```bash
ssh root@IP_VPS_ANDA
```

Perbarui paket sistem dan pasang utilitas dasar:

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y curl git unzip software-properties-common ca-certificates gnupg ufw
```

#### (Opsional, Direkomendasikan untuk VPS RAM 1 GB) Tambah Swap 2 GB
Agar proses `composer install` dan `npm run build` tidak gagal karena kehabisan RAM:

```bash
sudo fallocate -l 2G /swapfile
sudo chmod 600 /swapfile
sudo mkswap /swapfile
sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
```

### 2. Konfigurasi Firewall (UFW)

Izinkan koneksi SSH, HTTP (80), dan HTTPS (443):

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
sudo ufw status
```

### 3. Instalasi Nginx

```bash
sudo apt install -y nginx
sudo systemctl enable --now nginx
```

### 4. Instalasi PHP 8.4 & Ekstensi Laravel

Laravel 13 membutuhkan PHP `>= 8.3`. Tambahkan repositori PPA `ondrej/php` lalu pasang PHP 8.4 beserta ekstensi yang dibutuhkan:

```bash
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.4-fpm php8.4-cli php8.4-common php8.4-mbstring \
  php8.4-xml php8.4-bcmath php8.4-curl php8.4-zip php8.4-intl \
  php8.4-sqlite3 php8.4-mysql
```

Pastikan PHP dan PHP-FPM berjalan normal:

```bash
php -v
sudo systemctl enable --now php8.4-fpm
```

### 5. Instalasi Composer

```bash
curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
sudo php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
rm /tmp/composer-setup.php
composer -V
```

### 6. Instalasi Node.js 22 LTS & npm

Vite 8 memerlukan Node.js versi `>= 20.19` atau `22.12+`. Pasang Node.js 22 LTS melalui NodeSource:

```bash
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs
node -v && npm -v
```

### 7. Clone Repository & Build Aplikasi

Clone proyek ke direktori `/var/www/rayaji-studio`:

```bash
sudo mkdir -p /var/www
cd /var/www
sudo git clone https://github.com/ps08012002/Rayaji-Studio.git rayaji-studio
cd /var/www/rayaji-studio
```

Pasang dependensi PHP (mode produksi) serta dependensi frontend dan build aset Vite:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

### 8. Konfigurasi `.env` & Database

Salin file konfigurasi contoh dan buat `APP_KEY`:

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` untuk mode produksi:

```bash
nano .env
```

Sesuaikan nilai penting berikut:

```env
APP_NAME="Rayaji Studio"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

LOG_LEVEL=warning

DB_CONNECTION=sqlite
```

Simpan dan tutup editor (`Ctrl + O`, `Enter`, lalu `Ctrl + X`).

#### Opsi A: Menggunakan SQLite (Default, paling ringan)

Buat file database SQLite dan jalankan migrasi:

```bash
touch database/database.sqlite
php artisan migrate --force
```

#### Opsi B: Menggunakan MySQL / MariaDB (Opsional)

Jika ingin memakai MySQL alih-alih SQLite:

```bash
sudo apt install -y mysql-server
sudo mysql -e "CREATE DATABASE rayaji_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -e "CREATE USER 'rayaji'@'localhost' IDENTIFIED BY 'PASSWORD_KUAT_ANDA';"
sudo mysql -e "GRANT ALL PRIVILEGES ON rayaji_studio.* TO 'rayaji'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"
```

Lalu ubah bagian database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rayaji_studio
DB_USERNAME=rayaji
DB_PASSWORD=PASSWORD_KUAT_ANDA
```

Setelah itu jalankan migrasi:

```bash
php artisan migrate --force
```

### 9. Unggah Aset Logo Privat (`storage/app/private/logo/`)

> **Penting:** Folder `storage/app/private/` tidak ikut masuk ke Git (`.gitignore`). Tanpa berkas logo ini, endpoint `/brand/logo/{variant}` akan mengembalikan 404.

Buat direktori tujuan di VPS:

```bash
mkdir -p /var/www/rayaji-studio/storage/app/private/logo
```

Lalu unggah 4 berkas logo (`clean_logo.png`, `clean_logo_light.png`, `full_logo.png`, `text_logo.png`) dari komputer lokal Anda menggunakan `scp` (atau SFTP seperti FileZilla/WinSCP):

```bash
# Jalankan dari komputer lokal di direktori proyek Rayaji Studio
scp storage/app/private/logo/*.png root@IP_VPS_ANDA:/var/www/rayaji-studio/storage/app/private/logo/
```

### 10. Atur Hak Akses (Permissions) & Optimasi Laravel

Atur kepemilikan ke user web server (`www-data`) agar Laravel dapat menulis log, cache, session, serta database SQLite:

```bash
cd /var/www/rayaji-studio
sudo chown -R www-data:www-data /var/www/rayaji-studio
sudo find /var/www/rayaji-studio -type d -exec chmod 755 {} \;
sudo find /var/www/rayaji-studio -type f -exec chmod 644 {} \;
sudo chmod -R 775 storage bootstrap/cache database
```

Aktifkan cache konfigurasi, rute, dan view untuk performa produksi:

```bash
sudo -u www-data php artisan optimize
```

### 11. Konfigurasi Virtual Host Nginx

Buat berkas konfigurasi site baru:

```bash
sudo nano /etc/nginx/sites-available/rayaji-studio
```

Isi dengan konfigurasi berikut (ganti `domain-anda.com` dengan domain atau IP VPS Anda):

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name domain-anda.com www.domain-anda.com;

    root /var/www/rayaji-studio/public;
    index index.php index.html;

    charset utf-8;
    client_max_body_size 20M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan konfigurasi, nonaktifkan site bawaan Nginx, uji sintaks, lalu muat ulang Nginx:

```bash
sudo ln -s /etc/nginx/sites-available/rayaji-studio /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
```

Pada tahap ini aplikasi sudah dapat diakses melalui `http://domain-anda.com` (atau `http://IP_VPS_ANDA`).

### 12. Pasang SSL Gratis (HTTPS) dengan Let's Encrypt

Pastikan DNS **A Record** untuk `domain-anda.com` (dan `www.domain-anda.com`) sudah diarahkan ke IP VPS Anda terlebih dahulu, lalu jalankan:

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domain-anda.com -d www.domain-anda.com
```

Ikuti instruksi di layar (masukkan email aktif dan setujui ketentuan). Uji perpanjangan otomatis sertifikat:

```bash
sudo certbot renew --dry-run
```

### 13. Cara Update / Redeploy Aplikasi di VPS

Setiap kali ada pembaruan kode di GitHub, jalankan perintah berikut di VPS:

```bash
cd /var/www/rayaji-studio
sudo git pull origin main
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
sudo chown -R www-data:www-data storage bootstrap/cache database public/build
sudo -u www-data php artisan optimize
```

### Troubleshooting Umum di VPS

- **Error `500` atau `Permission denied` pada `storage/logs` / `database.sqlite`**:
  Pastikan kepemilikan folder `storage`, `bootstrap/cache`, dan `database` dimiliki oleh `www-data:www-data` dengan izin `775`. Periksa detail error di `tail -n 50 /var/www/rayaji-studio/storage/logs/laravel.log`.
- **Logo di Navbar/Footer tidak muncul (404 pada `/brand/logo/...`)**:
  Pastikan 4 berkas PNG logo sudah diunggah ke `/var/www/rayaji-studio/storage/app/private/logo/` (lihat Langkah 9).
- **Proses `npm run build` berhenti dengan pesan `Killed`**:
  RAM VPS habis saat proses build. Tambahkan Swap 2 GB sesuai Langkah 1 lalu jalankan ulang `npm run build`.

---

## Cara Penggunaan

### Bagi Pengunjung / Klien
1. **Jelajahi Layanan**: Gulir ke bagian **Layanan** atau klik tombol **Lihat Layanan** untuk melihat cakupan jasa yang tersedia.
2. **Filter Portofolio**: Pada bagian **Portofolio Proyek**, gunakan tombol filter (*Semua*, *Web & Bot*, *Tugas/Sistem*, *CCTV & AP*) untuk melihat contoh hasil pengerjaan.
3. **Ganti Tema**: Klik tombol **Gelap / Terang** di pojok kanan atas untuk menyesuaikan tampilan.
4. **Ajukan Konsultasi**:
   - Klik **Konsultasi Gratis** di navbar, **Konsultasi Sekarang** di hero, **Hubungi Kami** di footer, salah satu **kartu layanan**, atau tombol **Tanya proyek serupa** pada kartu portofolio.
   - Pilih layanan, lalu isi **Nama**, **WhatsApp / Email**, **Target waktu** (opsional), dan **Detail kebutuhan** (minimal 10 karakter).
   - Klik **Kirim Briefing** untuk menyimpan permintaan ke database, lalu klik **Lanjut di WhatsApp** bila ingin langsung berdiskusi dengan tim.

### Bagi Pengelola / Developer
- **Melihat Daftar Konsultasi Masuk**:
  Data tersimpan di tabel `consultations`. Anda dapat memeriksanya melalui klien database SQLite/MySQL atau menggunakan Artisan Tinker:
  ```bash
  php artisan tinker --execute="dump(App\Models\Consultation::latest()->get()->toArray());"
  ```
- **Mengubah Konten Profil, Layanan, Portofolio, & Kontak WhatsApp**:
  Sunting array `$profile` pada `app/Http/Controllers/CompanyProfileController.php`.
- **Mengganti Gambar & Logo**:
  - Gambar ilustrasi hero & portofolio: `public/images/`
  - Logo brand (privat): `storage/app/private/logo/` (`clean_logo.png`, `clean_logo_light.png`, `full_logo.png`, `text_logo.png`)

---

## Daftar Rute & Endpoint

| Method | URI | Controller | Fungsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `CompanyProfileController@index` | Menampilkan halaman utama profil Rayaji Studio |
| `GET` | `/brand/logo/{variant}` | `CompanyProfileController@logo` | Menyajikan berkas logo PNG dari penyimpanan privat |
| `POST` | `/consultations` | `ConsultationController@store` | Memvalidasi dan menyimpan formulir briefing konsultasi |

### Contoh Payload `POST /consultations`

```json
{
  "name": "Adrian F.",
  "contact": "081234567890",
  "service": "Website & Portofolio",
  "deadline": "1 minggu",
  "brief": "Saya butuh website company profile UMKM untuk kedai kopi."
}
```

Respons sukses (`201 Created`):

```json
{
  "message": "Briefing Anda berhasil tersimpan. Tim Rayaji Studio akan segera menghubungi Anda, atau lanjutkan langsung via WhatsApp.",
  "data": {
    "id": 1,
    "name": "Adrian F.",
    "service": "Website & Portofolio",
    "created_at": "2026-12-24T12:00:00+00:00"
  }
}
```

---

## Struktur Proyek Utama

```text
├── app/
│   ├── Http/Controllers/
│   │   ├── CompanyProfileController.php   # Data profil, layanan, portofolio & serving logo
│   │   └── ConsultationController.php     # Validasi, honeypot & penyimpanan konsultasi
│   └── Models/
│       └── Consultation.php               # Model Eloquent untuk tabel consultations
├── database/migrations/
│   └── 2026_12_24_000001_create_consultations_table.php
├── public/images/                         # Aset gambar hero, portofolio & poster
├── resources/
│   ├── css/app.css                        # Konfigurasi Tailwind CSS v4 & token tema light/dark
│   ├── js/
│   │   ├── app.js                         # Entry point mount Vue 3
│   │   ├── App.vue                        # Root layout & manajemen modal konsultasi
│   │   ├── composables/useTheme.js        # Logika tema terang/gelap
│   │   └── components/                    # Navbar, HeroWorkspace, Services, Portfolio, Testimonials, Workflow, ConsultationModal
│   └── views/welcome.blade.php            # Template Blade utama & injeksi JSON profil
├── routes/web.php                         # Definisi rute web
├── storage/app/private/logo/              # Aset logo brand privat
└── tests/Feature/CompanyProfileTest.php   # Pengujian fitur halaman, logo & konsultasi
```

---

## Pengujian

Jalankan *test suite* Laravel untuk memverifikasi halaman utama, penyajian logo privat, dan penyimpanan formulir konsultasi:

```bash
composer run test
```

atau:

```bash
php artisan test
```
