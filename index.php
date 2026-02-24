<?php
include("koneksi.php");
?>  
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kopi Nusantara</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #fff7ee;">
  <div class="container py-2">
    
    <!-- Logo dan Nama -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="coffee-cup_16590132.png" alt="Logo" width="40" height="40" class="me-2">
      <span class="fw-semibold" style="font-size: 1.25rem;">Kopi Nusantara</span>
    </a>

    <!-- Tombol toggle (muncul di mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu Navigasi -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav mb-2 mb-lg-0 gap-4">
        <li class="nav-item"><a class="nav-link fw-medium" href="#">Beranda</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#menu-spesial">Menu</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#tentang-kami">Tentang</a></li>
        <li class="nav-item"><a class="nav-link fw-medium" href="#kontak-kami">Kontak</a></li>
      </ul>
    </div>

    <!-- Tombol Pesan -->
    <div class="d-none d-lg-block">
      <a href="#menu-spesial" class="btn text-white px-4" style="background-color: #b3541e; border-radius: 10px;">
        Pesan Disini
      </a>
      <a href="login.php" class="btn text-white px-4" style="background-color: red; border-radius: 10px;">Logout</a>
    </div>

  </div>
</nav>
  <!-- beranda -->
  <main>
      <div class="beranda">
        <h2>Selamat Datang di Kopi Nusantara </h2>
        <p>Nikmati pengalaman kopi terbaik dengan biji kopi pilihan dari seluruh Nusantara, 
          diseduh dengan sempurna oleh barista profesional kami</p>
        <a href="#menu-spesial" class="btn-menu">Lihat Menu</a>
      </div>
    </main>
    <!-- tentang kami -->
  <section class="tentang" id="tentang-kami">
  <div class="tentang-content">
    <div class="tentang-text">
      <p class="judul">Tentang Kami</p>
      <p>
       Kopi Nusantara lahir dari hasrat untuk menghadirkan pengalaman kopi terbaik bagi para pecinta cita rasa sejati.
    Kami memilih biji kopi terbaik dari berbagai penjuru Nusantara, dipanggang dengan sempurna untuk menghadirkan keseimbangan antara aroma, rasa, dan cerita di setiap cangkir. Setiap seduhan adalah penghormatan terhadap alam dan tangan-tangan petani yang menanamnya dengan cinta.
      </p>
      <p>
        Bagi kami, kopi bukan sekadar minuman, melainkan perjalanan rasa dan makna.
      </p>
      <p>Dalam setiap tegukan tersimpan kehangatan, refleksi, dan kesederhanaan hidup. Dari biji menuju jiwa, kopi menjadi bahasa universal yang menyatukan manusia, waktu, dan kenangan.</p>
    </div>

    <div class="stat-container">
      <div class="stat-card">
        <div class="stat-icon">
          <img src="1221688_coffee_drink_kitchen_tea_beverage_icon.png" alt="">
        </div>
        <div class="stat-number">50+</div>
        <div class="stat-label">Menu Kopi</div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">
          <img src="7208687_application_clock_time_watch_alarm_icon.png" alt="">
        </div>
        <div class="stat-number">5 Tahun</div>
        <div class="stat-label">Pengalaman</div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">
          <img src="1221688_coffee_drink_kitchen_tea_beverage_icon.png" alt="">
        </div>
        <div class="stat-number">1000+</div>
        <div class="stat-label">Pelanggan</div>
      </div>
    </div>
  </div>
  <div class="tentang-image">
    <img src="https://images.unsplash.com/photo-1670404161009-29548c027d06?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxiYXJpc3RhJTIwY29mZmVlfGVufDF8fHx8MTc2MTg4ODYzOHww&ixlib=rb-4.1.0&q=80&w=1080" alt="">
  </div>
</section>

<!-- Menu -->
<section class="menu" id="menu-spesial">
  <div class="menu-content">
    <div class="text-menu">
      <h2>Menu Spesial Kami</h2>
      <p>Pilihan kopi terbaik dari berbagai daerah di Indonesia, diseduh dengan sempurna</p>
    </div>

    <div class="menu-countainer">
      <?php
            $query = "SELECT * FROM menu ORDER BY id DESC";
            $result = $koneksi->query($query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <div class="menu-card">
                        <div class="menu-icon">
                            <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_menu']) ?>">
                        </div>
                        <div class="menu-harga">
                            <p><?= htmlspecialchars($row['nama_menu']) ?></p>
                            <p>Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                        </div>
                        <div class="menu-caption">
                            <?= htmlspecialchars($row['deskripsi']) ?>
                        </div>
                        <div class="menu-action" style="text-align:center; margin-top:10px;">
                            <button class="btn-beli btn btn-primary " 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#beliModal<?= $row['id'] ?>">Beli</button>
                        </div>
                    </div>

                    <!-- Modal Beli -->
                    <div class="modal fade" id="beliModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="beliModalLabel<?= $row['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="beliModalLabel<?= $row['id'] ?>">Pesan <?= htmlspecialchars($row['nama_menu']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="transaksi.php" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="harga" value="<?= $row['harga'] ?>">

                                        <div class="mb-3">
                                            <label for="nama_pelanggan" class="form-label">Nama Anda</label>
                                            <input type="text" name="nama_pelanggan" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="jumlah" class="form-label">Jumlah</label>
                                            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="catatan" class="form-label">Catatan (opsional)</label>
                                            <textarea name="catatan" class="form-control" placeholder="Contoh: tanpa gula"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>Belum ada menu tersedia.</p>";
            }
            ?>

    </div>
  </div>
</section>

<!-- kontak -->

<section class="kontak" id="kontak-kami">
  <div class="kontak-content">
    <div class="kontak-text">
      <h2 class="judul">Kunjungi Kami</h2>
      <p>Kami siap melayani Anda setiap hari</p>
    </div>

    <div class="kontak-countainer">
      
      <div class="kontak-card">
        <div class="kontak-icon">
          <img src="https://img.icons8.com/arcade/64/map-marker.png" alt="map-marker" />
        </div>
        <div class="kontak-caption">
          <p>Lokasi</p>
          <p>Jl. Kopi Nikmat No. 123<br>Bekasi</p>
        </div>
      </div>

      <div class="kontak-card">
        <div class="kontak-icon">
          <img src="https://img.icons8.com/pin/100/alarm-clock.png" alt="alarm-clock" />
        </div>
        <div class="kontak-caption">
          <p>Jam Buka</p>
          <p>Senin - Jumat: 07.00 - 22.00<br>Sabtu - Minggu: 08.00 - 23.00</p>
        </div>
      </div>

      <div class="kontak-card">
        <div class="kontak-icon">
          <img src="https://img.icons8.com/external-itim2101-flat-itim2101/64/external-mail-human-resource-itim2101-flat-itim2101.png" alt="mail" />
        </div>
        <div class="kontak-caption">
          <p>Kontak</p>
          <p>📞 +62 812-3456-7890<br>✉️ info@kopinusantara.com</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Copyright -->
 <section class="copyright">
  <div class="copyright-content">
    <img src="1221688_coffee_drink_kitchen_tea_beverage_icon.png" alt=""> Kopi Nusantara
  </div>
    <p class="copyright-teks">Menghadirkan cita rasa kopi terbaik dari nusantara untuk anda</p>
    <p class="copyright-utama">© 2025 Kopi Nusantara</p>
 </section>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<div style="text-align:center; padding:10px; background:#fff3e0;">
  <?php if (isset($flask_status)) : ?>
  <small><?= $flask_status ?></small>
<?php endif; ?>
</div>

</html>
