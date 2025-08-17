<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "resep_sunda");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $result = mysqli_query($koneksi, "SELECT * FROM admin WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['login'] = true;
        $_SESSION['email'] = $email;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $error = "Email atau password salah.";
    }
}

// Proses logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Cek apakah sudah login
if (!isset($_SESSION['login'])) {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Resep Sunda</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fdfaf3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        input {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <form method="POST" class="login-form">
        <h2 style="text-align:center;">Login Admin</h2>
        <?php if (isset($error)) { echo "<div class='error'>$error</div>"; } ?>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>
<?php
exit();
}

// Jika sudah login, tampilkan halaman admin di bawah ini
// Tangani tambah resep
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $bahan = mysqli_real_escape_string($koneksi, $_POST['bahan']);
    $link = mysqli_real_escape_string($koneksi, $_POST['link_tiktok']);

    // Upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "images/";
    move_uploaded_file($tmp, $folder . $gambar);

    mysqli_query($koneksi, "INSERT INTO menu (nama, bahan, link_tiktok, gambar) VALUES ('$nama', '$bahan', '$link', '$gambar')");
    header("Location: halaman_admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin - Resep Sunda</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fdfaf3;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            padding: 20px;
            color: #3e2723;
        }
        .form-container, .container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
        }
        .form-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            padding: 10px 20px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #388e3c;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .card {
            background: #fffaf3;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-content {
            padding: 16px;
        }
        .judul {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }
        .bahan {
            font-size: 14px;
            color: #4e342e;
            white-space: pre-line;
            height: 100px;
            overflow-y: auto;
        }
        .link-tiktok {
            display: block;
            background: #ff0050;
            color: white;
            text-align: center;
            padding: 8px;
            margin-top: 10px;
            border-radius: 6px;
            text-decoration: none;
        }
        .link-tiktok:hover {
            background: #cc0041;
        }
        .hapus-button {
            margin-top: 10px;
            display: block;
            background: #e53935;
            color: white;
            text-align: center;
            padding: 8px;
            border-radius: 6px;
            text-decoration: none;
        }
        .hapus-button:hover {
            background: #b71c1c;
        }
        .logout {
            text-align: right;
            padding: 10px 20px;
        }
    </style>
</head>
<body>

<div class="logout">
    <a href="?logout=true" style="color:red; text-decoration:none;">Logout</a>
</div>

<h1>Halaman Admin - Resep Makanan Khas Sunda</h1>

<!-- Form Tambah Resep -->
<div class="form-container">
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama Makanan" required>
        <textarea name="bahan" rows="5" placeholder="Bahan-bahan" required></textarea>
        <input type="text" name="link_tiktok" placeholder="Link TikTok (opsional)">
        <input type="file" name="gambar" accept="image/*" required>
        <button type="submit" name="tambah">Tambah Resep</button>
    </form>
</div>

<!-- Daftar Resep -->
<div class="container">
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY id DESC");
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
                <a class="hapus-button" href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus resep ini?')">Hapus Resep</a>
            </div>
        </div>
    <?php } ?>
</div>
</body>
</html>
