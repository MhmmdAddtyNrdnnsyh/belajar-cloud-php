# Panduan Deployment ke Server Nginx (Ubuntu/Debian)

Berikut adalah langkah-langkah untuk mendeploy aplikasi ini ke server menggunakan Nginx dan PHP-FPM.

## 1. Persiapan Server

Pastikan server Anda sudah terupdate:

```bash
sudo apt update
sudo apt upgrade -y
```

Install Nginx, PHP, dan ekstensi yang dibutuhkan:

```bash
# Install Nginx dan git
sudo apt install nginx git zip unzip -y

# Install PHP dan ekstensi (sesuaikan versi, misal 8.1 atau 8.2)
sudo apt install php8.1-fpm php8.1-mysql php8.1-xml php8.1-curl php8.1-mbstring -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

## 2. Setup Database (AWS RDS)

Karena Anda menggunakan **AWS RDS**, Anda tidak perlu menginstall database server (MariaDB/MySQL) di server EC2 ini. Anda cukup menghubungkan aplikasi ke RDS.

1. **Pastikan Security Group** RDS Anda mengizinkan koneksi dari IP server EC2 ini (atau Security Group EC2 ini) pada port **3306**.
2. **Siapkan Endpoint, User, dan Password** dari AWS Console RDS Anda.

Buat database dan user (jika belum dibuat saat wizard RDS):
Anda bisa koneksi ke RDS dari server ini (atau dari laptop Anda pakai DBeaver/MySQL Workbench) untuk membuat database aplikasi:

```bash
# Install mysql client untuk tes koneksi (opsional)
sudo apt install default-mysql-client -y

# Koneksi ke RDS
mysql -h endpoint-rds-anda.region.rds.amazonaws.com -u admin_user -p

# Di dalam shell MySQL:
CREATE DATABASE belajar_cloud;
EXIT;
```

Jalankan script SQL schema (jika ada) ke RDS:
```bash
mysql -h endpoint-rds-anda.region.rds.amazonaws.com -u admin_user -p belajar_cloud < sql/schema.sql
```

## 3. Clone & Setup Aplikasi

Pindah ke direktori web root:

```bash
cd /var/www
sudo git clone https://github.com/username-anda/belajar-cloud-php.git
sudo chown -R www-data:www-data belajar-cloud-php
cd belajar-cloud-php
```

Salin file konfigurasi:

```bash
cp config/database.example.php config/database.php
cp config/s3.example.php config/s3.php
```

Edit konfigurasi dengan data asli Anda:

```bash
nano config/database.php
```
*Isi `DB_HOST` dengan Endpoint RDS Anda, dan sesuaikan username/password.*

```bash
nano config/s3.php
```
*Isi credential S3 Anda.*

Install dependency PHP:

```bash
sudo -u www-data composer install --no-dev --optimize-autoloader
```

## 4. Konfigurasi Nginx

Buat file konfigurasi server block baru. Anda bisa menggunakan contoh yang sudah disediakan:

```bash
sudo cp nginx.conf.example /etc/nginx/sites-available/belajar-cloud-php
sudo nano /etc/nginx/sites-available/belajar-cloud-php
```

**Penting:**
- Ubah `server_name` sesuai domain atau IP server Anda.
- Pastikan `root` mengarah ke `/var/www/belajar-cloud-php/public`.
- Pastikan versi `fastcgi_pass` sesuai dengan PHP yang Anda install (cek dengan `ls /var/run/php/`).

Aktifkan konfigurasi:

```bash
sudo ln -s /etc/nginx/sites-available/belajar-cloud-php /etc/nginx/sites-enabled/
sudo nginx -t # Cek sintaks error
sudo systemctl restart nginx
```

## 5. Permissions

Pastikan Nginx bisa menulis ke direktori uploads jika Anda menyimpan file lokal (tapi di project ini kita pakai S3, jadi mungkin tidak butuh write permission ke folder public untuk upload, kecuali untuk log atau cache jika ada).

Jika ada folder yang perlu ditulisi (misal `uploads` lokal sementara), beri akses:

```bash
# sudo chown -R www-data:www-data storage # Contoh jika ada folder storage
```

## 6. Selesai

Buka domain atau IP anda di browser.

### Troubleshooting
- Jika terjadi error 500, cek log error Nginx: `sudo tail -f /var/log/nginx/error.log`.
- Jika "File not found", pastikan setting `root` di Nginx benar mengarah ke folder `public`.
- Pastikan kredensial S3 dan Database sudah benar.
