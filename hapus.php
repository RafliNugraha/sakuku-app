<?php
include 'koneksi.php';

// Ambil ID dari URL (index.php?id=...)
$id = $_GET['id'];

// Query Hapus
$hapus = mysqli_query($koneksi, "DELETE FROM transaksi WHERE id='$id'");

if($hapus){
    // Jika berhasil, balik ke index
    header("location:index.php");
} else {
    echo "Gagal menghapus data";
}
?>