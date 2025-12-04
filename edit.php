<?php 

include 'koneksi.php'; 

// Mengambil ID dari URL (misal: edit.php?id=5)
$id = $_GET['id'];

// Query ke database untuk mengambil data transaksi berdasarkan ID tersebut
$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id'");
$d = mysqli_fetch_array($data);

// Validasi: Jika ID tidak ditemukan/kosong, tendang kembali ke index
if (!$d) { header("location:index.php"); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
    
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
        input[type=number] { -moz-appearance: textfield; }
    </style>
</head>

<body style="background: linear-gradient(120deg, #e0c3fc 0%, #8ec5fc 100%) !important; min-height: 100vh; margin: 0;" class="flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        
        <div class="bg-amber-500 p-6 text-center">
            <h2 class="text-2xl font-bold text-white">Edit Data</h2>
            <p class="text-amber-100 text-sm">Perbaiki kesalahan input transaksi</p>
        </div>
        
        <div class="p-8">
            <?php
            if(isset($_POST['update'])) {
                // Menampung data baru dari form
                $tanggal   = $_POST['tanggal'];
                $jenis     = $_POST['jenis'];
                $kategori  = $_POST['kategori'];
                $nominal   = $_POST['nominal'];
                $deskripsi = $_POST['deskripsi'];

                // Validasi: Pastikan nominal tidak minus
                if($nominal < 0) {
                    echo "<script>Swal.fire('Ups!', 'Nominal tidak boleh minus ya!', 'warning');</script>";
                } else {
                    // Query SQL UPDATE: Mengubah data lama dengan data baru
                    $query = "UPDATE transaksi SET 
                              tanggal='$tanggal', 
                              jenis='$jenis', 
                              kategori='$kategori', 
                              nominal='$nominal', 
                              deskripsi='$deskripsi' 
                              WHERE id='$id'";
                    
                    // Eksekusi Query
                    if(mysqli_query($koneksi, $query)) {
                        // Jika Berhasil: Tampilkan Popup Sukses
                        echo "<script>
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Data transaksi berhasil diperbarui.',
                                icon: 'success',
                                confirmButtonColor: '#f59e0b'
                            }).then(() => { window.location = 'index.php'; })
                        </script>";
                    } else {
                        // Jika Gagal: Tampilkan Pesan Error
                        echo "<div class='text-red-500 mb-4 text-center'>Gagal: " . mysqli_error($koneksi) . "</div>";
                    }
                }
            }
            ?>

            <form action="" method="POST" class="space-y-4">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="<?php echo $d['tanggal']; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                    <select name="jenis" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none bg-white">
                        <option value="Pemasukan" <?php if($d['jenis'] == 'Pemasukan') echo 'selected'; ?>>Pemasukan</option>
                        <option value="Pengeluaran" <?php if($d['jenis'] == 'Pengeluaran') echo 'selected'; ?>>Pengeluaran</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <input type="text" name="kategori" value="<?php echo $d['kategori']; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" min="1" value="<?php echo $d['nominal']; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition"><?php echo $d['deskripsi']; ?></textarea>
                </div>

                <div class="pt-2 flex gap-3">
                    <a href="index.php" class="w-1/2 py-2.5 text-center border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition font-medium">Batal</a>
                    <button type="submit" name="update" class="w-1/2 py-2.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition font-medium shadow-lg shadow-amber-500/30">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>