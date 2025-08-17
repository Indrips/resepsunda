<?php
$koneksi = mysqli_connect("localhost", "root", "", "resep_sunda");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$search = '';
if (isset($_GET['cari'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $query = mysqli_query($koneksi, "SELECT * FROM menu WHERE nama LIKE '%$search%' ORDER BY id DESC");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Resep Makanan Khas Sunda</title>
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

    .search-form {
      text-align: center;
      margin-left: 200px;
      margin-bottom: 30px;
    }

    .search-form input[type="text"] {
      padding: 10px;
      width: 280px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .search-form button {
      padding: 10px 15px;
      background-color: #6d4c41;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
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

    .floating-btn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background: #f3f3f3;
      border-radius: 15px;
      border: none;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      cursor: pointer;
      font-size: 40px;
      font-weight: bold;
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
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .sidebar-item {
      display: flex;
      align-items: center;
      padding: 10px 20px;
      margin-bottom: 10px;
      cursor: pointer;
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

    a.sidebar-btn {
      text-decoration: none;
      display: flex;
      align-items: center;
    }

    .bottom-sidebar {
      padding: 10px 20px;
      margin-bottom: 20px;
    }

    .bottom-sidebar a {
      background: #ff5722;
      color: white;
      padding: 10px;
      border-radius: 8px;
      display: block;
      text-align: center;
      font-weight: bold;
      text-decoration: none;
    }

    .bottom-sidebar a:hover {
      background: #e64a19;
    }
  </style>
</head>
<body style="background-image: url('gmbr1.png'); background-size: cover; background-repeat: no-repeat; background-position: center;">

  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <div style="text-align: center; margin-bottom: 20px;">
        <img src="Logo.png" alt="Logo" style="width: 180px;">
      </div>

       <div class="sidebar-item">
        <a href="HalamanSebelumLogin.php" class="sidebar-btn">
          <img src="gmbr2.png" alt="Semua">
          <span>Semua</span>
        </a>
      </div>

      <div class="sidebar-item">
        <a href="login.php" class="sidebar-btn">
          <img src="simpan.png" alt="Tersimpan">
          <span>Tersimpan</span>
        </a>
      </div>  
      

      <div class="sidebar-item">
        <a href="login.php" class="sidebar-btn">
          <img src="upload.png" alt="Upload Resep">
          <span>Upload Resep</span>
        </a>
      </div>
    </div>

    <div class="bottom-sidebar">
      <a href="login.php">Login</a>
    </div>
  </div>

  <!-- Judul -->
  <h1>Daftar Resep Makanan Khas Sunda</h1>

  <!-- Search -->
  <form method="GET" class="search-form">
    <input type="text" name="cari" placeholder="Cari resep berdasarkan nama..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Cari</button>
  </form>

  <!-- Konten -->
  <div class="container">
    <?php if (mysqli_num_rows($query) == 0): ?>
      <p style="grid-column: 1 / -1; text-align:center;">Resep tidak ditemukan.</p>
    <?php endif; ?>

    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
      <div class="card">
        <img src="images/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>">
        <div class="card-content">
          <div class="judul"><?php echo $row['nama']; ?></div>
          <div class="bahan"><?php echo $row['bahan']; ?></div>

          <?php if (!empty($row['link_tiktok'])) { ?>
            <a class="link-tiktok" href="<?php echo $row['link_tiktok']; ?>" target="_blank">Lihat di TikTok</a>
          <?php } ?>

          <div class="icon-buttons">
            <a href="login.php" class="bookmark-button" title="Login untuk menyimpan">
              <img src="simpan.png" alt="Simpan">
            </a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>

  <!-- Tombol tambah -->
  <a href="login.php">
    <button class="floating-btn">+</button>
  </a>

</body>
</html>
