<?php 

include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style> 
        body { font-family: 'Poppins', sans-serif; } 
        
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body style="background: linear-gradient(120deg, #e0c3fc 0%, #8ec5fc 100%) !important; min-height: 100vh; margin: 0;" class="flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        
        <div class="bg-indigo-600 p-6 text-center">
            <h2 class="text-2xl font-bold text-white">Transaksi Baru</h2>
            <p class="text-indigo-200 text-sm">Catat keuanganmu hari ini</p>
        </div>
        
        <div class="p-8">
            <?php

            if(isset($_POST['simpan'])) {
                // Tampung data dari form ke variabel
                $tanggal   = $_POST['tanggal'];
                $jenis     = $_POST['jenis'];
                $kategori  = $_POST['kategori'];
                $nominal   = $_POST['nominal'];
                $deskripsi = $_POST['deskripsi'];

                // VALIDASI: Cek apakah nominal bernilai negatif?
                if($nominal < 0) {
                    // Jika minus, munculkan peringatan
                    echo "<script>Swal.fire('Ups!', 'Nominal tidak boleh minus ya!', 'warning');</script>";
                } else {
                    // Jika aman, buat Query SQL untuk menyimpan data (INSERT)
                    $query = "INSERT INTO transaksi (tanggal, jenis, kategori, nominal, deskripsi) 
                              VALUES ('$tanggal', '$jenis', '$kategori', '$nominal', '$deskripsi')";
                    
                    // Jalankan Query ke Database
                    if(mysqli_query($koneksi, $query)) {
                        // JIKA BERHASIL: Tampilkan Popup Sukses
                        echo "<script>
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Data berhasil disimpan.',
                                icon: 'success',
                                confirmButtonColor: '#4f46e5'
                            }).then(() => { window.location = 'index.php'; }) // Redirect ke halaman utama
                        </script>";
                    } else {
                        // JIKA GAGAL: Tampilkan pesan error MySQL
                        echo "<div class='text-red-500 mb-4 text-center'>Gagal: " . mysqli_error($koneksi) . "</div>";
                    }
                }
            }
            ?>

            <form action="" method="POST" class="space-y-4">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                    <select name="jenis" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                        <option value="Pemasukan">Pemasukan</option>
                        <option value="Pengeluaran">Pengeluaran</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <input type="text" name="kategori" placeholder="Cth: Makan Siang, Gaji" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" min="1" placeholder="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition"></textarea>
                </div>

                <div class="pt-2 flex gap-3">
                    <a href="index.php" class="w-1/2 py-2.5 text-center border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition font-medium">Batal</a>
                    <button type="submit" name="simpan" class="w-1/2 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-lg shadow-indigo-500/30">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>