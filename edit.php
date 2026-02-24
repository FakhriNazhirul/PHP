<?php
include("koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama_menu = $_POST['nama_menu'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    $query = "UPDATE menu 
              SET nama_menu='$nama_menu', deskripsi='$deskripsi', harga='$harga' 
              WHERE id='$id'";

    if ($koneksi->query($query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!'); window.location='admin.php';</script>";
    }
}
?>
