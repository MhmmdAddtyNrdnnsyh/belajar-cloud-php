<?php
// success.php
require_once __DIR__ . '/../config/database.php';

// Ambil data peserta terbaru (Opsional, hanya untuk demo menampilkan foto)
// Di real app, sebaiknya passing ID via session atau parameter URL yang dienkripsi
$peserta = null;
try {
    $stmt = $pdo->query("SELECT * FROM peserta ORDER BY id DESC LIMIT 1");
    $peserta = $stmt->fetch();
} catch (PDOException $e) {
    // Log error atau tampilkan pesan jika perlu debugging
    // Di production sebaiknya log ke file, bukan echo langsung
    error_log($e->getMessage()); 
    // Kita biarkan $peserta null, jadi UI tetap jalan tapi bagian data kosong/hidden
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil!</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center">

    <div class="text-center p-8 bg-white rounded-xl shadow-lg max-w-lg w-full">
        <!-- Icon Sukses -->
        <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
            <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-800 mb-2">Pendaftaran Berhasil!</h1>
        <p class="text-gray-600 mb-8">
            Terima kasih telah mendaftar. Data kamu sudah kami simpan.
        </p>

        <?php if ($peserta): ?>
        <div class="bg-gray-50 p-4 rounded-lg mb-8 text-left border border-gray-200">
            <h3 class="font-bold text-gray-700 mb-3 border-b pb-2">Data Kamu:</h3>
            <p class="text-sm text-gray-600 mb-1">Nama: <span class="font-medium text-gray-900"><?= htmlspecialchars($peserta['nama']) ?></span></p>
            <p class="text-sm text-gray-600 mb-1">Sekolah: <span class="font-medium text-gray-900"><?= htmlspecialchars($peserta['sekolah']) ?></span></p>
            <p class="text-sm text-gray-600 mb-3">Foto:</p>
            <!-- Menampilkan Foto dari URL S3 -->
            <img src="<?= htmlspecialchars($peserta['foto_url']) ?>" alt="Foto Peserta" class="w-full h-48 object-cover rounded-md border">
        </div>
        <?php endif; ?>

        <a href="index.php" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-full transition duration-300">
            Kembali ke Home
        </a>
    </div>

</body>
</html>
