# Panduan Upload Project ke GitHub

Panduan ini menjelaskan cara meng-upload project PHP Native ini ke GitHub dengan aman (tanpa membocorkan password database atau kredensial AWS S3).

## 1. Persiapan File (Sudah Otomatis)
Pastikan file `.gitignore` sudah ada di folder utama. File ini memerintahkan Git untuk **mengabaikan** file-file sensitif berikut:
- `config/database.php` (Password DB)
- `config/s3.php` (AWS Secret Key)
- `vendor/` (Folder library yang berat)
- `.env` (Jika pakai)

Sebagai gantinya, kita sudah menyiapkan file contoh (`config/database.example.php` dan `config/s3.example.php`) yang aman untuk di-upload.

## 2. Inisiasi Git (Di Terminal)
Buka terminal di dalam folder project, lalu jalankan perintah berikut satu per satu:

### A. Inisialisasi Repository
```bash
git init
```

### B. Ubah Branch Utama ke 'main' (Standar Baru)
```bash
git branch -M main
```

### C. Masukkan Semua File ke Staging
```bash
git add .
```
> *Catatan: Git otomatis akan men-skip file yang ada di `.gitignore`.*

### D. Buat Commit Pertama
```bash
git commit -m "First commit: Project registration web with AWS S3"
```

## 3. Upload ke GitHub
1. Buka [GitHub.com](https://github.com) dan buat **New Repository**.
   - Beri nama (misal: `belajar-cloud-php`).
   - Jangan centang "Add README" (karena kita sudah punya).
2. Copy URL repository kamu (misal: `https://github.com/username/belajar-cloud-php.git`).
3. Kembali ke terminal, masukkan remote URL:

```bash
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
```
*(Ganti URL di atas dengan URL repo kamu)*

4. Push kode ke GitHub:
```bash
git push -u origin main
```

## 4. Cara Clone (Untuk Orang Lain / Server)
Jika kamu atau orang lain ingin mendownload project ini di komputer lain:

1. **Clone Repo**:
   ```bash
   git clone https://github.com/username/belajar-cloud-php.git
   ```
2. **Install Dependencies**:
   ```bash
   cd belajar-cloud-php
   composer install
   ```
3. **Setup Config**:
   - Copy `config/database.example.php` -> `config/database.php`
   - Copy `config/s3.example.php` -> `config/s3.php`
   - Isi kredensial asli di file yang baru dicopy.
4. **Setup Database**:
   - Import `sql/database.sql` ke database lokal.

Selesai! Project aman dan siap berkolaborasi. 🚀
