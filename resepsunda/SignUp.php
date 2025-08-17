<?php
$koneksi = mysqli_connect("localhost", "root", "", "resep_sunda");
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST['signup'])) {
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $email = mysqli_real_escape_string($koneksi, $_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
  if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Email sudah terdaftar!');</script>";
  } else {
    $simpan = mysqli_query($koneksi, "INSERT INTO user (nama, email, password) VALUES ('$nama', '$email', '$password')");
    if ($simpan) {
      echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
      echo "Gagal registrasi: " . mysqli_error($koneksi);
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Sign Up</title>
  <style>
    body {
      font-family: sans-serif;
      background: #f2f2f2;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .form-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 350px;
    }

    h2 {
      text-align: center;
      color: #43a047;
    }

    input[type="text"], input[type="email"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      width: 100%;
      padding: 10px;
      background: #43a047;
      border: none;
      color: white;
      border-radius: 6px;
      cursor: pointer;
    }

    button:hover {
      background: #2e7d32;
    }

    .switch-link {
      text-align: center;
      margin-top: 15px;
    }

    .switch-link a {
      color: #2e7d32;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <form class="form-box" method="POST">
    <h2>Sign Up</h2>
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="signup">Daftar</button>

    <div class="switch-link">
      Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
  </form>
</body>
</html>
