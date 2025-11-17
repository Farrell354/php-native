<?php
$title = "Landing Page PHP Native";
$year = date("Y");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #222;
        }
        header {
            background: #fff;
            padding: 20px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        h1 {
            margin: 0;
        }
        .hero {
            padding: 60px 20px;
            text-align: center;
        }
        .hero h2 {
            font-size: 26px;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #0077ff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 15px;
        }
        .section {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.1);
        }
        footer {
            text-align: center;
            padding: 12px;
            color: #555;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<header>
    <h1><?= $title ?></h1>
</header>

<section class="hero">
    <h2>Selamat Datang!</h2>
    <p>Ini adalah landing page sederhana menggunakan PHP Native.</p>
    <a href="#tentang" class="btn">Pelajari Lebih Lanjut</a>
</section>

<div id="tentang" class="section">
    <h3>Tentang Halaman Ini</h3>
    <p>
        Halaman ini dibuat untuk keperluan tugas praktikum.  
        Semuanya ditulis dalam 1 file <b>index.php</b> saja.
    </p>
</div>

<div class="section">
    <h3>Kontak</h3>
    <p>Email: contoh@example.com (dummy)</p>
</div>

<footer>
    &copy; <?= $year ?> - Landing Page PHP Native
</footer>

</body>
</html>
