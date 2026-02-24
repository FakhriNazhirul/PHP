<?php
include("koneksi.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Daftar Menu</title>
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
        <div class="row mb-3">
            <div class="col-12">
                <h1 class="text-center">TABEL MENU</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <button type="button" class="btn btn-primary mt-2 mb-2" data-bs-target="#createModal" data-bs-toggle="modal">Tambah Menu</button>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = "SELECT * FROM menu";
                        $result = $koneksi->query($query);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= $row['nama_menu'] ?></td>
                                    <td><?= $row['deskripsi'] ?></td>
                                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <img src="uploads/<?= $row['gambar'] ?>" alt="<?= $row['nama_menu'] ?>" width="100">
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                                        <a href="delete.php?id=<?= $row['id'] ?>" 
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>

                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $row['id'] ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="editModalLabel<?= $row['id'] ?>">Edit Menu</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <form action="edit.php" method="POST" enctype="multipart/form-data">
                                          <div class="modal-body">
                                              <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                              
                                              <div class="mb-3">
                                                  <label for="nama_menu" class="form-label">Nama Menu</label>
                                                  <input type="text" name="nama_menu" class="form-control" value="<?= $row['nama_menu'] ?>" required>
                                              </div>
                                              <div class="mb-3">
                                                  <label for="deskripsi" class="form-label">Deskripsi</label>
                                                  <textarea name="deskripsi" class="form-control" required><?= $row['deskripsi'] ?></textarea>
                                              </div>
                                              <div class="mb-3">
                                                  <label for="harga" class="form-label">Harga</label>
                                                  <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
                                              </div>
                                              <div class="mb-3">
                                                  <label for="gambar" class="form-label">Gambar (optional)</label>
                                                  <input type="file" name="gambar" class="form-control">
                                                  <small class="text-muted">Gambar saat ini: <?= $row['gambar'] ?></small>
                                              </div>
                                          </div>
                                          <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                              <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                          </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>


                                

                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>Belum ada data menu.</td></tr>";
                        }
                        ?>
                        <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="addModalLabel">Tambah Menu Baru</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="create.php" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="nama_menu" class="form-label">Nama Menu</label>
                                                        <input type="text" name="nama_menu" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="deskripsi" class="form-label">Deskripsi</label>
                                                        <textarea name="deskripsi" class="form-control" required></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="harga" class="form-label">Harga</label>
                                                        <input type="number" name="harga" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Gambar</label>
                                                        <input type="file" name="gambar" class="form-control" accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
