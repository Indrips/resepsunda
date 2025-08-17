<?php
$host = "localhost";    // Server MySQL (XAMPP default: localhost)
$user = "root";         // User MySQL default XAMPP
$pass = "";             // Password MySQL default XAMPP biasanya kosong
$db   = "resep_sunda";      // Nama database sesuai yang kamu buat di phpMyAdmin

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// echo "Koneksi berhasil"; // Optional, bisa aktifkan untuk test koneksi
?>
