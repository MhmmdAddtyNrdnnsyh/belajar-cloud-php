# Panduan Deployment Aplikasi Cloud PHP (Ubuntu/Debian)

Panduan ini berisi langkah-langkah lengkap untuk mendeploy aplikasi "Belajar Cloud PHP" ke server Linux (khususnya Ubuntu/Debian).

Anda bisa memilih menggunakan **Nginx** atau **Apache2** sebagai web server. Keduanya dijelaskan secara rinci di bawah.

---

## 1. Persiapan Awal (Wajib)

Lakukan langkah ini sebelum memilih web server.

### Update System
Pastikan daftar paket server Anda sudah yang terbaru.
```bash
sudo apt update
sudo apt upgrade -y
```

### Install Tools Umum
Install git, zip, unzip, dsb yang dibutuhkan untuk manajemen source code.
```bash
sudo apt install git zip unzip curl -y
```

### Install Composer
Aplikasi ini membutuhkan Composer untuk manage dependency PHP.
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

---

## 2. Setup Aplikasi & Database

### Clone Repository
Masuk ke direktori web (`/var/www`) dan clone source code.
```bash
cd /var/www
sudo git clone https://github.com/adttskzk/belajar-cloud-php.git
# Ubah user owner ke current user sementara agar bisa edit file tanpa sudo
sudo chown -R $USER:$USER belajar-cloud-php
cd belajar-cloud-php
```

### Setup Konfigurasi PHP
Salin file example menjadi file konfigurasi asli.
```bash
cp config/database.example.php config/database.php
cp config/s3.example.php config/s3.php
```

Edit file `config/database.php` dan `config/s3.php` sesuai kredensial Anda (AWS RDS dan AWS S3).
```bash
nano config/database.php
nano config/s3.php
```

### Install PHP Dependencies
```bash
composer install --no-dev --optimize-autoloader
```

### Setup Database
Karena menggunakan AWS RDS, pastikan Security Group RDS mengizinkan inbound traffik dari IP Server EC2 ini pada port **3306**.

Anda perlu membuat database dan tabel:
1. Koneksi dari laptop anda (DBeaver/Workbench) atau dari server ini:
   ```bash
   sudo apt install default-mysql-client -y
   mysql -h endpoint-rds.amazonaws.com -u admin_user -p
   ```
2. Buat database:
   ```sql
   CREATE DATABASE belajar_cloud;
   use belajar_cloud;
   -- copy paste isi file sql/database.sql di sini
   ```
   Atau import langsung dari terminal:
   ```bash
   mysql -h endpoint-rds... -u admin_user -p belajar_cloud < sql/database.sql
   ```

---

## 3. Konfigurasi Web Server

Silakan pilih salah satu opsi di bawah ini: **Opsi A (Nginx)** atau **Opsi B (Apache2)**.

### OPSI A: Menggunakan Nginx (High Performance)

Nginx dikenal ringan dan cepat, sering dipadukan dengan PHP-FPM.

#### A1. Install Nginx & PHP-FPM
Install Nginx dan versi PHP yang sesuai (contoh menggunakan PHP 8.1, sesuaikan jika repository anda punya versi 8.2/8.3).
```bash
sudo apt install nginx php8.1-fpm php8.1-mysql php8.1-xml php8.1-curl php8.1-mbstring php8.1-gd -y
```

#### A2. Konfigurasi Server Block
Copy file `nginx.conf.example` yang sudah disediakan ke direktori konfigurasi Nginx.
```bash
sudo cp nginx.conf.example /etc/nginx/sites-available/belajar-cloud-php
```

Edit file tersebut:
```bash
sudo nano /etc/nginx/sites-available/belajar-cloud-php
```
**Yang perlu dicek:**
- `server_name`: Isi dengan Public IP Server EC2 atau domain anda (misal `54.123.45.67`).
- `root`: Pastikan mengarah ke `/var/www/belajar-cloud-php/public`.
- `fastcgi_pass`: Pastikan socket path sesuai versi PHP yang diinstall (misal `unix:/var/run/php/php8.1-fpm.sock`). Cek dengan `ls /var/run/php/`.

#### A3. Aktifkan Site
Matikan default config Nginx (opsional) dan aktifkan config kita.
```bash
sudo rm /etc/nginx/sites-enabled/default
sudo ln -s /etc/nginx/sites-available/belajar-cloud-php /etc/nginx/sites-enabled/
```

#### A4. Masalah Izin (Permissions)
Nginx menggunakan user `www-data`. Berikan hak akses ke folder aplikasi.
```bash
sudo chown -R www-data:www-data /var/www/belajar-cloud-php
sudo chmod -R 755 /var/www/belajar-cloud-php
```

#### A5. Restart Nginx
```bash
sudo nginx -t # Pastikan syntax OK
sudo systemctl restart nginx
```

---

### OPSI B: Menggunakan Apache2 (Flexible)

Apache sangat umum digunakan dan mendukung `.htaccess` secara native.

#### B1. Install Apache2 & Apache PHP Module
```bash
sudo apt install apache2 libapache2-mod-php8.1 php8.1-mysql php8.1-xml php8.1-curl php8.1-mbstring php8.1-gd -y
```

#### B2. Konfigurasi Virtual Host
Copy file `apache.conf.example` ke direktori Apache.
```bash
sudo cp apache.conf.example /etc/apache2/sites-available/belajar-cloud-php.conf
```

Edit file tersebut:
```bash
sudo nano /etc/apache2/sites-available/belajar-cloud-php.conf
```
**Yang perlu dicek:**
- `ServerName`: Isi dengan Public IP atau domain.
- `DocumentRoot`: Pastikan mengarah ke `/var/www/belajar-cloud-php/public`.

#### B3. Enable Site & Rewrite Module
Module rewrite penting untuk routing PHP yang bersih (agar URL tidak error 404).
```bash
sudo a2dissite 000-default.conf
sudo a2ensite belajar-cloud-php.conf
sudo a2enmod rewrite
```

#### B4. Masalah Izin (Permissions)
Apache juga menggunakan user `www-data`.
```bash
sudo chown -R www-data:www-data /var/www/belajar-cloud-php
sudo chmod -R 755 /var/www/belajar-cloud-php
```

#### B5. Restart Apache
```bash
sudo systemctl restart apache2
```

---

## 4. Verifikasi dan Troubleshooting

1. **Akses Browser**: Buka `http://PUBLIC_IP_ANDA/`.
2. **Cek Koneksi Database**: Coba register user baru. Jika sukses, database aman.
3. **Cek Upload S3**: Upload foto saat register. Jika foto muncul, S3 aman.

### Error 500 (Internal Server Error)
Biasanya masalah di PHP atau Database.
- **Nginx**: Cek `sudo tail -f /var/log/nginx/error.log`
- **Apache**: Cek `sudo tail -f /var/log/apache2/error.log`

### Error 404 pada halaman selain Home
Berarti setting routing gagal.
- **Nginx**: Cek `try_files` di konfigurasi nginx.
- **Apache**: Pastikan `AllowOverride All` ada di conf dan `mod_rewrite` aktif.

### Permission Denied
Server tidak bisa baca file atau tulis log (jika ada fitur tulis file lokal). Jalankan ulang perintah `chown` root folder ke `www-data`.
