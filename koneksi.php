<?php
// koneksi.php

$host     = "localhost";   // Nama host database
$username = "root";        // Username database
$password = "";            // Password database
$database = "kopi_nusantara"; // Ganti dengan nama database Anda
        
// Membuat koneksi
$koneksi = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
} else {
    // echo "Koneksi berhasil!"; // Uncomment jika ingin menampilkan pesan sukses
}
?>
