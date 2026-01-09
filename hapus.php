<?php 
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Hapus data berdasarkan ID
$query = mysqli_query($conn, "DELETE FROM siswa WHERE id='$id'");

if($query){
    // Jika berhasil, balik ke halaman utama
    header("location:index.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
