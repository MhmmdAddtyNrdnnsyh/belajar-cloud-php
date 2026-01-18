# Mengatasi Error Upload File (Error Code: 1)

Error Code 1 pada upload PHP berarti **`UPLOAD_ERR_INI_SIZE`**. Artinya file yang diupload melebihi batas `upload_max_filesize` di konfigurasi `php.ini` server Anda (default biasanya hanya 2MB).

Anda perlu mengubah 2 tempat: **PHP Configuration** dan **Nginx Configuration**.

## 1. Edit php.ini

Cari file `php.ini` Anda. Lokasinya tergantung versi PHP, misalnya:
- `/etc/php/8.1/fpm/php.ini`
- `/etc/php/8.2/fpm/php.ini`

Edit file tersebut:
```bash
sudo nano /etc/php/8.1/fpm/php.ini
```

Cari dan ubah nilai berikut (gunakan `Ctrl+W` untuk mencari):

```ini
; Ubah dari 2M menjadi 10M atau lebih
upload_max_filesize = 10M

; Post max size harus lebih besar atau sama dengan upload_max_filesize
post_max_size = 10M
```

Simpan (`Ctrl+O`, `Enter`) dan keluar (`Ctrl+X`).

Lalu restart PHP-FPM:
```bash
sudo systemctl restart php8.1-fpm
```

## 2. Edit Nginx Config (Jika Menggunakan Nginx)

Nginx juga membatasi ukuran body request. Edit file konfigurasi site Nginx Anda:

```bash
sudo nano /etc/nginx/sites-available/belajar-cloud-php
```

Tambahkan `client_max_body_size` di dalam block `server`:

```nginx
server {
    listen 80;
    server_name ...;
    
    # Tambahkan ini
    client_max_body_size 10M;
    
    ...
}
```

Simpan dan restart Nginx:
```bash
sudo nginx -t
sudo systemctl restart nginx
```

## 3. Konfigurasi Apache (Jika Menggunakan Apache2)

Jika Anda menggunakan Apache, Anda bisa menggunakan file `.htaccess` di dalam folder `public/`.

Pastikan konfigurasi Apache Anda (`/etc/apache2/sites-available/000-default.conf` atau file conf lainnya) mengizinkan override:

```apache
<Directory /var/www/belajar-cloud-php/public>
    AllowOverride All
</Directory>
```

Lalu buat/edit file `public/.htaccess` dan tambahkan:

```apache
php_value upload_max_filesize 10M
php_value post_max_size 10M
```

Restart Apache setelah mengubah konfigurasi vhost (jika perlu ubah AllowOverride):
```bash
sudo systemctl restart apache2
```
