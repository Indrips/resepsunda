<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "resep_sunda");

if (isset($_POST['login'])) {
  $email = mysqli_real_escape_string($koneksi, $_POST['email']);
  $password = $_POST['password'];

  // Cek tabel admin
  $resultAdmin = mysqli_query($koneksi, "SELECT * FROM admin WHERE email='$email'");
  if (mysqli_num_rows($resultAdmin) > 0) {
    $admin = mysqli_fetch_assoc($resultAdmin);
    if (password_verify($password, $admin['password'])) {
      $_SESSION['admin_id'] = $admin['id'];
      $_SESSION['admin_nama'] = $admin['nama'];
      header("Location: halaman_admin.php");
      exit();
    } else {
      echo "<script>alert('Password salah untuk admin');</script>";
    }
  } else {
    // Cek tabel user
    $resultUser = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    if (mysqli_num_rows($resultUser) > 0) {
      $user = mysqli_fetch_assoc($resultUser);
      if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        header("Location: halamanutama.php");
        exit();
      } else {
        echo "<script>alert('Password salah untuk user');</script>";
      }
    } else {
      echo "<script>alert('Email tidak ditemukan');</script>";
    }
  }
}
?>



<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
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

    input[type="email"], input[type="password"] {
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
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>

    <div class="switch-link">
      Belum punya akun? <a href="signup.php">Daftar di sini</a>
    </div>
  </form>
</body>
</html>
