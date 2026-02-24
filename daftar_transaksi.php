<?php
include("koneksi.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<ul class="nav justify-content-center">
    <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="index.php">Beranda</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="admin.php">Daftar Menu</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="daftar_transaksi.php">Daftar Transaksi</a>
    </li>
</ul>



<div class="container mt-5">
    <h1 class="text-center mb-4">Daftar Transaksi</h1>
    <table class="table table-bordered table-striped">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = "SELECT t.*, m.nama_menu 
                      FROM transaksi t 
                      JOIN menu m ON t.id_menu = m.id 
                      ORDER BY t.id_transaksi DESC";
            $result = $koneksi->query($query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "
                    <tr>
                        <td class='text-center'>{$no}</td>
                        <td>{$row['nama_pelanggan']}</td>
                        <td>{$row['nama_menu']}</td>
                        <td>{$row['jumlah']}</td>
                        <td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>
                        <td>{$row['tanggal']}</td>
                        <td>{$row['catatan']}</td>
                    </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>Belum ada transaksi.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
