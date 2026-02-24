<?php
include("koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = $_POST['nama_menu'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    
    // proses upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    if (!empty($gambar)) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($gambar);
        move_uploaded_file($tmp_name, $target_file);
    } else {
        $gambar = null;
    }

    $query = "INSERT INTO menu (nama_menu, deskripsi, harga, gambar) VALUES (?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssis", $nama_menu, $deskripsi, $harga, $gambar);
    
    if ($stmt->execute()) {
        header("Location: admin.php?pesan=berhasil");
        exit;
    } else {
        echo "Gagal menambahkan data.";
    }

    $stmt->close();
}
?>
