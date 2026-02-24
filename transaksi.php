<?php
include("koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_menu = $_POST['id'];
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $jumlah = $_POST['jumlah'];
    $catatan = $_POST['catatan'];
    $harga = $_POST['harga'];

    $total_harga = $jumlah * $harga;

    $query = "INSERT INTO transaksi (id_menu, nama_pelanggan, jumlah, total_harga, catatan)
              VALUES ('$id_menu', '$nama_pelanggan', '$jumlah', '$total_harga', '$catatan')";

    if ($koneksi->query($query)) {
        echo "<script>alert('Pesanan Anda berhasil dibuat! Total: Rp " . number_format($total_harga, 0, ',', '.') . "'); window.location='index.php#menu-spesial';</script>";
    } else {
        echo "<script>alert('Gagal membuat pesanan.'); window.location='index.php#menu-spesial';</script>";
    }
}
?>
