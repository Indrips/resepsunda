<?php
$koneksi = mysqli_connect("localhost", "root", "", "resep_sunda");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Hapus data tersimpan jika tombol hapus ditekan
if (isset($_POST['hapus']) && isset($_POST['hapus_id'])) {
    $hapus_id = intval($_POST['hapus_id']);
    mysqli_query($koneksi, "DELETE FROM tersimpan WHERE id = $hapus_id");
    header("Location: tersimpan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Resep Tersimpan</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fdfaf3;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      font-size: 32px;
      color: #4e342e;
      padding: 30px 0 10px;
      margin-left: 200px;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      padding: 20px 40px;
      max-width: 1200px;
      margin: auto;
      margin-left: 220px;
    }

    .card {
      background: #fffaf3;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-content {
      padding: 16px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 300px;
    }

    .judul {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #3e2723;
      text-align: center;
    }

    .bahan {
      font-size: 14px;
      color: #4e342e;
      overflow-y: auto;
      white-space: pre-line;
      flex-grow: 1;
    }

    .link-tiktok {
      margin-top: 15px;
      text-align: center;
      display: block;
      background: #ff0050;
      color: white;
      padding: 10px 0;
      border-radius: 6px;
      font-weight: bold;
      text-decoration: none;
    }

    .link-tiktok:hover {
      background: #cc0041;
    }

    .icon-buttons {
      display: flex;
      justify-content: flex-end;
      margin-top: 10px;
    }

    .bookmark-button {
      background: none;
      border: none;
      cursor: pointer;
      padding: 4px;
      transition: transform 0.2s;
    }

    .bookmark-button img {
      width: 24px;
      height: 24px;
    }

    .bookmark-button:hover {
      transform: scale(1.2);
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 180px;
      height: 100%;
      background-color: #f2f2f2;
      padding-top: 20px;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
    }

    .logo-container {
      text-align: center;
      margin-bottom: 20px;
    }

    .logo-container img {
      width: 100%;
      max-width: 150px;
      height: auto;
    }

    .sidebar-item {
      display: flex;
      align-items: center;
      padding: 10px 20px;
      margin-bottom: 10px;
    }

    .sidebar-item img {
      width: 24px;
      height: 24px;
      margin-right: 12px;
    }

    .sidebar-item span {
      font-size: 16px;
      color: #333;
    }

    .sidebar-btn {
      text-decoration: none;
      display: flex;
      align-items: center;
    }
  </style>
</head>
<body style="background-image: url('gmbr1.png'); background-size: cover; background-repeat: no-repeat; background-position: center;">

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo-container">
      <img src="Logo.png" alt="Logo">
    </div>

    <div class="sidebar-item">
      <a href="halamanutama.php" class="sidebar-btn">
        <img src="gmbr2.png" alt="Semua">
        <span>Semua</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="tersimpan.php" class="sidebar-btn">
        <img src="simpan.png" alt="Tersimpan">
        <span>Tersimpan</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="post.php" class="sidebar-btn">
        <img src="upload.png" alt="Upload Resep">
        <span>Upload Resep</span>
      </a>
    </div>
  </div>

  <!-- Judul Halaman -->
  <h1>Resep Tersimpan</h1>

  <!-- Konten Resep -->
  <div class="container">
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM tersimpan ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($query)) {
    ?>
      <div class="card">
        <img src="images/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>">
        <div class="card-content">
          <div class="judul"><?php echo $row['nama']; ?></div>
          <div class="bahan"><?php echo $row['bahan']; ?></div>

          <?php if (!empty($row['link_tiktok'])) { ?>
            <a class="link-tiktok" href="<?php echo $row['link_tiktok']; ?>" target="_blank">Lihat di TikTok</a>
          <?php } ?>

          <!-- Tombol Hapus -->
          <div class="icon-buttons">
            <form method="POST" action="" style="display:inline;">
              <input type="hidden" name="hapus_id" value="<?php echo $row['id']; ?>">
              <button type="submit" name="hapus" class="bookmark-button" title="Hapus dari Tersimpan">
                <img src="simpan.png" alt="Hapus">
              </button>
            </form>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>

</body>
</html>
