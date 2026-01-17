# Project Pendaftaran Lomba (PHP Native + AWS S3)

Ini adalah project sederhana untuk pendaftaran lomba, dibuat dengan PHP Native (tanpa framework) dan terintegrasi dengan AWS S3 untuk penyimpanan foto.

## 📁 Struktur Folder
```
/
├── config/
│   ├── database.php  # Koneksi ke Database MySQL
│   └── s3.php        # Koneksi ke AWS S3
├── public/
│   ├── index.php             # Halaman Utama
│   ├── register.php          # Form Pendaftaran
│   ├── process_register.php  # Logic Simpan Data & Upload
│   └── success.php           # Halaman Sukses
├── sql/
│   └── database.sql  # Script SQL untuk database
├── vendor/           # Library AWS SDK (dari Composer)
└── composer.json     # Config Composer
```

## 🚀 Cara Install

### 1. Persiapan Database
1. Buka aplikasi database manager (phpMyAdmin / HeidiSQL / DBeaver).
2. Buat database baru bernama `lomba`.
3. Import file `sql/database.sql` ke dalam database `lomba`.
   - Atau copy-paste query yang ada di file tersebut.

### 2. Config MySQL
Copy file `config/database.example.php` menjadi `config/database.php`:
```php
$host = 'localhost';
$dbname = 'lomba';
...
```

### 3. Config AWS S3
Copy file `config/s3.example.php` menjadi `config/s3.php` dan isi kredensial:
```php
'credentials' => [
    'key'    => 'YOUR_KEY',
    'secret' => 'YOUR_SECRET',
],
```
> **Penting**: Pastikan bucket kamu memiliki permission yang benar (lihat tips di bawah).

### 4. Install Dependencies
Jika folder `vendor` belum ada, jalankan perintah ini di terminal (harus sudah install Composer):
```bash
composer install
```

### 5. Jalankan Project
Jalankan PHP built-in server arahkan ke folder `public`:
```bash
php -S localhost:8000 -t public
```
Lalu buka browser di `http://localhost:8000`

---

## 🔒 Tips Keamanan AWS S3
Agar file bisa diupload dan dilihat publik tapi tetap aman:
1. **Block Public Access**: Matikan "Block all public access" di setting Bucket agar file bisa diakses via URL.
2. **Bucket Policy**: Tambahkan policy agar object bisa dibaca (jika perlu):
```json
{
    "Version": "2012-10-17",
    "Statement": [
        {
            "Sid": "PublicReadGetObject",
            "Effect": "Allow",
            "Principal": "*",
            "Action": "s3:GetObject",
            "Resource": "arn:aws:s3:::NAMA-BUCKET-KAMU/*"
        }
    ]
}
```
3. **IAM User**: Gunakan IAM User khusus untuk aplikasi ini, **JANGAN** pakai Root Account. Berikan permission `AmazonS3FullAccess` atau yang lebih spesifik hanya ke bucket tersebut.
