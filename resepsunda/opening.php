<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Opening Resep Sunda</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">

  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: serif;
    }

    .lobster-regular {
      font-family: "Lobster", sans-serif;
      font-weight: 400;
      text-align: center;
      font-size: 50px;
      margin-top: 10rem;
    }

    .content-box {
      width: 80%;
      max-width: 800px;
      margin: 30px auto;
      padding: 30px;
      border-radius: 15px;
      text-align: center;
    }

    .btn-resep {
      display: block;
      width: fit-content;
      margin: 3rem auto 0;
      padding: 10px 25px;
      background-color: #c2b59b;
      color: black;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
    }

    .btn-resep:hover {
      background-color: #a99d88;
    }
  </style>
</head>

<body style="background-image: url('gmbr1.png'); background-size: cover; background-repeat: no-repeat; background-position: center;">

  <p class="lobster-regular">Cita Rasa Tradisional Sunda</p>

  <div class="content-box">
    <p>
      Masakan Sunda merupakan salah satu kekayaan kuliner Nusantara yang berasal dari wilayah Tatar Pasundan, Jawa Barat.
      Dikenal dengan cita rasa segar, ringan, dan alami, masakan Sunda banyak menggunakan bahan-bahan segar seperti sayuran mentah, sambal,
      serta bumbu rempah yang tidak terlalu tajam. Hidangan khas seperti nasi liwet, karedok, sayur asem, dan pepes menjadi simbol
      kelezatan dan kesederhanaan budaya Sunda.

      Melalui website ini, kami berupaya melestarikan dan memperkenalkan resep-resep tradisional Sunda agar dapat dikenal lebih luas
      dan tetap lestari di tengah perkembangan zaman.
    </p>

    <button class="btn-resep" onclick="putarMusikDanPindah()">View Recipe</button>
  </div>

  <!-- Audio -->
  <audio id="musik" src="musik_sunda.mp3"></audio>

  <script>
    function putarMusikDanPindah() {
      var audio = document.getElementById("musik");
      audio.play();
      setTimeout(function () {
        audio.pause(); // Hentikan audio setelah 10 detik
        audio.currentTime = 0; // Kembali ke awal
      }, 10000); // 5 detik

      setTimeout(function () {
        window.location.href = "HalamanSebelumLogin.php";
      }, 12000); // Tunggu 12 detik sebelum pindah halaman
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>