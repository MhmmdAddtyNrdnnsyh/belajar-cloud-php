<?php
// process_register.php

// 1. Load Konfigurasi
// Kita butuh config database untuk simpan data dan config s3 untuk upload foto
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/s3.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses dilarang! Harap melalui form pendaftaran.");
}

// 2. Ambil data dari Form
$nama     = htmlspecialchars($_POST['nama']);
$email    = htmlspecialchars($_POST['email']);
$sekolah  = htmlspecialchars($_POST['sekolah']);
$whatsapp = htmlspecialchars($_POST['whatsapp']);
$foto     = $_FILES['foto'];

// 3. Validasi Upload Foto
// Cek apakah ada file yang diupload dan tidak error
if ($foto['error'] !== UPLOAD_ERR_OK) {
    die("Gagal upload foto. Kode Error: " . $foto['error']);
}

// Cek ekstensi file (harus jpg atau png)
$allowedExts = ['jpg', 'jpeg', 'png'];
$ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExts)) {
    die("Format file tidak valid! Hanya boleh JPG/PNG.");
}

// Cek ukuran file (Max 2MB = 2 * 1024 * 1024)
if ($foto['size'] > 5 * 1024 * 1024) {
    die("Ukuran file terlalu besar! Maksimal 5MB.");
}


// 4. Proses Upload ke AWS S3
try {
    // Buat nama file unik agar tidak bentrok di S3
    // Contoh: foto_peserta_65a1b2c3d4e5f.jpg
    $newFileName = 'foto_peserta_' . uniqid() . '.' . $ext;
    
    // Path file sementara di server
    $sourceFile = $foto['tmp_name'];

    // Lakukan upload menggunakan method putObject
    $result = $s3->putObject([
        'Bucket' => $bucketName,
        'Key'    => 'uploads/' . $newFileName, // Simpan di folder 'uploads/' dalam bucket
        'SourceFile' => $sourceFile,
        'ContentType' => $foto['type']
    ]);

    // Ambil URL public file yang berhasil diupload
    $s3Url = $result['ObjectURL'];

} catch (Aws\S3\Exception\S3Exception $e) {
    die("Gagal upload ke S3: " . $e->getMessage());
}


// 5. Simpan Data ke Database MySQL
try {
    // Siapkan query insert
    $sql = "INSERT INTO peserta (nama, email, sekolah, whatsapp, foto_url) 
            VALUES (:nama, :email, :sekolah, :whatsapp, :foto_url)";
    
    $stmt = $pdo->prepare($sql);
    
    // Eksekusi query dengan data yang sudah disiapkan
    $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':sekolah' => $sekolah,
        ':whatsapp' => $whatsapp,
        ':foto_url' => $s3Url // Simpan URL S3, bukan file fisik
    ]);

    // Jika berhasil, redirect ke halaman sukses
    // Kita arahkan dengan membawa parameter ID (opsional, untuk ditampilkan)
    header("Location: success.php?status=success");
    exit();

} catch (PDOException $e) {
    die("Gagal menyimpan data ke database: " . $e->getMessage());
}
