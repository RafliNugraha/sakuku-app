<?php 
include 'koneksi.php';

// Teknik Single Query
// Menghitung total masuk dan total keluar dalam 1 kali perintah SQL.
// Tujuannya: Agar website lebih cepat (tidak bolak-balik akses database).
$query = mysqli_query($koneksi, "SELECT 
    SUM(IF(jenis='Pemasukan', nominal, 0)) as total_masuk,
    SUM(IF(jenis='Pengeluaran', nominal, 0)) as total_keluar
    FROM transaksi");
$data = mysqli_fetch_assoc($query);

// Menampung hasil database ke variabel agar mudah dipanggil di HTML bawah
// Tanda '?? 0' artinya: Jika datanya kosong (null), anggap nilainya 0.
$masuk = $data['total_masuk'] ?? 0;
$keluar = $data['total_keluar'] ?? 0;
$saldo = $masuk - $keluar; // Rumus matematika saldo
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SakuKu</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>

<body style="background: linear-gradient(120deg, #e0c3fc 0%, #8ec5fc 100%) !important; min-height: 100vh; margin: 0;">

    <nav class="bg-white/70 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-indigo-600 flex items-center gap-2">
                <i class="fa-solid fa-wallet"></i> SakuKu
            </a>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600 hidden md:block">Halo, Rafli Nugraha</span>
                <img src="https://ui-avatars.com/api/?name=Rafli+Nugraha&background=6366f1&color=fff" class="w-10 h-10 rounded-full shadow">
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-8">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Ringkasan Keuangan</h1>
            <p class="text-gray-500">Total akumulasi keuangan Anda saat ini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-emerald-500 hover:transform hover:scale-105 transition duration-300">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Total Pemasukan</p>
                        <h2 class="text-2xl font-bold text-emerald-600">Rp. <?php echo number_format($masuk); ?></h2>
                    </div>
                    <div class="bg-emerald-100 p-3 rounded-full text-emerald-600">
                        <i class="fa-solid fa-arrow-trend-up text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-rose-500 hover:transform hover:scale-105 transition duration-300">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Total Pengeluaran</p>
                        <h2 class="text-2xl font-bold text-rose-600">Rp. <?php echo number_format($keluar); ?></h2>
                    </div>
                    <div class="bg-rose-100 p-3 rounded-full text-rose-600">
                        <i class="fa-solid fa-arrow-trend-down text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition duration-300">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-indigo-100">Sisa Saldo</p>
                        <h2 class="text-3xl font-bold">Rp. <?php echo number_format($saldo); ?></h2>
                    </div>
                    <div class="bg-white/20 p-3 rounded-full text-white">
                        <i class="fa-solid fa-wallet text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="bg-white p-6 rounded-xl shadow-lg lg:col-span-1">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Analisis Grafik</h3>
                <div class="relative h-64">
                    <?php if($masuk == 0 && $keluar == 0): ?>
                        <div class="flex items-center justify-center h-full text-gray-400 text-sm">Belum ada data.</div>
                    <?php else: ?>
                        <canvas id="financeChart"></canvas>
                    <?php endif; ?>
                </div>
                <div class="mt-4 text-center text-sm text-gray-500">
                    Perbandingan Pemasukan vs Pengeluaran
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg lg:col-span-2">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Riwayat Transaksi Terbaru</h3>
                    <a href="tambah.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm transition shadow-md">
                        <i class="fa-solid fa-plus mr-1"></i> Transaksi Baru
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                                <th class="p-3 rounded-tl-lg">Tanggal</th>
                                <th class="p-3">Kategori</th>
                                <th class="p-3 text-right">Nominal</th>
                                <th class="p-3 rounded-tr-lg text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php
                            // Query: Ambil semua data, urutkan dari terbaru, ambil 5 saja
                            $data = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY tanggal DESC LIMIT 5");
                            
                            // Looping data
                            if(mysqli_num_rows($data) > 0){
                                while($d = mysqli_fetch_assoc($data)){
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 font-medium text-gray-700"><?php echo date('d M Y', strtotime($d['tanggal'])); ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        <?php echo ($d['jenis'] == 'Pemasukan') ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600'; ?>">
                                        <?php echo $d['kategori']; ?>
                                    </span>
                                    <div class="text-xs text-gray-400 mt-1"><?php echo $d['deskripsi']; ?></div>
                                </td>
                                
                                <td class="p-3 text-right font-bold <?php echo ($d['jenis'] == 'Pemasukan') ? 'text-emerald-600' : 'text-rose-600'; ?>">
                                    <?php echo ($d['jenis'] == 'Pemasukan' ? '+' : '-') . ' Rp ' . number_format($d['nominal']); ?>
                                </td>
                                
                                <td class="p-3 text-center">
                                    <a href="edit.php?id=<?php echo $d['id']; ?>" class="text-yellow-500 hover:text-yellow-600 mx-1"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <button onclick="hapusData(<?php echo $d['id']; ?>)" class="text-rose-500 hover:text-rose-600 mx-1"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php 
                                } 
                            } else {
                                echo "<tr><td colspan='4' class='text-center p-5 text-gray-400'>Belum ada data.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Konfigurasi Chart.js
        <?php if($masuk > 0 || $keluar > 0): ?>
        const ctx = document.getElementById('financeChart');
        new Chart(ctx, {
            type: 'doughnut', // Jenis grafik Donat
            data: {
                labels: ['Pemasukan', 'Pengeluaran'],
                datasets: [{
                    // Mengambil data angka dari variabel PHP
                    data: [<?php echo $masuk; ?>, <?php echo $keluar; ?>],
                    backgroundColor: ['#10b981', '#f43f5e'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
        <?php endif; ?>

        // FUNGSI HAPUS DATA (SWEETALERT)
        function hapusData(id) {
            Swal.fire({
                title: 'Yakin mau dihapus?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f43f5e',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                // Jika user klik tombol 'Ya', arahkan ke file hapus.php
                if (result.isConfirmed) {
                    window.location.href = `hapus.php?id=${id}`;
                }
            })
        }
    </script>
</body>
</html>