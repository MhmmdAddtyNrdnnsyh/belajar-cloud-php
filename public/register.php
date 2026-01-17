<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Lomba</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 py-10 min-h-screen">

    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden md:max-w-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">📝 Form Pendaftaran</h2>

            <!-- Form harus menggunakan method POST dan enctype multipart/form-data untuk upload file -->
            <form action="process_register.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                
                <!-- Input Nama -->
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Budi Santoso">
                </div>

                <!-- Input Email -->
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="budi@example.com">
                </div>

                <!-- Input Sekolah -->
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Asal Sekolah</label>
                    <input type="text" name="sekolah" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="SMA Negeri 1 Jakarta">
                </div>

                <!-- Input WhatsApp -->
                <div>
                    <label class="block text-gray-700 font-medium mb-1">No. WhatsApp</label>
                    <input type="tel" name="whatsapp" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="08123456789">
                </div>

                <!-- Input Foto -->
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Upload Foto Peserta</label>
                    <input type="file" name="foto" required accept="image/png, image/jpeg" class="w-full px-4 py-2 border rounded-lg focus:outline-none border-dashed bg-gray-50">
                    <p class="text-xs text-gray-500 mt-1">*Format: JPG/PNG, Max 2MB</p>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-300 shadow-md mt-4">
                    Kirim Pendaftaran
                </button>
                
                <!-- Link Kembali -->
                <div class="text-center mt-4">
                    <a href="index.php" class="text-blue-500 text-sm hover:underline">Kembali ke Home</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
