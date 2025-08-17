<?php
// Koneksi langsung ke database
$koneksi = mysqli_connect("localhost", "root", "", "resep_sunda");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Proses hapus data
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Cek apakah data dengan ID itu ada
    $cek = mysqli_query($koneksi, "SELECT * FROM menu WHERE id = $id");

    if (mysqli_num_rows($cek) > 0) {
        // Hapus datanya
        $hapus = mysqli_query($koneksi, "DELETE FROM menu WHERE id = $id");

        if ($hapus) {
            echo "<script>
                alert('Resep berhasil dihapus!');
                window.location.href = 'halaman_admin.php';
            </script>";
        } else {
            echo "<script>
                alert('Gagal menghapus resep!');
                window.location.href = 'halaman_admin.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Resep tidak ditemukan!');
            window.location.href = 'halaman_admin.php';
        </script>";
    }
} else {
    echo "<script>
        alert('ID tidak ditemukan!');
        window.location.href = 'halaman_admin.php';
    </script>";
}
?>
