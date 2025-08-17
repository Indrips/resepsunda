<?php
// === Koneksi ke database ===
$koneksi = mysqli_connect("localhost", "root", "", "resep_sunda");
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// === Proses simpan data saat form dikirim ===
if (isset($_POST['submit'])) {
  $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $bahan = mysqli_real_escape_string($koneksi, $_POST['bahan']);
  $link  = mysqli_real_escape_string($koneksi, $_POST['link']);

  // Upload gambar
  $gambarName = $_FILES['gambar']['name'];
  $gambarTmp  = $_FILES['gambar']['tmp_name'];
  $uploadPath = "images/" . $gambarName;

  if (move_uploaded_file($gambarTmp, $uploadPath)) {
    $query = "INSERT INTO menu (nama, bahan, link_tiktok, gambar)
              VALUES ('$nama', '$bahan', '$link', '$gambarName')";

    $insert = mysqli_query($koneksi, $query);
    if ($insert) {
      echo "<script>alert('Resep berhasil disimpan!'); window.location.href='halamanutama.php';</script>";
    } else {
      echo "Gagal menyimpan ke database: " . mysqli_error($koneksi);
    }
  } else {
    echo "Gagal upload gambar. Pastikan folder 'images/' sudah ada dan dapat ditulis.";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Resep Makanan Sunda</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fefefe;
      margin: 0;
      padding: 0;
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

    .sidebar img {
      width: 24px;
      height: 24px;
      margin-right: 10px;
    }

    .sidebar a {
      text-decoration: none;
      display: flex;
      align-items: center;
      padding: 10px 20px;
      color: #333;
      margin-bottom: 10px;
    }

    .sidebar a:hover {
      background-color: #ddd;
    }

    .sidebar span {
      font-size: 16px;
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

    .container {
      max-width: 600px;
      margin: 50px auto 50px 220px;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2e7d32;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #333;
      font-weight: 600;
    }

    input[type="text"],
    input[type="url"],
    input[type="file"],
    textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 14px;
      box-sizing: border-box;
    }

    textarea {
      resize: vertical;
    }

    button {
      background-color: #43a047;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
      transition: 0.3s;
    }

    button:hover {
      background-color: #2e7d32;
    }

    .footer {
      text-align: center;
      font-size: 13px;
      color: #999;
      margin-top: 20px;
    }
  </style>
</head>
<body>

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

  <!-- Form Tambah Resep -->
  <div class="container">
    <h2>Form Tambah Resep Sunda</h2>
    <form method="POST" enctype="multipart/form-data">
      <label>Nama Menu:</label>
      <input type="text" name="nama" required>

      <label>Gambar (jpg/png):</label>
      <input type="file" name="gambar" accept="image/*" required>

      <label>Bahan-bahan:</label>
      <textarea name="bahan" rows="8" required></textarea>

      <label>Link TikTok (opsional):</label>
      <input type="url" name="link">

      <button type="submit" name="submit">Simpan Resep</button>
    </form>
    <div class="footer">© 2025 - Website Resep Sunda</div>
  </div>

</body>
</html>
