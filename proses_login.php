<?php
// proses_login.php
session_start();
include 'koneksi.php'; // Hubungkan ke database

// Ambil input (boleh tambahkan validasi lebih lanjut jika perlu)
$username = $_POST['username'] ?? '';
$input_password = $_POST['password'] ?? '';

// Prepared statement untuk ambil password dan role
$stmt = $koneksi->prepare("SELECT id, password, role FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $data = $result->fetch_assoc();
    $hashed_password_db = $data['password'];

    if (password_verify($input_password, $hashed_password_db)) {
        // Login berhasil — lakukan langkah keamanan kecil
        session_regenerate_id(true); // hindari session fixation

        $_SESSION['user_id']   = $data['id'];    // opsional: simpan id user
        $_SESSION['username']  = $username;
        $_SESSION['role']      = $data['role'];
        $_SESSION['status']    = "login";

        // Redirect berdasarkan role
        if (strtolower($data['role']) === 'admin') {
            header("Location: admin.php");
            exit;
        } elseif (strtolower($data['role']) === 'user' || strtolower($data['role']) === 'pelanggan') {
            header("Location: index.php");
            exit;
        } else {
            // Jika ada role lain, arahkan ke halaman umum atau dashboard
            header("Location: index.php");
            exit;
        }
    } else {
        // Password salah
        header("Location: login.php?pesan=gagal");
        exit;
    }
} else {
    // Username tidak ditemukan
    header("Location: login.php?pesan=gagal");
    exit;
}

$stmt->close();
$koneksi->close();
